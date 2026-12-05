<?php

namespace App\Http\Requests;

use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class CheckStockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        // Parameter batas hari booking diambil dari tabel `pengaturan`.
        $minHari = max(1, BookingService::ambilPengaturanInt('min_hari_booking', 3));
        $maksHari = max($minHari, BookingService::ambilPengaturanInt('maks_hari_booking', 365));

        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $tanggalMin = $hariIni->copy()->addDays($minHari)->toDateString();
        $tanggalMax = $hariIni->copy()->addDays($maksHari)->toDateString();

        return [
            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                "after_or_equal:{$tanggalMin}",
                "before_or_equal:{$tanggalMax}",
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $minHari = max(1, BookingService::ambilPengaturanInt('min_hari_booking', 3));
        $maksHari = max($minHari, BookingService::ambilPengaturanInt('maks_hari_booking', 365));

        return [
            'tanggal.required' => 'Tanggal acara wajib dipilih.',
            'tanggal.date_format' => 'Format tanggal harus YYYY-MM-DD.',
            'tanggal.after_or_equal' => "Tanggal acara minimal {$minHari} hari dari hari ini.",
            'tanggal.before_or_equal' => "Tanggal acara maksimal {$maksHari} hari ke depan.",
        ];
    }
}
