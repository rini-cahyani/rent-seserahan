<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil daftar produk untuk filter.
        $daftarProduk = DB::table('produk')
            ->where('status_produk', 'aktif')
            ->orderBy('nama_produk')
            ->get();

        // Query utama pesanan.
        $query = DB::table('pesanan as p')
            ->leftJoin('pengembalian as pg', 'pg.id_pesanan', '=', 'p.id_pesanan')
            ->select(
                'p.id_pesanan',
                'p.kode_booking',
                'p.nama_pelanggan',
                'p.tanggal_acara',
                'p.total_biaya',
                'p.nominal_dp',
                'p.sisa_pembayaran',
                'p.status_pesanan',
                'pg.status_pengembalian',
                'pg.kondisi_barang',
                'pg.tanggal_pengembalian_rencana'
            );

        // Filter tanggal acara.
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('p.tanggal_acara', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('p.tanggal_acara', '<=', $request->tanggal_selesai);
        }

        // Filter status pesanan.
        if ($request->filled('status_pesanan')) {
            $query->where('p.status_pesanan', $request->status_pesanan);
        }

        // Filter produk.
        if ($request->filled('produk_id')) {
            $query->whereExists(function ($subquery) use ($request) {
                $subquery->select(DB::raw(1))
                    ->from('detail_pesanan as dp')
                    ->whereColumn('dp.id_pesanan', 'p.id_pesanan')
                    ->where('dp.id_produk', $request->produk_id);
            });
        }

        // Filter status pembayaran.
        if ($request->filled('status_pembayaran')) {
            $query->whereExists(function ($subquery) use ($request) {
                $subquery->select(DB::raw(1))
                    ->from('pembayaran as pb')
                    ->whereColumn('pb.id_pesanan', 'p.id_pesanan')
                    ->where('pb.status_pembayaran', $request->status_pembayaran);
            });
        }

        $pesanan = $query
            ->orderByDesc('p.tanggal_acara')
            ->get();

        // Mengambil ID pesanan yang masuk laporan.
        $idPesanan = $pesanan->pluck('id_pesanan');

        // Mengambil rincian produk seluruh pesanan.
        $detailProduk = DB::table('detail_pesanan as dp')
            ->join('produk as pr', 'pr.id_produk', '=', 'dp.id_produk')
            ->whereIn('dp.id_pesanan', $idPesanan)
            ->select(
                'dp.id_pesanan',
                'dp.jumlah',
                'pr.nama_produk',
                'pr.jenis'
            )
            ->get()
            ->groupBy('id_pesanan');

        // Mengambil seluruh data pembayaran.
        $dataPembayaran = DB::table('pembayaran')
            ->whereIn('id_pesanan', $idPesanan)
            ->get()
            ->groupBy('id_pesanan');

        // Menyiapkan data untuk tabel laporan.
        $laporan = $pesanan->map(function ($item) use ($detailProduk, $dataPembayaran) {
            $detail = $detailProduk->get($item->id_pesanan, collect());
            $pembayaran = $dataPembayaran->get($item->id_pesanan, collect());

            $item->kode_pesanan = $item->kode_booking;

            $item->rincian_produk = $detail
                ->map(fn ($produk) => $produk->jumlah . ' ' . $produk->nama_produk)
                ->implode(', ');

            $item->jumlah_dp = $item->nominal_dp;

            $item->jumlah_pelunasan = $pembayaran
                ->where('jenis_pembayaran', 'Pelunasan')
                ->where('status_pembayaran', 'Lunas')
                ->sum('jumlah_pembayaran');

            if ($pembayaran->contains('status_pembayaran', 'Lunas')) {
                $item->status_pembayaran = 'Lunas';
            } elseif ($pembayaran->contains('status_pembayaran', 'DP Terverifikasi')) {
                $item->status_pembayaran = 'DP Terverifikasi';
            } elseif ($pembayaran->contains('status_pembayaran', 'Menunggu Verifikasi')) {
                $item->status_pembayaran = 'Menunggu Verifikasi';
            } elseif ($pembayaran->contains('status_pembayaran', 'Ditolak')) {
                $item->status_pembayaran = 'Ditolak';
            } else {
                $item->status_pembayaran = 'Belum Ada Pembayaran';
            }

            $statusPengembalian = $item->status_pengembalian ?? 'Belum Dikembalikan';

            if (
                $statusPengembalian === 'Belum Dikembalikan' &&
                $item->tanggal_pengembalian_rencana &&
                Carbon::parse($item->tanggal_pengembalian_rencana)->isPast()
            ) {
                $statusPengembalian = 'Terlambat';
            }

            $item->status_pengembalian = $statusPengembalian;
            $item->kondisi_pengembalian = $item->kondisi_barang ?? '—';

            return $item;
        });

        // Ringkasan tidak menghitung pesanan batal dan ditolak.
        $pesananRingkasan = $pesanan->whereNotIn(
            'status_pesanan',
            ['Ditolak', 'Dibatalkan']
        );

        $idRingkasan = $pesananRingkasan->pluck('id_pesanan');

        $detailRingkasan = DB::table('detail_pesanan as dp')
            ->join('produk as pr', 'pr.id_produk', '=', 'dp.id_produk')
            ->whereIn('dp.id_pesanan', $idRingkasan)
            ->select('dp.jumlah', 'pr.jenis')
            ->get();

        $ringkasan = [
            'jumlah_pesanan' => $pesananRingkasan->count(),

            'unit_hidden_box' => $detailRingkasan
                ->where('jenis', 'hidden_box')
                ->sum('jumlah'),

            'unit_crystal_box' => $detailRingkasan
                ->where('jenis', 'crystal_box')
                ->sum('jumlah'),

            'total_nilai_sewa' => $pesananRingkasan->sum('total_biaya'),
        ];

        $daftarStatusPesanan = [
            'Menunggu Pembayaran DP',
            'Menunggu Verifikasi',
            'Disetujui',
            'Ditolak',
            'Kedaluwarsa',
            'Menunggu Pengambilan',
            'Sedang Disewa',
            'Menunggu Pemeriksaan',
            'Selesai',
            'Dibatalkan',
        ];

        $daftarStatusPembayaran = [
            'Menunggu Verifikasi',
            'DP Terverifikasi',
            'Lunas',
            'Ditolak',
        ];

        return view('admin.laporan.index', compact(
            'laporan',
            'ringkasan',
            'daftarProduk',
            'daftarStatusPesanan',
            'daftarStatusPembayaran'
        ));
    }
}