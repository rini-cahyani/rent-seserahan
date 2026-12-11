<?php

namespace App\Http\Controllers\Pelanggan;

use App\Http\Controllers\Controller;
use App\Models\OpsiWarna;
use App\Models\Produk;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function __construct(
        private readonly BookingService $bookingService
    ) {}

    public function create(Request $request): View|JsonResponse
    {
        $minHari = max(1, BookingService::ambilPengaturanInt('min_hari_booking', 3));
        $maksHari = max($minHari, BookingService::ambilPengaturanInt('maks_hari_booking', 365));
        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();

        $daftarProduk = $this->bookingService->ambilDaftarProdukAktif();
        $opsiWarna = $this->bookingService->ambilOpsiWarnaAktif();
        $pengaturan = BookingService::ambilBanyakPengaturan([
            'persen_dp',
            'batas_pembayaran_jam',
            'hari_batas_kembali',
            'nomor_wa_admin',
            'alamat_pengambilan',
            'jam_operasional',
        ]);

        $dataView = [
            'daftarProduk' => $daftarProduk,
            'warnaBunga' => $opsiWarna['bunga'],
            'warnaKain' => $opsiWarna['kain'],
            'pengaturan' => $pengaturan,
            'tanggalMin' => $hariIni->copy()->addDays($minHari)->toDateString(),
            'tanggalMax' => $hariIni->copy()->addDays($maksHari)->toDateString(),
            'minHari' => $minHari,
            'maksHari' => $maksHari,
        ];

        if ($request->wantsJson()) {
            return response()->json($dataView);
        }

        return view('pelanggan.booking.create', $dataView);
    }

    public function cekStok(Request $request): JsonResponse
    {
        $request->validate([
            'tanggal_acara' => ['required', 'date_format:Y-m-d'],
        ]);

        $tanggalAcara = Carbon::parse(
            $request->tanggal_acara,
            'Asia/Jakarta'
        )->startOfDay();

        $periodeStok = $this->bookingService->tentukanPeriodeStok(
            $tanggalAcara
        );

        $daftarProduk = Produk::where('status_produk', 'aktif')
            ->orderBy('id_produk')
            ->get();

        $stokService = app(\App\Services\StokService::class);

        $daftarStok = $daftarProduk->map(function ($produk) use (
            $stokService,
            $periodeStok
        ) {
            return $stokService->ringkasan($produk, $periodeStok);
        });

        return response()->json([
            'periode_stok' => $periodeStok->toDateString(),
            'daftar_stok' => $daftarStok,
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $payload = $this->validasiInputBooking($request);
        $idPesanan = $this->bookingService->buatBooking($payload);

        $request->session()->put('booking_success_id', $idPesanan);

        $pesanan = $this->bookingService->cariBookingById($idPesanan);
        $dataSukses = $pesanan ? $this->bookingService->susunDataStatusUntukPelanggan($pesanan) : null;

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Pengajuan booking berhasil dibuat.',
                'data' => $dataSukses,
            ], 201);
        }

        return redirect()->route('booking.sukses');
    }

    public function sukses(Request $request): View|RedirectResponse|JsonResponse
    {
        $idPesanan = $request->session()->get('booking_success_id');

        if (! $idPesanan) {
            if ($request->wantsJson()) {
                return response()->json([
                    'message' => 'Sesi halaman sukses booking tidak ditemukan.',
                ], 404);
            }

            return redirect()->route('booking.create');
        }

        $pesanan = $this->bookingService->cariBookingById((int) $idPesanan);

        if ($pesanan === null) {
            $request->session()->forget('booking_success_id');

            return redirect()->route('booking.create');
        }

        $booking = $this->bookingService->susunDataStatusUntukPelanggan($pesanan);

        if ($request->wantsJson()) {
            return response()->json(['data' => $booking]);
        }

        return view('pelanggan.booking.sukses', [
            'booking' => $booking,
        ]);
    }

    private function validasiInputBooking(Request $request): array
    {
        $minHari = max(1, BookingService::ambilPengaturanInt('min_hari_booking', 3));
        $maksHari = max($minHari, BookingService::ambilPengaturanInt('maks_hari_booking', 365));

        $hariIni = Carbon::now('Asia/Jakarta')->startOfDay();
        $tanggalMin = $hariIni->copy()->addDays($minHari)->toDateString();
        $tanggalMax = $hariIni->copy()->addDays($maksHari)->toDateString();

        $validator = Validator::make(
            $request->all(),
            [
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
                'metode_pengambilan' => [
                    'required',
                    'string',
                    Rule::in([
                        BookingService::METODE_AMBIL_SENDIRI,
                        BookingService::METODE_JASA_KIRIM,
                    ]),
                ],
                'alamat' => [
                    'nullable',
                    'required_if:metode_pengambilan,'.BookingService::METODE_JASA_KIRIM,
                    'string',
                    'max:1000',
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
            ],
            [
                'nama_pelanggan.required' => 'Nama lengkap wajib diisi.',
                'nama_pelanggan.min' => 'Nama lengkap minimal 3 karakter.',
                'nama_pelanggan.max' => 'Nama lengkap maksimal 100 karakter.',
                'nama_pelanggan.regex' => 'Nama lengkap hanya boleh berisi huruf, spasi, titik, apostrof, dan tanda hubung.',
                'nomor_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
                'tanggal_acara.required' => 'Tanggal acara wajib dipilih.',
                'tanggal_acara.date_format' => 'Format tanggal acara tidak valid.',
                'tanggal_acara.after_or_equal' => "Tanggal acara minimal {$minHari} hari dari tanggal pemesanan hari ini.",
                'tanggal_acara.before_or_equal' => "Tanggal acara maksimal {$maksHari} hari ke depan.",
                'metode_pengambilan.required' => 'Metode pengambilan wajib dipilih.',
                'metode_pengambilan.in' => 'Metode pengambilan harus Ambil Sendiri atau Jasa Kirim.',
                'alamat.required_if' => 'Alamat lengkap wajib diisi jika memilih metode Jasa Kirim.',
                'alamat.max' => 'Alamat maksimal 1000 karakter.',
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
            ]
        );

        $validator->after(function ($validator) use ($request) {
            $items = $request->input('items');

            if (! is_array($items) || $items === []) {
                return;
            }

            $produkAktif = Produk::where('status_produk', 'aktif')
                ->get()
                ->keyBy('id_produk');

            $warnaBungaAktif = OpsiWarna::where('jenis_warna', 'bunga')
                ->where('status', 'aktif')
                ->pluck('nama_warna')
                ->all();

            $warnaKainAktif = OpsiWarna::where('jenis_warna', 'kain')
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

        $validated = $validator->validate();
        $validated['nomor_whatsapp'] = BookingService::normalisasiWhatsApp($validated['nomor_whatsapp']);

        return $validated;
    }
}
