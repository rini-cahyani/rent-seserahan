<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        Carbon::setLocale('id');
        $sekarang = Carbon::now('Asia/Jakarta');

        $query = DB::table('pesanan');

        // 1. Filter Pencarian (Kode Booking, Nama Pelanggan, atau WhatsApp)
        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('kode_booking', 'like', "%{$keyword}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$keyword}%")
                    ->orWhere('nomor_whatsapp', 'like', "%{$keyword}%");
            });
        }

        // 2. Filter Status Pesanan
        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        // 3. Filter Status Pembayaran
        if ($request->filled('pembayaran')) {
            match ($request->pembayaran) {
                'belum_dibayar' => $query->where('status_pesanan', 'Menunggu Pembayaran DP'),
                'menunggu_verifikasi' => $query->where('status_pesanan', 'Menunggu Verifikasi'),
                'dp_terverifikasi' => $query->where('sisa_pembayaran', '>', 0)
                    ->whereIn('status_pesanan', ['Disetujui', 'Menunggu Pengambilan', 'Sedang Disewa', 'Menunggu Pemeriksaan']),
                'lunas' => $query->where('sisa_pembayaran', '<=', 0)
                    ->whereNotIn('status_pesanan', ['Menunggu Pembayaran DP', 'Menunggu Verifikasi', 'Ditolak', 'Kedaluwarsa', 'Dibatalkan']),
                default => null,
            };
        }

        // 4. Filter Bulan Acara (Format: YYYY-MM)
        if ($request->filled('bulan')) {
            [$tahun, $bulan] = explode('-', $request->bulan);
            $query->whereYear('tanggal_acara', $tahun)
                  ->whereMonth('tanggal_acara', $bulan);
        }

        // Diurutkan otomatis berdasarkan tanggal acara terdekat (20 data per halaman)
        $daftarPesanan = $query->orderBy('tanggal_acara', 'asc')
            ->paginate(20)
            ->withQueryString();

        // Format setiap baris pesanan
        $daftarPesanan->getCollection()->transform(function ($item) use ($sekarang) {
            $tglAcara = Carbon::parse($item->tanggal_acara);
            $tglAmbil = $tglAcara->copy()->subDay();    // H-1
            $tglKembali = $tglAcara->copy()->addDays(2); // H+2

            $item->tanggal_acara_label = $tglAcara->translatedFormat('j M Y');

            // Keterangan Periode Sewa (H-1 & H+2 / Terlambat / Selesai)
            if ($item->status_pesanan === 'Selesai') {
                $item->periode_label = 'Kembali: ' . $tglKembali->translatedFormat('j M Y');
                $item->is_terlambat  = false;
            } elseif ($item->status_pesanan === 'Sedang Disewa' && $sekarang->startOfDay()->gt($tglKembali->startOfDay())) {
                $hariTelat = $tglKembali->startOfDay()->diffInDays($sekarang->startOfDay());
                $item->periode_label = "Terlambat {$hariTelat} hari (H+2: " . $tglKembali->translatedFormat('j M') . ')';
                $item->is_terlambat  = true;
            } else {
                $item->periode_label = 'H-1: ' . $tglAmbil->translatedFormat('j M') . ' • H+2: ' . $tglKembali->translatedFormat('j M');
                $item->is_terlambat  = false;
            }

            // Ringkasan Produk dari detail_pesanan
            $item->ringkasan_produk = DB::table('detail_pesanan')
                ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
                ->where('detail_pesanan.id_pesanan', $item->id_pesanan)
                ->select('produk.nama_produk', 'detail_pesanan.jumlah')
                ->get()
                ->map(fn ($d) => "{$d->jumlah} {$d->nama_produk}")
                ->implode(', ');

            // Status & Keterangan Pembayaran
            if ($item->status_pesanan === 'Menunggu Pembayaran DP') {
                $sisaJam = max((int) now()->diffInHours(Carbon::parse($item->batas_pembayaran), false), 0);
                $item->pembayaran_label = 'Belum Dibayar';
                $item->pembayaran_badge = 'bg-light text-secondary border';
                $item->keterangan_dp    = $sisaJam > 0 ? "Sisa {$sisaJam} jam DP" : 'Melewati batas DP';
                $item->dp_warning       = true;
            } elseif ($item->status_pesanan === 'Menunggu Verifikasi') {
                $item->pembayaran_label = 'Menunggu Verifikasi';
                $item->pembayaran_badge = 'badge-soft-pink';
                $item->keterangan_dp    = 'DP Rp ' . number_format($item->nominal_dp, 0, ',', '.');
                $item->dp_warning       = false;
            } elseif (in_array($item->status_pesanan, ['Ditolak', 'Kedaluwarsa', 'Dibatalkan'])) {
                $item->pembayaran_label = $item->status_pesanan;
                $item->pembayaran_badge = 'bg-light text-danger border';
                $item->keterangan_dp    = 'DP Rp ' . number_format($item->nominal_dp, 0, ',', '.');
                $item->dp_warning       = false;
            } elseif ($item->sisa_pembayaran <= 0) {
                $item->pembayaran_label = 'Lunas';
                $item->pembayaran_badge = 'badge-soft-green';
                $item->keterangan_dp    = 'Lunas';
                $item->dp_warning       = false;
            } else {
                $item->pembayaran_label = 'DP Terverifikasi';
                $item->pembayaran_badge = 'badge-soft-green';
                $item->keterangan_dp    = 'DP Rp ' . number_format($item->nominal_dp, 0, ',', '.');
                $item->dp_warning       = false;
            }

            return $item;
        });

        // Daftar pilihan bulan dari data acara yang ada + bulan sekarang
        $daftarBulan = DB::table('pesanan')
            ->selectRaw("DATE_FORMAT(tanggal_acara, '%Y-%m') as ym")
            ->distinct()
            ->orderBy('ym', 'desc')
            ->pluck('ym')
            ->prepend($sekarang->format('Y-m'))
            ->unique()
            ->mapWithKeys(function ($ym) {
                return [$ym => Carbon::createFromFormat('Y-m', $ym)->translatedFormat('F Y')];
            });

        return view('admin.pesanan.index', compact('daftarPesanan', 'daftarBulan'));
    }
}