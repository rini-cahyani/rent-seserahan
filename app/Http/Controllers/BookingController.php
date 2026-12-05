<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckStockRequest;
use App\Http\Requests\StoreBookingRequest;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {}

    /**
     * Menampilkan halaman Formulir Booking Seserahan.
     */
    public function create(Request $request): View|JsonResponse
    {
        // nama tabel/kolom `produk`, `opsi_warna`, dan `pengaturan` perlu disesuaikan.
        $minHari = max(1, BookingService::ambilPengaturanInt('min_hari_booking', 3));
        $maksHari = max($minHari, BookingService::ambilPengaturanInt('maks_hari_booking', 365));
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();

        $daftarProduk = DB::table('produk')
            ->where('status_produk', 'aktif')
            ->orderBy('id_produk')
            ->get()
            ->map(static function (object $produk) {
                return [
                    'id_produk' => (int) $produk->id_produk,
                    'nama_produk' => $produk->nama_produk,
                    'jenis' => $produk->jenis,
                    'memiliki_warna_kain' => $produk->jenis === BookingService::JENIS_HIDDEN_BOX,
                    'harga_sewa' => (int) $produk->harga_sewa,
                    'stok_fisik' => (int) $produk->stok_fisik,
                ];
            })
            ->values()
            ->all();

        $warnaBunga = DB::table('opsi_warna')
            ->where('jenis_warna', 'bunga')
            ->where('status', 'aktif')
            ->orderBy('nama_warna')
            ->pluck('nama_warna')
            ->all();

        $warnaKain = DB::table('opsi_warna')
            ->where('jenis_warna', 'kain')
            ->where('status', 'aktif')
            ->orderBy('nama_warna')
            ->pluck('nama_warna')
            ->all();

        $pengaturan = BookingService::ambilBanyakPengaturan([
            'persen_dp',
            'batas_pembayaran_jam',
            'hari_batas_kembali',
            'nomor_wa_admin',
            'alamat_pengambilan',
            'jam_operasional',
        ]);

        // Variabel yang dikirim ke `resources/views/booking/create.blade.php`:
        // - $daftarProduk, $warnaBunga, $warnaKain, $pengaturan
        // - $tanggalMin (Y-m-d), $tanggalMax (Y-m-d), $minHari, $maksHari
        $dataView = [
            'daftarProduk' => $daftarProduk,
            'warnaBunga' => $warnaBunga,
            'warnaKain' => $warnaKain,
            'pengaturan' => $pengaturan,
            'tanggalMin' => $hariIni->copy()->addDays($minHari)->toDateString(),
            'tanggalMax' => $hariIni->copy()->addDays($maksHari)->toDateString(),
            'minHari' => $minHari,
            'maksHari' => $maksHari,
        ];

        if ($request->wantsJson()) {
            return response()->json($dataView);
        }

        return view('booking.create', $dataView);
    }

    /**
     * Endpoint JSON cek ketersediaan stok periode berdasarkan tanggal acara.
     */
    public function cekStok(CheckStockRequest $request): JsonResponse
    {
        $tanggalAcara = Carbon::parse($request->validated('tanggal'), 'Asia/Jakarta')->startOfDay();
        $hasil = $this->bookingService->cekKetersediaanUntukTanggal($tanggalAcara);

        return response()->json($hasil);
    }

    /**
     * Memvalidasi dan menyimpan pengajuan booking baru.
     */
    public function store(StoreBookingRequest $request): RedirectResponse|JsonResponse
    {
        $pesanan = $this->bookingService->buatBooking($request->payloadBooking());

        // Simpan ID di sesi browser agar data pribadi tidak tampil di URL.
        $request->session()->put([
            'booking_success_id' => $pesanan->id_pesanan,
            'verified_booking_id' => $pesanan->id_pesanan,
        ]);

        $dataSukses = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Pengajuan booking berhasil dibuat.',
                'data' => $dataSukses,
            ], 201);
        }

        return redirect()->route('booking.success');
    }

    /**
     * Menampilkan halaman Booking Berhasil setelah formulir dikirim.
     */
    public function success(Request $request): View|RedirectResponse|JsonResponse
    {
        $idPesanan = $request->session()->get('booking_success_id');

        if (! $idPesanan) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Sesi halaman sukses booking tidak ditemukan. Silakan cek melalui halaman Cek Booking.',
                ], 404);
            }

            return redirect()->route('booking.check');
        }

        $pesanan = $this->bookingService->cariBookingById((int) $idPesanan);

        if ($pesanan === null) {
            $request->session()->forget('booking_success_id');

            return redirect()->route('booking.check');
        }

        $booking = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        if ($request->wantsJson()) {
            return response()->json(['data' => $booking]);
        }

        // Variabel untuk `resources/views/booking/success.blade.php`: $booking
        return view('booking.success', [
            'booking' => $booking,
        ]);
    }
}
