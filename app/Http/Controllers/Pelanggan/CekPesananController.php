<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Services\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CekPesananController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $pengaturan = BookingService::ambilBanyakPengaturan([
            'nomor_wa_admin',
            'alamat_pengambilan',
            'jam_operasional',
        ]);

        $linkWaAdmin = BookingService::buatLinkWhatsApp(
            (string) ($pengaturan['nomor_wa_admin'] ?? ''),
            'Halo TwinsArt, saya lupa Kode Booking saya. Mohon bantuannya untuk pengecekan status pesanan.'
        );

        if ($request->wantsJson()) {
            return response()->json(['pengaturan' => $pengaturan]);
        }

        return view('pelanggan.cek-pesanan.index', [
            'pengaturan' => $pengaturan,
            'linkWaAdmin' => $linkWaAdmin,
        ]);
    }

    public function verify(Request $request): RedirectResponse|JsonResponse
    {
        $validated = Validator::make(
            $request->all(),
            [
                'kode_booking' => ['required', 'string', 'max:12'],
                'nomor_whatsapp' => [
                    'required',
                    'string',
                    function (string $attribute, mixed $value, \Closure $fail) {
                        if (BookingService::normalisasiWhatsApp((string) $value) === null) {
                            $fail('Format nomor WhatsApp tidak valid.');
                        }
                    },
                ],
            ],
            [
                'kode_booking.required' => 'Kode booking wajib diisi.',
                'kode_booking.max' => 'Kode booking maksimal 12 karakter.',
                'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            ]
        )->validate();

        $kodeBooking = strtoupper(trim((string) $validated['kode_booking']));
        $nomorWhatsApp = (string) BookingService::normalisasiWhatsApp((string) $validated['nomor_whatsapp']);

        $pesanan = $this->bookingService->cariBookingTerverifikasi($kodeBooking, $nomorWhatsApp);

        if ($pesanan === null) {
            $pesanError = 'Kode booking atau nomor WhatsApp tidak cocok. Silakan periksa kembali data Anda.';

            if ($request->wantsJson()) {
                return response()->json(['message' => $pesanError], 422);
            }

            return back()
                ->withInput($request->only('kode_booking'))
                ->withErrors(['cek_pesanan' => $pesanError]);
        }

        $request->session()->put('verified_booking_id', (int) $pesanan->id_pesanan);

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Verifikasi berhasil.',
                'data' => $this->bookingService->susunDataStatusUntukPelanggan($pesanan),
            ]);
        }

        return redirect()->route('cek-pesanan.detail');
    }

    public function detail(Request $request): View|RedirectResponse|JsonResponse
    {
        $idPesanan = $request->session()->get('verified_booking_id');

        if (! $idPesanan) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Silakan verifikasi kode booking dan nomor WhatsApp terlebih dahulu.',
                ], 403);
            }

            return redirect()->route('cek-pesanan.index');
        }

        $pesanan = $this->bookingService->cariBookingById((int) $idPesanan);

        if ($pesanan === null) {
            $request->session()->forget('verified_booking_id');

            return redirect()->route('cek-pesanan.index');
        }

        $booking = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        if ($request->wantsJson()) {
            return response()->json(['data' => $booking]);
        }

        return view('pelanggan.cek-pesanan.detail', [
            'booking' => $booking,
        ]);
    }

    public function keluar(Request $request): RedirectResponse
    {
        $request->session()->forget('verified_booking_id');

        return redirect()->route('cek-pesanan.index');
    }
}
