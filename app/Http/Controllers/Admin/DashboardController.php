<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');
        $sekarang = Carbon::now('Asia/Jakarta');

        $tanggalHariIni = $sekarang->translatedFormat('l, j F Y');
        $periode        = $sekarang->translatedFormat('F Y');

        // 1. Kartu KPI Utama
        $totalBooking = DB::table('pesanan')
            ->whereMonth('tanggal_acara', $sekarang->month)
            ->whereYear('tanggal_acara', $sekarang->year)
            ->count();

        $jumlahMenungguDp   = DB::table('pesanan')->where('status_pesanan', 'Menunggu Pembayaran DP')->count();
        $jumlahVerifikasiDp = DB::table('pesanan')->where('status_pesanan', 'Menunggu Verifikasi')->count();
        $jumlahSiapAmbil    = DB::table('pesanan')->whereIn('status_pesanan', ['Disetujui', 'Menunggu Pengambilan'])->count();
        $jumlahSedangDisewa = DB::table('pesanan')->where('status_pesanan', 'Sedang Disewa')->count();
        $jumlahPemeriksaan  = DB::table('pesanan')->where('status_pesanan', 'Menunggu Pemeriksaan')->count();
        $bookingSelesai     = DB::table('pesanan')->where('status_pesanan', 'Selesai')->count();

        $menungguPembayaran       = $jumlahMenungguDp + $jumlahVerifikasiDp;
        $detailMenungguPembayaran = "{$jumlahMenungguDp} tunggu DP • {$jumlahVerifikasiDp} tunggu verifikasi";

        $sedangDisewa = $jumlahSedangDisewa;
        $totalBoxAktif = DB::table('detail_pesanan')
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('pesanan.status_pesanan', 'Sedang Disewa')
            ->sum('detail_pesanan.jumlah');
        $detailSedangDisewa = "{$totalBoxAktif} box aktif di pelanggan";

        // 2. Persentase Progress Bar Ringkasan Status
        $totalAktif = max(
            $jumlahMenungguDp + $jumlahVerifikasiDp + $jumlahSiapAmbil + $jumlahSedangDisewa + $jumlahPemeriksaan,
            1
        );

        $persenMenungguDp   = round(($jumlahMenungguDp / $totalAktif) * 100);
        $persenVerifikasiDp = round(($jumlahVerifikasiDp / $totalAktif) * 100);
        $persenSiapAmbil    = round(($jumlahSiapAmbil / $totalAktif) * 100);
        $persenSedangDisewa = round(($jumlahSedangDisewa / $totalAktif) * 100);
        $persenPemeriksaan  = round(($jumlahPemeriksaan / $totalAktif) * 100);

        // 3. Stok Akhir Pekan (Sabtu - Minggu Terdekat)
        $sabtu  = $sekarang->isSaturday() ? $sekarang->copy() : $sekarang->copy()->next(Carbon::SATURDAY);
        $minggu = $sabtu->copy()->addDay();
        $rentangAkhirPekan = $sabtu->format('j') . '–' . $minggu->translatedFormat('j M Y');

        $stokAkhirPekan = DB::table('produk')
            ->where('status_produk', 'aktif')
            ->select('id_produk', 'nama_produk', 'stok_fisik')
            ->get()
            ->map(function ($produk) use ($sabtu, $minggu) {
                $terpakai = DB::table('detail_pesanan')
                    ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
                    ->where('detail_pesanan.id_produk', $produk->id_produk)
                    ->whereBetween('pesanan.tanggal_acara', [$sabtu->toDateString(), $minggu->toDateString()])
                    ->whereNotIn('pesanan.status_pesanan', ['Dibatalkan', 'Ditolak', 'Kedaluwarsa', 'Selesai'])
                    ->sum('detail_pesanan.jumlah');

                $produk->terpakai = (int) $terpakai;
                $produk->sisa     = max((int) $produk->stok_fisik - (int) $terpakai, 0);
                return $produk;
            });

        // 4. Pengingat Persiapan (H-7 Terdekat)
        $batasH7 = $sekarang->copy()->addDays(7)->toDateString();
        $pengingatH7 = DB::table('pesanan')
            ->whereIn('status_pesanan', ['Disetujui', 'Menunggu Pengambilan'])
            ->whereBetween('tanggal_acara', [$sekarang->toDateString(), $batasH7])
            ->orderBy('tanggal_acara', 'asc')
            ->first();

        if ($pengingatH7) {
            $pengingatH7->id             = $pengingatH7->id_pesanan;
            $pengingatH7->no_whatsapp    = $pengingatH7->nomor_whatsapp;
            $pengingatH7->kode_pesanan   = $pengingatH7->kode_booking;
            $pengingatH7->tanggal_acara  = Carbon::parse($pengingatH7->tanggal_acara)->translatedFormat('j M Y');
            $pengingatH7->ringkasan_unit = $this->getRingkasanUnit($pengingatH7->id_pesanan);

        }

        // 5. Tabel Daftar Booking Terbaru (5 Terdekat)
        $daftarBooking = DB::table('pesanan')
            ->whereNotIn('status_pesanan', ['Dibatalkan', 'Ditolak', 'Kedaluwarsa'])
            ->orderBy('tanggal_acara', 'asc')
            ->limit(5)
            ->get()
            ->map(function ($item) {
                $item->id             = $item->id_pesanan;
                $item->kode_pesanan   = $item->kode_booking;
                $item->no_whatsapp    = $item->nomor_whatsapp;
                $item->total_harga    = $item->total_biaya;
                $item->tanggal_acara  = Carbon::parse($item->tanggal_acara)->translatedFormat('j M Y');
                $item->ringkasan_unit = $this->getRingkasanUnit($item->id_pesanan);
                $item->keterangan_dp  = $item->sisa_pembayaran <= 0
                    ? 'Lunas'
                    : 'DP Rp ' . number_format($item->nominal_dp, 0, ',', '.');
                return $item;
            });

        return view('admin.dashboard.index', compact(
            'tanggalHariIni',
            'periode',
            'totalBooking',
            'menungguPembayaran',
            'detailMenungguPembayaran',
            'sedangDisewa',
            'detailSedangDisewa',
            'bookingSelesai',
            'jumlahMenungguDp',
            'jumlahVerifikasiDp',
            'jumlahSiapAmbil',
            'jumlahSedangDisewa',
            'jumlahPemeriksaan',
            'persenMenungguDp',
            'persenVerifikasiDp',
            'persenSiapAmbil',
            'persenSedangDisewa',
            'persenPemeriksaan',
            'rentangAkhirPekan',
            'stokAkhirPekan',
            'pengingatH7',
            'daftarBooking'
        ));
    }

    private function getRingkasanUnit($idPesanan)
    {
        return DB::table('detail_pesanan')
            ->join('produk', 'detail_pesanan.id_produk', '=', 'produk.id_produk')
            ->where('detail_pesanan.id_pesanan', $idPesanan)
            ->select('produk.nama_produk', 'detail_pesanan.jumlah')
            ->get()
            ->map(fn ($d) => "{$d->jumlah} {$d->nama_produk}")
            ->implode(', ');
    }
}