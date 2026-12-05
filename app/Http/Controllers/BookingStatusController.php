<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckBookingStatusRequest;
use App\Services\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingStatusController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {}

    /**
     * Menampilkan halaman Cek Booking (input kode booking + nomor WhatsApp).
     */
    public function showCheckForm(Request $request): View|JsonResponse
    {
        $pengaturan = BookingService::ambilBanyakPengaturan([
            'nomor_wa_admin',
            'alamat_pengambilan',
            'jam_operasional',
        ]);

        if ($request->wantsJson()) {
            return response()->json(['pengaturan' => $pengaturan]);
        }

        // Variabel untuk `resources/views/booking/check.blade.php`: $pengaturan
        return view('booking.check', [
            'pengaturan' => $pengaturan,
        ]);
    }

    /**
     * Memverifikasi kombinasi kode booking + nomor WhatsApp (dibatasi rate limiter `cek-booking`).
     */
    public function verify(CheckBookingStatusRequest $request): RedirectResponse|JsonResponse
    {
        $pesanan = $this->bookingService->cariBookingTerverifikasi(
            $request->kodeBookingBersih(),
            $request->nomorWhatsAppNormalized()
        );

        if ($pesanan === null) {
            $pesanError = 'Kode booking atau nomor WhatsApp tidak cocok. Silakan periksa kembali data Anda.';

            if ($request->wantsJson()) {
                return response()->json([
                    'message' => $pesanError,
                ], 422);
            }

            return back()
                ->withInput($request->only('kode_booking'))
                ->withErrors(['cek_booking' => $pesanError]);
        }

        // Simpan hasil verifikasi hanya untuk sesi browser saat ini.
        $request->session()->put('verified_booking_id', $pesanan->id_pesanan);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Verifikasi berhasil.',
                'data' => $this->bookingService->susunDataStatusUntukPelanggan($pesanan),
            ]);
        }

        return redirect()->route('booking.status');
    }

    /**
     * Menampilkan halaman Status Booking milik pelanggan yang sudah lolos verifikasi sesi.
     */
    public function showStatus(Request $request): View|RedirectResponse|JsonResponse
    {
        $idPesanan = $request->session()->get('verified_booking_id');

        if (! $idPesanan) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Silakan verifikasi kode booking dan nomor WhatsApp terlebih dahulu.',
                ], 403);
            }

            return redirect()->route('booking.check');
        }

        $pesanan = $this->bookingService->cariBookingById((int) $idPesanan);

        if ($pesanan === null) {
            $request->session()->forget('verified_booking_id');

            return redirect()->route('booking.check');
        }

        $booking = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        if ($request->wantsJson()) {
            return response()->json(['data' => $booking]);
        }

        // Variabel untuk `resources/views/booking/status.blade.php`: $booking
        return view('booking.status', [
            'booking' => $booking,
        ]);
    }

    /**
     * Menghapus sesi pengecekan booking untuk memeriksa kode booking lain.
     */
    public function clearSession(Request $request): RedirectResponse
    {
        $request->session()->forget(['verified_booking_id', 'booking_success_id']);

        return redirect()->route('booking.check');
    }
}
