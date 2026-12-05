<?php

namespace App\Http\Requests;

use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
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
            'nama_pelanggan' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'regex:/^[\pL\s.\'-]+$/u',
            ],
            'nomor_whatsapp' => [
                'required',
                'string',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (BookingService::normalisasiWhatsApp((string) $value) === null) {
                        $fail('Nomor WhatsApp harus diawali 08, +62, atau 62 dan terdiri dari 10 sampai 15 digit.');
                    }
                },
            ],
            'tanggal_acara' => [
                'required',
                'date_format:Y-m-d',
                "after_or_equal:{$tanggalMin}",
                "before_or_equal:{$tanggalMax}",
            ],
            'catatan_pelanggan' => [
                'nullable',
                'string',
                'max:1000',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.id_produk' => [
                'required',
                'integer',
            ],
            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.warna_bunga' => [
                'required',
                'string',
                'max:50',
            ],
            'items.*.warna_kain' => [
                'nullable',
                'string',
                'max:50',
            ],
            'items.*.catatan_dekorasi' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $items = $this->input('items');

            if (! is_array($items) || $items === []) {
                return;
            }

            // nama tabel & status aktif pada `produk` dan `opsi_warna` perlu disesuaikan.
            $produkAktif = DB::table('produk')
                ->where('status_produk', 'aktif')
                ->get()
                ->keyBy('id_produk');

            $warnaBungaAktif = DB::table('opsi_warna')
                ->where('jenis_warna', 'bunga')
                ->where('status', 'aktif')
                ->pluck('nama_warna')
                ->all();

            $warnaKainAktif = DB::table('opsi_warna')
                ->where('jenis_warna', 'kain')
                ->where('status', 'aktif')
                ->pluck('nama_warna')
                ->all();

            foreach ($items as $index => $item) {
                $barisKe = is_numeric($index) ? ((int) $index + 1) : $index;
                $idProduk = isset($item['id_produk']) ? (int) $item['id_produk'] : 0;
                $produk = $produkAktif->get($idProduk);

                if ($produk === null) {
                    $validator->errors()->add(
                        "items.{$index}.id_produk",
                        "Produk pada baris item #{$barisKe} tidak ditemukan atau sudah tidak aktif."
                    );

                    continue;
                }

                $warnaBunga = trim((string) ($item['warna_bunga'] ?? ''));
                if ($warnaBunga === '' || ! in_array($warnaBunga, $warnaBungaAktif, true)) {
                    $validator->errors()->add(
                        "items.{$index}.warna_bunga",
                        "Warna bunga pada baris item #{$barisKe} harus dipilih dari daftar warna aktif."
                    );
                }

                $warnaKain = isset($item['warna_kain']) ? trim((string) $item['warna_kain']) : '';
                $memilikiWarnaKain = $produk->jenis === BookingService::JENIS_HIDDEN_BOX;

                if ($memilikiWarnaKain) {
                    if ($warnaKain === '') {
                        $validator->errors()->add(
                            "items.{$index}.warna_kain",
                            "Warna kain wajib dipilih untuk {$produk->nama_produk} pada baris item #{$barisKe}."
                        );
                    } elseif (! in_array($warnaKain, $warnaKainAktif, true)) {
                        $validator->errors()->add(
                            "items.{$index}.warna_kain",
                            "Warna kain pada baris item #{$barisKe} harus dipilih dari daftar warna aktif."
                        );
                    }
                } elseif ($warnaKain !== '') {
                    $validator->errors()->add(
                        "items.{$index}.warna_kain",
                        "Crystal Box pada baris item #{$barisKe} tidak menyediakan pilihan warna kain."
                    );
                }
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $minHari = max(1, BookingService::ambilPengaturanInt('min_hari_booking', 3));
        $maksHari = max($minHari, BookingService::ambilPengaturanInt('maks_hari_booking', 365));

        return [
            'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
            'nama_pelanggan.min' => 'Nama lengkap minimal 3 karakter.',
            'nama_pelanggan.max' => 'Nama lengkap maksimal 100 karakter.',
            'nama_pelanggan.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.',
            'nomor_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'tanggal_acara.required' => 'Tanggal acara wajib dipilih.',
            'tanggal_acara.date_format' => 'Format tanggal acara tidak valid.',
            'tanggal_acara.after_or_equal' => "Tanggal acara minimal {$minHari} hari dari tanggal pemesanan hari ini.",
            'tanggal_acara.before_or_equal' => "Tanggal acara maksimal {$maksHari} hari ke depan.",
            'catatan_pelanggan.max' => 'Catatan tambahan pesanan maksimal 1000 karakter.',
            'items.required' => 'Minimal harus ada 1 baris produk yang dipesan.',
            'items.array' => 'Format daftar produk tidak valid.',
            'items.min' => 'Minimal harus ada 1 baris produk yang dipesan.',
            'items.*.id_produk.required' => 'Produk pada setiap baris wajib dipilih.',
            'items.*.id_produk.integer' => 'Pilihan produk tidak valid.',
            'items.*.jumlah.required' => 'Jumlah unit pada setiap baris wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah unit harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah unit minimal 1 pada setiap baris.',
            'items.*.warna_bunga.required' => 'Warna bunga wajib dipilih untuk setiap baris.',
            'items.*.warna_bunga.max' => 'Nama warna bunga maksimal 50 karakter.',
            'items.*.warna_kain.max' => 'Nama warna kain maksimal 50 karakter.',
            'items.*.catatan_dekorasi.max' => 'Catatan dekorasi per baris maksimal 500 karakter.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function payloadBooking(): array
    {
        $validated = $this->validated();
        $validated['nomor_whatsapp'] = BookingService::normalisasiWhatsApp($validated['nomor_whatsapp']);

        return $validated;
    }
}
