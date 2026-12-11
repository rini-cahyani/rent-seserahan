<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\CatatanStatusPesanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PembayaranController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {}

    public function create(Request $request): View|RedirectResponse|JsonResponse
    {
        $pesanan = $this->ambilPesananDariSesi($request);

        if ($pesanan === null) {
            return $this->responSesiTidakDitemukan($request);
        }

        $booking = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        if (! $booking['bisa_unggah_bukti']) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Pesanan ini tidak dapat mengunggah bukti pembayaran DP saat ini.',
                    'data' => $booking,
                ], 422);
            }

            return redirect()
                ->route('pembayaran.status')
                ->with('info', 'Unggah bukti pembayaran DP hanya tersedia saat status pesanan Menunggu Pembayaran DP dan belum melewati batas waktu.');
        }

        $data = [
            'booking' => $booking,
            'tanggalHariIni' => Carbon::now(BookingService::ZONA_WAKTU)->toDateString(),
        ];

        if ($request->wantsJson()) {
            return response()->json(['data' => $data]);
        }

        return view('pelanggan.pembayaran.upload', $data);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $pesananSesi = $this->ambilPesananDariSesi($request);

        if ($pesananSesi === null) {
            return $this->responSesiTidakDitemukan($request);
        }

        $hariIni = Carbon::now(BookingService::ZONA_WAKTU)->toDateString();

        $validated = Validator::make(
            $request->all(),
            [
                'nama_pengirim' => ['nullable', 'string', 'max:100'],
                'tanggal_pembayaran' => [
                    'required',
                    'date_format:Y-m-d',
                    "before_or_equal:{$hariIni}",
                ],
                'bukti_pembayaran' => [
                    'required',
                    'file',
                    'mimes:jpg,jpeg,png,pdf',
                    'mimetypes:image/jpeg,image/png,application/pdf',
                    'max:2048',
                ],
            ],
            [
                'nama_pengirim.max' => 'Nama pengirim maksimal 100 karakter.',
                'tanggal_pembayaran.required' => 'Tanggal pembayaran wajib diisi.',
                'tanggal_pembayaran.date_format' => 'Format tanggal pembayaran harus YYYY-MM-DD.',
                'tanggal_pembayaran.before_or_equal' => 'Tanggal pembayaran tidak boleh melebihi hari ini.',
                'bukti_pembayaran.required' => 'Bukti pembayaran wajib diunggah.',
                'bukti_pembayaran.file' => 'Bukti pembayaran harus berupa berkas yang valid.',
                'bukti_pembayaran.mimes' => 'Format berkas harus JPG, PNG, atau PDF.',
                'bukti_pembayaran.mimetypes' => 'Tipe berkas tidak didukung. Gunakan JPG, PNG, atau PDF asli.',
                'bukti_pembayaran.max' => 'Ukuran berkas bukti pembayaran maksimal 2 MB.',
            ]
        )->validate();

        $file = $request->file('bukti_pembayaran');
        $ekstensi = strtolower((string) ($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg'));
        $namaFile = Str::random(40).'.'.$ekstensi;
        $pathTersimpan = Storage::disk('public')->putFileAs('bukti_pembayaran', $file, $namaFile);

        if (! $pathTersimpan) {
            throw ValidationException::withMessages([
                'bukti_pembayaran' => 'Gagal menyimpan berkas bukti pembayaran. Silakan coba lagi.',
            ]);
        }

        try {
            $idPesanan = (int) $pesananSesi->id_pesanan;

            DB::transaction(function () use ($idPesanan, $validated, $pathTersimpan): void {
                $pesanan = Pesanan::where('id_pesanan', $idPesanan)
                    ->lockForUpdate()
                    ->first();

                if ($pesanan === null) {
                    throw ValidationException::withMessages([
                        'bukti_pembayaran' => 'Data pesanan tidak ditemukan.',
                    ]);
                }

                $sekarang = Carbon::now(BookingService::ZONA_WAKTU);
                $batasPembayaran = Carbon::parse(
                    $pesanan->getRawOriginal('batas_pembayaran') ?? $pesanan->batas_pembayaran,
                    BookingService::ZONA_WAKTU
                );

                if (
                    $pesanan->status_pesanan === BookingService::STATUS_MENUNGGU_DP
                    && $batasPembayaran->lessThanOrEqualTo($sekarang)
                ) {
                    $pesanan->update([
                        'status_pesanan' => BookingService::STATUS_KEDALUWARSA,
                    ]);

                    CatatanStatusPesanan::create([
                        'id_pesanan' => $pesanan->id_pesanan,
                        'status_sebelumnya' => BookingService::STATUS_MENUNGGU_DP,
                        'status_baru' => BookingService::STATUS_KEDALUWARSA,
                        'pelaku' => 'sistem',
                        'catatan' => 'Batas waktu pembayaran DP 48 jam telah berakhir.',
                    ]);

                    throw ValidationException::withMessages([
                        'bukti_pembayaran' => 'Batas waktu pembayaran DP telah berakhir sehingga pesanan berstatus Kedaluwarsa.',
                    ]);
                }

                if ($pesanan->status_pesanan !== BookingService::STATUS_MENUNGGU_DP) {
                    throw ValidationException::withMessages([
                        'bukti_pembayaran' => 'Bukti pembayaran DP tidak dapat diunggah karena status pesanan saat ini adalah '.$pesanan->status_pesanan.'.',
                    ]);
                }

                $adaDpMenunggu = Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
                    ->where('jenis_pembayaran', 'DP')
                    ->where('status_pembayaran', BookingService::BAYAR_MENUNGGU_VERIFIKASI)
                    ->exists();

                if ($adaDpMenunggu) {
                    throw ValidationException::withMessages([
                        'bukti_pembayaran' => 'Bukti pembayaran DP sebelumnya masih menunggu verifikasi admin.',
                    ]);
                }

                $namaPengirim = isset($validated['nama_pengirim'])
                    ? trim((string) $validated['nama_pengirim'])
                    : '';

                Pembayaran::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'jenis_pembayaran' => 'DP',
                    'jumlah_pembayaran' => (int) $pesanan->nominal_dp,
                    'tanggal_pembayaran' => $validated['tanggal_pembayaran'],
                    'nama_pengirim' => $namaPengirim !== '' ? $namaPengirim : null,
                    'bukti_pembayaran' => $pathTersimpan,
                    'status_pembayaran' => BookingService::BAYAR_MENUNGGU_VERIFIKASI,
                ]);

                $pesanan->update([
                    'status_pesanan' => BookingService::STATUS_MENUNGGU_VERIFIKASI,
                ]);

                
                CatatanStatusPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'status_sebelumnya' => BookingService::STATUS_MENUNGGU_DP,
                    'status_baru' => BookingService::STATUS_MENUNGGU_VERIFIKASI,
                    'waktu_perubahan' => now(),
                    'pelaku' => 'pelanggan',
                    'keterangan' => 'Pelanggan mengunggah bukti pembayaran DP.',
                ]);

            });
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($pathTersimpan);

            throw $e;
        }

        // Pastikan sesi verifikasi aktif agar pelanggan bisa langsung melihat status pembayaran & detail pesanan
        $request->session()->put('verified_booking_id', (int) $pesananSesi->id_pesanan);

        $pesananTerbaru = $this->bookingService->cariBookingById((int) $pesananSesi->id_pesanan);
        $dataTerbaru = $pesananTerbaru
            ? $this->bookingService->susunDataStatusUntukPelanggan($pesananTerbaru)
            : null;

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Bukti pembayaran DP berhasil diunggah dan sedang menunggu verifikasi admin.',
                'data' => $dataTerbaru,
            ], 201);
        }

        return redirect()
            ->route('pembayaran.status')
            ->with('success', 'Bukti pembayaran DP berhasil diunggah. Pesanan Anda sedang menunggu verifikasi admin.');
    }

    public function status(Request $request): View|RedirectResponse|JsonResponse
    {
        $pesanan = $this->ambilPesananDariSesi($request);

        if ($pesanan === null) {
            return $this->responSesiTidakDitemukan($request);
        }

        $booking = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        $dpTerbaru = Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
            ->where('jenis_pembayaran', 'DP')
            ->orderByDesc('id_pembayaran')
            ->first();

        $ringkasanDp = $dpTerbaru ? [
            'jumlah_pembayaran' => (int) $dpTerbaru->jumlah_pembayaran,
            'jumlah_pembayaran_format' => BookingService::formatRupiah((int) $dpTerbaru->jumlah_pembayaran),
            'tanggal_pembayaran' => $dpTerbaru->tanggal_pembayaran?->toDateString(),
            'tanggal_pembayaran_format' => $dpTerbaru->tanggal_pembayaran
                ? BookingService::formatTanggalIndonesia($dpTerbaru->tanggal_pembayaran)
                : '-',
            'nama_pengirim' => $dpTerbaru->nama_pengirim,
            'status_pembayaran' => $dpTerbaru->status_pembayaran,
            'catatan_verifikasi' => $dpTerbaru->catatan_verifikasi,
        ] : null;

        $data = [
            'booking' => $booking,
            'dpTerbaru' => $ringkasanDp,
        ];

        if ($request->wantsJson()) {
            return response()->json(['data' => $data]);
        }

        return view('pelanggan.pembayaran.status', $data);
    }

    private function ambilPesananDariSesi(Request $request): ?Pesanan
    {
        $idPesanan = $request->session()->get('verified_booking_id')
            ?? $request->session()->get('booking_success_id');

        if (! $idPesanan) {
            return null;
        }

        $pesanan = $this->bookingService->cariBookingById((int) $idPesanan);

        if ($pesanan === null) {
            $request->session()->forget(['verified_booking_id', 'booking_success_id']);

            return null;
        }

        return $pesanan;
    }

    private function responSesiTidakDitemukan(Request $request): RedirectResponse|JsonResponse
    {
        $pesan = 'Silakan verifikasi Kode Booking dan Nomor WhatsApp terlebih dahulu untuk mengakses halaman pembayaran.';

        if ($request->wantsJson()) {
            return response()->json(['message' => $pesan], 403);
        }

        return redirect()
            ->route('cek-pesanan.index')
            ->with('info', $pesan);
    }
}
