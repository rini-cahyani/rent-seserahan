<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');

        // Ambil antrean pembayaran DP yang menunggu verifikasi (diurutkan dari paling lama menunggu)
        $antrean = DB::table('pembayaran')
            ->join('pesanan', 'pembayaran.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('pembayaran.jenis_pembayaran', 'DP')
            ->where('pembayaran.status_pembayaran', 'Menunggu Verifikasi')
            ->select(
                'pembayaran.*',
                'pesanan.kode_booking',
                'pesanan.nama_pelanggan',
                'pesanan.nomor_whatsapp',
                'pesanan.tanggal_acara',
                'pesanan.total_biaya',
                'pesanan.nominal_dp',
                'pesanan.sisa_pembayaran',
                'pesanan.persen_dp',
                'pesanan.status_pesanan',
                'pesanan.catatan_pelanggan'
            )
            ->orderBy('pembayaran.created_at', 'asc')
            ->orderBy('pembayaran.id_pembayaran', 'asc')
            ->get();

        // Hitung durasi tunggu & ringkasan produk untuk setiap item antrean
        $antrean->transform(function ($item) {
            $menitTunggu = max((int) Carbon::parse($item->created_at)->diffInMinutes(now()), 1);
            if ($menitTunggu < 60) {
                $item->waktu_tunggu_label = "Menunggu {$menitTunggu} menit";
            } elseif ($menitTunggu < 1440) {
                $jam = (int) floor($menitTunggu / 60);
                $item->waktu_tunggu_label = "Menunggu {$jam} jam";
            } else {
                $hari = (int) floor($menitTunggu / 1440);
                $item->waktu_tunggu_label = "Menunggu {$hari} hari";
            }

            // Nama singkat untuk tab antrean
            $kataNama = explode(' ', trim($item->nama_pelanggan));
            $item->nama_singkat = count($kataNama) > 2
                ? $kataNama[0] . ' ' . $kataNama[1] . ' ' . substr($kataNama[2], 0, 1) . '.'
                : $item->nama_pelanggan;

            return $item;
        });

        // Tentukan item yang sedang dipilih (default: antrean paling lama / pertama)
        $selected = null;
        $ringkasanProduk = '-';
        $buktiUrl = null;

        if ($antrean->isNotEmpty()) {
            $selectedId = $request->query('id');
            $selected = $selectedId
                ? $antrean->firstWhere('id_pembayaran', (int) $selectedId)
                : $antrean->first();

            if (!$selected) {
                $selected = $antrean->first();
            }

            // Ambil rincian produk & dekorasi untuk pesanan yang dipilih
            $items = DB::table('detail_pesanan')
                ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
                ->leftJoin('permintaan_dekorasi', 'detail_pesanan.id_detail_pesanan', '=', 'permintaan_dekorasi.id_detail_pesanan')
                ->where('detail_pesanan.id_pesanan', $selected->id_pesanan)
                ->select(
                    'detail_pesanan.jumlah',
                    'produk.nama_produk',
                    'permintaan_dekorasi.warna_bunga',
                    'permintaan_dekorasi.warna_kain'
                )
                ->get();

            $ringkasanProduk = $items->map(function ($d) {
                $warna = array_filter([$d->warna_bunga, $d->warna_kain]);
                $labelWarna = !empty($warna) ? ' (' . implode(' / ', $warna) . ')' : '';
                return "{$d->jumlah} × {$d->nama_produk}{$labelWarna}";
            })->implode(', ') ?: '-';

            // Resolusi path file gambar bukti transfer
            if (!empty($selected->bukti_pembayaran)) {
                if (str_starts_with($selected->bukti_pembayaran, 'http')) {
                    $buktiUrl = $selected->bukti_pembayaran;
                } elseif (file_exists(public_path($selected->bukti_pembayaran))) {
                    $buktiUrl = asset($selected->bukti_pembayaran);
                } elseif (file_exists(public_path('storage/' . $selected->bukti_pembayaran))) {
                    $buktiUrl = asset('storage/' . $selected->bukti_pembayaran);
                } else {
                    $buktiUrl = asset('storage/bukti_pembayaran/' . ltrim($selected->bukti_pembayaran, '/'));
                }
            }
        }

        return view('admin.pembayaran.index', compact(
            'antrean',
            'selected',
            'ringkasanProduk',
            'buktiUrl'
        ));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'aksi' => 'required|in:setujui,kirim_ulang,tolak',
            'catatan_verifikasi' => 'required_if:aksi,kirim_ulang,tolak|nullable|string|max:1000',
        ], [
            'catatan_verifikasi.required_if' => 'Catatan / alasan verifikasi wajib diisi jika meminta kirim ulang bukti atau menolak booking.',
        ]);

        $pembayaran = DB::table('pembayaran')->where('id_pembayaran', $id)->first();
        if (!$pembayaran) {
            abort(404);
        }

        if ($pembayaran->status_pembayaran !== 'Menunggu Verifikasi') {
            return redirect()->route('admin.pembayaran.index')
                ->with('error', 'Data pembayaran ini sudah diverifikasi sebelumnya.');
        }

        $pesanan = DB::table('pesanan')->where('id_pesanan', $pembayaran->id_pesanan)->first();
        if (!$pesanan) {
            abort(404);
        }

        $aksi = $request->aksi;
        $catatan = trim((string) $request->catatan_verifikasi);

        $rawAdminId = auth()->id() ?? session('id_pengguna');
        $idAdmin = ($rawAdminId && DB::table('pengguna')->where('id_pengguna', $rawAdminId)->exists())
            ? $rawAdminId
            : null;

        DB::transaction(function () use ($id, $pembayaran, $pesanan, $aksi, $catatan, $idAdmin) {
            if ($aksi === 'setujui') {
                // 1. Update status pembayaran menjadi DP Terverifikasi
                DB::table('pembayaran')->where('id_pembayaran', $id)->update([
                    'status_pembayaran' => 'DP Terverifikasi',
                    'tanggal_verifikasi' => now(),
                    'id_pengguna_verifikator' => $idAdmin,
                    'catatan_verifikasi' => $catatan !== '' ? $catatan : 'Pembayaran DP telah diverifikasi oleh Admin.',
                    'updated_at' => now(),
                ]);

                // 2. Update pesanan menjadi Disetujui & hitung sisa pelunasan
                $sisaBaru = max(0, $pesanan->total_biaya - $pembayaran->jumlah_pembayaran);
                DB::table('pesanan')->where('id_pesanan', $pesanan->id_pesanan)->update([
                    'status_pesanan' => 'Disetujui',
                    'sisa_pembayaran' => $sisaBaru,
                    'catatan_admin' => $catatan !== '' ? $catatan : $pesanan->catatan_admin,
                    'updated_at' => now(),
                ]);

                // 3. Catat ke riwayat status pesanan
                DB::table('catatan_status_pesanan')->insert([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'status_sebelumnya' => $pesanan->status_pesanan,
                    'status_baru' => 'Disetujui',
                    'waktu_perubahan' => now(),
                    'id_pengguna' => $idAdmin,
                    'pelaku' => 'admin',
                    'keterangan' => $catatan !== '' ? $catatan : 'Bukti transfer DP disetujui.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } elseif ($aksi === 'kirim_ulang') {
                // 1. Tolak bukti lama agar pelanggan mengunggah bukti baru
                DB::table('pembayaran')->where('id_pembayaran', $id)->update([
                    'status_pembayaran' => 'Ditolak',
                    'tanggal_verifikasi' => now(),
                    'id_pengguna_verifikator' => $idAdmin,
                    'catatan_verifikasi' => $catatan,
                    'updated_at' => now(),
                ]);

                // 2. Kembalikan status pesanan ke Menunggu Pembayaran DP agar tombol upload ulang terbuka di sisi pelanggan
                DB::table('pesanan')->where('id_pesanan', $pesanan->id_pesanan)->update([
                    'status_pesanan' => 'Menunggu Pembayaran DP',
                    'catatan_admin' => $catatan,
                    'updated_at' => now(),
                ]);

                // 3. Catat ke riwayat status pesanan
                DB::table('catatan_status_pesanan')->insert([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'status_sebelumnya' => $pesanan->status_pesanan,
                    'status_baru' => 'Menunggu Pembayaran DP',
                    'waktu_perubahan' => now(),
                    'id_pengguna' => $idAdmin,
                    'pelaku' => 'admin',
                    'keterangan' => 'Minta kirim ulang bukti DP: ' . $catatan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                // Aksi: Tolak Booking secara permanen
                DB::table('pembayaran')->where('id_pembayaran', $id)->update([
                    'status_pembayaran' => 'Ditolak',
                    'tanggal_verifikasi' => now(),
                    'id_pengguna_verifikator' => $idAdmin,
                    'catatan_verifikasi' => $catatan,
                    'updated_at' => now(),
                ]);

                DB::table('pesanan')->where('id_pesanan', $pesanan->id_pesanan)->update([
                    'status_pesanan' => 'Ditolak',
                    'catatan_admin' => $catatan,
                    'updated_at' => now(),
                ]);

                DB::table('catatan_status_pesanan')->insert([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'status_sebelumnya' => $pesanan->status_pesanan,
                    'status_baru' => 'Ditolak',
                    'waktu_perubahan' => now(),
                    'id_pengguna' => $idAdmin,
                    'pelaku' => 'admin',
                    'keterangan' => 'Booking ditolak: ' . $catatan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        $pesanSukses = match ($aksi) {
            'setujui' => 'DP untuk booking ' . $pesanan->kode_booking . ' berhasil disetujui.',
            'kirim_ulang' => 'Permintaan kirim ulang bukti transfer telah dicatat untuk booking ' . $pesanan->kode_booking . '.',
            'tolak' => 'Booking ' . $pesanan->kode_booking . ' telah ditolak.',
        };

        return redirect()->route('admin.pembayaran.index')->with('success', $pesanSukses);
    }
}