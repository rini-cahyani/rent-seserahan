<?php

namespace App\Http\Requests;

use App\Services\BookingService;
use Illuminate\Foundation\Http\FormRequest;

class CheckBookingStatusRequest extends FormRequest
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
        return [
            'kode_booking' => [
                'required',
                'string',
                'max:12',
            ],
            'nomor_whatsapp' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (BookingService::normalisasiWhatsApp((string) $value) === null) {
                        $fail('Format nomor WhatsApp tidak valid.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode_booking.required' => 'Kode booking wajib diisi.',
            'kode_booking.max' => 'Kode booking maksimal 12 karakter.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
        ];
    }

    public function kodeBookingBersih(): string
    {
        return strtoupper(trim((string) $this->validated('kode_booking')));
    }

    public function nomorWhatsAppNormalized(): string
    {
        return (string) BookingService::normalisasiWhatsApp((string) $this->validated('nomor_whatsapp'));
    }
}
