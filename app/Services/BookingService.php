<?php

namespace App\Services;

use App\Models\CatatanStatusPesanan;
use App\Models\DetailPesanan;
use App\Models\OpsiWarna;
use App\Models\Pembayaran;
use App\Models\Pengaturan;
use App\Models\PermintaanDekorasi;
use App\Models\Pesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Throwable;

class BookingService
{
    public const ZONA_WAKTU = 'Asia/Jakarta';
    private const KODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public const STATUS_MENUNGGU_DP = 'Menunggu Pembayaran DP';
    public const STATUS_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const STATUS_DISETUJUI = 'Disetujui';
    public const STATUS_DITOLAK = 'Ditolak';
    public const STATUS_KEDALUWARSA = 'Kedaluwarsa';
    public const STATUS_MENUNGGU_PENGAMBILAN = 'Menunggu Pengambilan';
    public const STATUS_SEDANG_DISEWA = 'Sedang Disewa';
    public const STATUS_MENUNGGU_PEMERIKSAAN = 'Menunggu Pemeriksaan';
    public const STATUS_SELESAI = 'Selesai';
    public const STATUS_DIBATALKAN = 'Dibatalkan';

    public const JENIS_HIDDEN_BOX = 'hidden_box';
    public const JENIS_CRYSTAL_BOX = 'crystal_box';

    public const METODE_AMBIL_SENDIRI = 'Ambil Sendiri';
    public const METODE_JASA_KIRIM = 'Jasa Kirim';

    public const BAYAR_BELUM_DIBAYAR = 'Belum Dibayar';
    public const BAYAR_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const BAYAR_DP_TERVERIFIKASI = 'DP Terverifikasi';
    public const BAYAR_DITOLAK = 'Ditolak';
    public const BAYAR_LUNAS = 'Lunas';

    private const PENGATURAN_DEFAULT = [
        'persen_dp' => '20',
        'batas_pembayaran_jam' => '48',
        'min_hari_booking' => '3',
        'maks_hari_booking' => '365',
        'hari_batas_kembali' => '2',
        'nomor_wa_admin' => '6281234567890',
        'info_rekening' => 'BCA 1234567890 a.n. TwinsArt Florist',
        'alamat_pengambilan' => 'Jl. Melati Indah No. 18, Bandung',
        'jam_operasional' => 'Senin - Minggu, 09.00 - 17.00 WIB',
    ];

    private const NAMA_HARI = [
        0 => 'Minggu',
        1 => 'Senin',
        2 => 'Selasa',
        3 => 'Rabu',
        4 => 'Kamis',
        5 => 'Jumat',
        6 => 'Sabtu',
    ];

    private const NAMA_BULAN = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    // ========================
    // HELPER PENGATURAN & FORMAT
    // ========================

    public static function ambilPengaturan(string $kunci, mixed $default = null): mixed
    {
        $fallback = $default ?? (self::PENGATURAN_DEFAULT[$kunci] ?? null);

        try {
            $nilai = Pengaturan::where('kunci', $kunci)->value('nilai');

            return ($nilai === null || $nilai === '') ? $fallback : $nilai;
        } catch (Throwable) {
            return $fallback;
        }
    }

    public static function ambilPengaturanInt(string $kunci, int $default): int
    {
        return (int) self::ambilPengaturan($kunci, $default);
    }

    public static function ambilBanyakPengaturan(array $daftarKunci): array
    {
        $hasil = [];

        foreach ($daftarKunci as $kunci) {
            $hasil[$kunci] = self::PENGATURAN_DEFAULT[$kunci] ?? null;
        }

        try {
            $rows = Pengaturan::whereIn('kunci', $daftarKunci)->pluck('nilai', 'kunci');

            foreach ($rows as $kunci => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    $hasil[$kunci] = $nilai;
                }
            }
        } catch (Throwable) {
            // Gunakan nilai default bila tabel pengaturan belum tersedia
        }

        return $hasil;
    }

    public static function normalisasiWhatsApp(?string $input): ?string
    {
        if ($input === null) {
            return null;
        }

        $bersih = preg_replace('/[\s\-\.\(\)]+/', '', trim($input)) ?? '';

        if ($bersih === '') {
            return null;
        }

        if (str_starts_with($bersih, '+62')) {
            $bersih = '62'.substr($bersih, 3);
        } elseif (str_starts_with($bersih, '08')) {
            $bersih = '62'.substr($bersih, 1);
        } elseif (! str_starts_with($bersih, '62')) {
            return null;
        }

        if (! preg_match('/^62[0-9]{8,13}$/', $bersih)) {
            return null;
        }

        return $bersih;
    }

    public static function formatRupiah(int|float $nominal): string
    {
        return 'Rp '.number_format((float) $nominal, 0, ',', '.');
    }

    public static function formatTanggalIndonesia(CarbonInterface $tanggal, bool $denganHari = false): string
    {
        $hari = self::NAMA_HARI[(int) $tanggal->dayOfWeek] ?? '';
        $bulan = self::NAMA_BULAN[(int) $tanggal->month] ?? '';
        $hasil = $tanggal->day.' '.$bulan.' '.$tanggal->year;

        return $denganHari ? "{$hari}, {$hasil}" : $hasil;
    }

    public static function formatWaktuWib(CarbonInterface $waktu): string
    {
        $wib = $waktu->copy()->setTimezone(self::ZONA_WAKTU);

        return self::formatTanggalIndonesia($wib).', '.$wib->format('H.i').' WIB';
    }

    public static function buatLinkWhatsApp(string $nomor, string $pesan = ''): string
    {
        $normalized = self::normalisasiWhatsApp($nomor) ?? preg_replace('/\D+/', '', $nomor);
        $url = 'https://wa.me/'.$normalized;

        return $pesan !== '' ? $url.'?text='.rawurlencode($pesan) : $url;
    }

    public function tentukanPeriodeStok(CarbonInterface $tanggalAcara): Carbon
    {
        $tanggal = Carbon::instance($tanggalAcara)->startOfDay();

        if ($tanggal->isSaturday()) {
            return $tanggal;
        }

        if ($tanggal->isSunday()) {
            return $tanggal->copy()->subDay();
        }

        return $tanggal;
    }

    // ========================
    // DATA REFERENSI FORM BOOKING
    // ========================

    public function ambilDaftarProdukAktif(): array
    {
        $rows = Produk::where('status_produk', 'aktif')
            ->orderBy('id_produk')
            ->get();

        return $rows->map(function (Produk $produk): array {
            return [
                'id_produk' => (int) $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'jenis' => $produk->jenis,
                'memiliki_warna_kain' => $produk->jenis === self::JENIS_HIDDEN_BOX,
                'harga_sewa' => (int) $produk->harga_sewa,
                'stok_fisik' => (int) $produk->stok_fisik,
            ];
        })->values()->all();
    }

    public function ambilOpsiWarnaAktif(): array
    {
        $warnaBunga = OpsiWarna::where('jenis_warna', 'bunga')
            ->where('status', 'aktif')
            ->orderBy('nama_warna')
            ->pluck('nama_warna')
            ->all();

        $warnaKain = OpsiWarna::where('jenis_warna', 'kain')
            ->where('status', 'aktif')
            ->orderBy('nama_warna')
            ->pluck('nama_warna')
            ->all();

        return [
            'bunga' => $warnaBunga,
            'kain' => $warnaKain,
        ];
    }

    // ========================
    // PENYIMPANAN BOOKING
    // ========================

    public function buatBooking(array $data): int
    {
        return DB::transaction(function () use ($data): int {
            $sekarang = Carbon::now(self::ZONA_WAKTU);
            $tanggalAcara = Carbon::parse($data['tanggal_acara'], self::ZONA_WAKTU)->startOfDay();
            $periodeStok = $this->tentukanPeriodeStok($tanggalAcara);
            $items = $data['items'];

            $productIds = collect($items)
                ->pluck('id_produk')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            $produkTerkunci = Produk::whereIn('id_produk', $productIds)
                ->where('status_produk', 'aktif')
                ->orderBy('id_produk')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_produk');

            if ($produkTerkunci->count() !== count($productIds)) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu produk yang dipilih sudah tidak tersedia atau tidak aktif.',
                ]);
            }

            app(StokService::class)->validasiKetersediaan(
                $items,
                $periodeStok,
                $produkTerkunci
            );

            $persenDp = max(1, min(100, self::ambilPengaturanInt('persen_dp', 20)));
            $batasJam = max(1, self::ambilPengaturanInt('batas_pembayaran_jam', 48));

            $totalBiaya = 0;
            $barisSiapSimpan = [];

            foreach ($items as $item) {
                $produk = $produkTerkunci->get((int) $item['id_produk']);
                $jumlah = (int) $item['jumlah'];
                $hargaSewa = (int) $produk->harga_sewa;
                $subtotal = $jumlah * $hargaSewa;
                $totalBiaya += $subtotal;

                $memilikiWarnaKain = $produk->jenis === self::JENIS_HIDDEN_BOX;

                $barisSiapSimpan[] = [
                    'id_produk' => (int) $produk->id_produk,
                    'jumlah' => $jumlah,
                    'harga_sewa' => $hargaSewa,
                    'subtotal' => $subtotal,
                    'warna_bunga' => trim((string) $item['warna_bunga']),
                    'warna_kain' => $memilikiWarnaKain ? trim((string) $item['warna_kain']) : null,
                    'catatan_dekorasi' => isset($item['catatan_dekorasi']) && trim((string) $item['catatan_dekorasi']) !== ''
                        ? trim((string) $item['catatan_dekorasi'])
                        : null,
                ];
            }

            $nominalDp = (int) ceil(($totalBiaya * $persenDp) / 100);
            $sisaPembayaran = $totalBiaya - $nominalDp;
            $kodeBooking = $this->generateKodeBookingUnik();
            $batasPembayaran = $sekarang->copy()->addHours($batasJam);

            $metodePengambilan = $data['metode_pengambilan'] ?? self::METODE_AMBIL_SENDIRI;
            $alamat = $metodePengambilan === self::METODE_JASA_KIRIM
                && isset($data['alamat'])
                && trim((string) $data['alamat']) !== ''
                ? trim((string) $data['alamat'])
                : null;

            $pesanan = Pesanan::create([
                'kode_booking' => $kodeBooking,
                'nama_pelanggan' => trim((string) $data['nama_pelanggan']),
                'nomor_whatsapp' => $data['nomor_whatsapp'],
                'tanggal_acara' => $tanggalAcara->toDateString(),
                'periode_stok' => $periodeStok->toDateString(),
                'tanggal_booking' => $sekarang,
                'batas_pembayaran' => $batasPembayaran,
                'total_biaya' => $totalBiaya,
                'nominal_dp' => $nominalDp,
                'sisa_pembayaran' => $sisaPembayaran,
                'persen_dp' => $persenDp,
                'alamat' => $alamat,
                'metode_pengambilan' => $metodePengambilan,
                'catatan_pelanggan' => isset($data['catatan_pelanggan']) && trim((string) $data['catatan_pelanggan']) !== ''
                    ? trim((string) $data['catatan_pelanggan'])
                    : null,
                'catatan_admin' => null,
                'status_pesanan' => self::STATUS_MENUNGGU_DP,
            ]);

            foreach ($barisSiapSimpan as $baris) {
                $detail = DetailPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'id_produk' => $baris['id_produk'],
                    'jumlah' => $baris['jumlah'],
                    'harga_sewa' => $baris['harga_sewa'],
                    'subtotal' => $baris['subtotal'],
                ]);

                PermintaanDekorasi::create([
                    'id_detail_pesanan' => $detail->id_detail_pesanan,
                    'warna_bunga' => $baris['warna_bunga'],
                    'warna_kain' => $baris['warna_kain'],
                    'catatan_dekorasi' => $baris['catatan_dekorasi'],
                ]);
            }

            CatatanStatusPesanan::create([
                'id_pesanan' => $pesanan->id_pesanan,
                'status_sebelumnya' => null,
                'status_baru' => self::STATUS_MENUNGGU_DP,
                'waktu_perubahan' => $sekarang,
                'id_pengguna' => null,
                'pelaku' => 'sistem',
                'keterangan' => 'Pengajuan booking berhasil dibuat oleh pelanggan.',
            ]);

            return (int) $pesanan->id_pesanan;
        });
    }

    private function generateKodeBookingUnik(): string
    {
        $panjangAlphabet = strlen(self::KODE_ALPHABET);

        do {
            $acak = '';

            for ($i = 0; $i < 8; $i++) {
                $acak .= self::KODE_ALPHABET[random_int(0, $panjangAlphabet - 1)];
            }

            $kode = 'TWA-'.$acak;
            $sudahAda = Pesanan::where('kode_booking', $kode)->exists();
        } while ($sudahAda);

        return $kode;
    }

    // ========================
    // PENCARIAN & STATUS PESANAN
    // ========================

    public function cariBookingTerverifikasi(string $kodeBooking, string $nomorWhatsAppNormalized): ?Pesanan
    {
        return Pesanan::with(['detailPesanan.produk', 'detailPesanan.permintaanDekorasi'])
            ->where('kode_booking', strtoupper(trim($kodeBooking)))
            ->where('nomor_whatsapp', $nomorWhatsAppNormalized)
            ->first();
    }

    public function cariBookingById(int $idPesanan): ?Pesanan
    {
        return Pesanan::with(['detailPesanan.produk', 'detailPesanan.permintaanDekorasi'])
            ->find($idPesanan);
    }

    public function susunDataStatusUntukPelanggan(Pesanan $pesanan): array
    {
        $sekarang = Carbon::now(self::ZONA_WAKTU);
        $tanggalAcara = Carbon::parse($pesanan->tanggal_acara->format('Y-m-d'), self::ZONA_WAKTU)->startOfDay();
        $tanggalBooking = Carbon::parse($pesanan->getRawOriginal('tanggal_booking') ?? $pesanan->tanggal_booking, self::ZONA_WAKTU);
        $batasPembayaran = Carbon::parse($pesanan->getRawOriginal('batas_pembayaran') ?? $pesanan->batas_pembayaran, self::ZONA_WAKTU);
        $hariBatasKembali = max(1, self::ambilPengaturanInt('hari_batas_kembali', 2));

        $pengambilan = $tanggalAcara->copy()->subDay();
        $pengembalian = $tanggalAcara->copy()->addDays($hariBatasKembali);

        $statusEfektif = $pesanan->status_pesanan;

        if (
            $statusEfektif === self::STATUS_MENUNGGU_DP
            && $batasPembayaran->lessThanOrEqualTo($sekarang)
        ) {
            $statusEfektif = self::STATUS_KEDALUWARSA;
        }

        $detailRows = DetailPesanan::with(['produk', 'permintaanDekorasi'])
            ->where('id_pesanan', $pesanan->id_pesanan)
            ->orderBy('id_detail_pesanan')
            ->get();

        $rincianItems = $detailRows->map(function (DetailPesanan $row): array {
            return [
                'id_detail_pesanan' => (int) $row->id_detail_pesanan,
                'id_produk' => (int) $row->id_produk,
                'nama_produk' => $row->produk?->nama_produk ?? '-',
                'jenis' => $row->produk?->jenis,
                'jumlah' => (int) $row->jumlah,
                'harga_sewa' => (int) $row->harga_sewa,
                'harga_sewa_format' => self::formatRupiah((int) $row->harga_sewa),
                'subtotal' => (int) $row->subtotal,
                'subtotal_format' => self::formatRupiah((int) $row->subtotal),
                'warna_bunga' => $row->permintaanDekorasi?->warna_bunga,
                'warna_kain' => $row->permintaanDekorasi?->warna_kain,
                'catatan_dekorasi' => $row->permintaanDekorasi?->catatan_dekorasi,
            ];
        })->values()->all();

        $daftarPembayaran = Pembayaran::where('id_pesanan', $pesanan->id_pesanan)
            ->orderByDesc('id_pembayaran')
            ->get();

        $statusPembayaran = $this->tentukanStatusPembayaranTampil($daftarPembayaran);
        $alasan = $this->ambilAlasanPenolakanAtauPembatalan(
            (int) $pesanan->id_pesanan,
            $statusEfektif,
            $daftarPembayaran
        );

        $pengaturan = self::ambilBanyakPengaturan([
            'nomor_wa_admin',
            'info_rekening',
            'alamat_pengambilan',
            'jam_operasional',
        ]);

        $bisaUnggahBukti = $statusEfektif === self::STATUS_MENUNGGU_DP
            && $batasPembayaran->greaterThan($sekarang);

        $urlUnggahBukti = Route::has('pembayaran.create')
            ? route('pembayaran.create')
            : null;

        $pesanAdmin = "Halo TwinsArt, saya ingin menanyakan status pesanan dengan kode booking {$pesanan->kode_booking} atas nama {$pesanan->nama_pelanggan}.";
        $pesanSimpan = "Simpan Kode Booking TwinsArt:\n"
            ."Kode: {$pesanan->kode_booking}\n"
            ."Nama: {$pesanan->nama_pelanggan}\n"
            .'Tanggal Acara: '.self::formatTanggalIndonesia($tanggalAcara, true)."\n"
            .'Total Biaya: '.self::formatRupiah((int) $pesanan->total_biaya)."\n"
            ."DP ({$pesanan->persen_dp}%): ".self::formatRupiah((int) $pesanan->nominal_dp)."\n"
            .'Batas Bayar DP: '.self::formatWaktuWib($batasPembayaran);

        return [
            'id_pesanan' => (int) $pesanan->id_pesanan,
            'kode_booking' => $pesanan->kode_booking,
            'nama_pelanggan' => $pesanan->nama_pelanggan,
            'nomor_whatsapp' => $pesanan->nomor_whatsapp,
            'metode_pengambilan' => $pesanan->metode_pengambilan ?? self::METODE_AMBIL_SENDIRI,
            'alamat' => $pesanan->alamat,
            'catatan_pelanggan' => $pesanan->catatan_pelanggan,
            'tanggal_acara' => $tanggalAcara->toDateString(),
            'tanggal_acara_format' => self::formatTanggalIndonesia($tanggalAcara, true),
            'tanggal_booking_format' => self::formatWaktuWib($tanggalBooking),
            'batas_pembayaran_format' => self::formatWaktuWib($batasPembayaran),
            'tanggal_pengambilan_format' => self::formatTanggalIndonesia($pengambilan),
            'tanggal_pengembalian_format' => self::formatTanggalIndonesia($pengembalian),
            'persen_dp' => (int) $pesanan->persen_dp,
            'total_biaya' => (int) $pesanan->total_biaya,
            'total_biaya_format' => self::formatRupiah((int) $pesanan->total_biaya),
            'nominal_dp' => (int) $pesanan->nominal_dp,
            'nominal_dp_format' => self::formatRupiah((int) $pesanan->nominal_dp),
            'sisa_pembayaran' => (int) $pesanan->sisa_pembayaran,
            'sisa_pembayaran_format' => self::formatRupiah((int) $pesanan->sisa_pembayaran),
            'status_pesanan' => $statusEfektif,
            'status_pembayaran' => $statusPembayaran,
            'penjelasan_status' => $this->penjelasanStatus($statusEfektif),
            'langkah_selanjutnya' => $this->langkahSelanjutnyaStatus($statusEfektif),
            'alasan_penolakan_atau_pembatalan' => $alasan,
            'bisa_unggah_bukti' => $bisaUnggahBukti,
            'items' => $rincianItems,
            'total_unit' => collect($rincianItems)->sum('jumlah'),
            'info_rekening' => $pengaturan['info_rekening'],
            'alamat_pengambilan' => $pengaturan['alamat_pengambilan'],
            'jam_operasional' => $pengaturan['jam_operasional'],
            'link_wa_admin' => self::buatLinkWhatsApp((string) $pengaturan['nomor_wa_admin'], $pesanAdmin),
            'link_simpan_wa' => self::buatLinkWhatsApp($pesanan->nomor_whatsapp, $pesanSimpan),
            'url_unggah_bukti' => $urlUnggahBukti,
            'linimasa' => $this->susunLinimasaStatus(
                $statusEfektif,
                $tanggalBooking,
                $pengambilan,
                $pengembalian,
                $daftarPembayaran
            ),
        ];
    }

    private function susunLinimasaStatus(
        string $statusEfektif,
        CarbonInterface $tanggalBooking,
        CarbonInterface $pengambilan,
        CarbonInterface $pengembalian,
        Collection $daftarPembayaran
    ): array {
        $dpTerbaru = $daftarPembayaran->firstWhere('jenis_pembayaran', 'DP');
        $waktuUploadDp = $dpTerbaru?->created_at
            ? self::formatWaktuWib(Carbon::parse($dpTerbaru->created_at, self::ZONA_WAKTU))
            : 'Menunggu unggah bukti';
        $waktuVerifikasiDp = $dpTerbaru?->tanggal_verifikasi
            ? self::formatWaktuWib(Carbon::parse($dpTerbaru->tanggal_verifikasi, self::ZONA_WAKTU))
            : 'Menunggu verifikasi';

        $tahapAktif = match ($statusEfektif) {
            self::STATUS_MENUNGGU_DP => 2,
            self::STATUS_MENUNGGU_VERIFIKASI => 2,
            self::STATUS_DISETUJUI => 3,
            self::STATUS_MENUNGGU_PENGAMBILAN => 4,
            self::STATUS_SEDANG_DISEWA, self::STATUS_MENUNGGU_PEMERIKSAAN => 5,
            self::STATUS_SELESAI => 6,
            default => 0,
        };

        $statusLangkah = static function (int $nomor) use ($tahapAktif): array {
            if ($tahapAktif === 0) {
                return $nomor === 1
                    ? ['state' => 'done', 'badge' => 'Selesai']
                    : ['state' => 'muted', 'badge' => 'Dihentikan'];
            }

            if ($nomor < $tahapAktif) {
                return ['state' => 'done', 'badge' => 'Selesai'];
            }

            if ($nomor === $tahapAktif) {
                return ['state' => 'active', 'badge' => 'Aktif Saat Ini'];
            }

            if ($nomor === $tahapAktif + 1) {
                return ['state' => 'next', 'badge' => 'Berikutnya'];
            }

            return ['state' => 'upcoming', 'badge' => 'Terjadwal'];
        };

        return [
            array_merge($statusLangkah(1), [
                'icon' => 'bi-check-circle',
                'judul' => 'Booking Dibuat',
                'keterangan' => self::formatWaktuWib($tanggalBooking),
            ]),
            array_merge($statusLangkah(2), [
                'icon' => 'bi-upload',
                'judul' => 'Bukti DP Diunggah',
                'keterangan' => $waktuUploadDp,
            ]),
            array_merge($statusLangkah(3), [
                'icon' => 'bi-patch-check',
                'judul' => 'DP Terverifikasi',
                'keterangan' => $waktuVerifikasiDp,
            ]),
            array_merge($statusLangkah(4), [
                'icon' => 'bi-box-seam',
                'judul' => 'Ambil H-1 & Lunas',
                'keterangan' => 'Maks. '.self::formatTanggalIndonesia($pengambilan),
            ]),
            array_merge($statusLangkah(5), [
                'icon' => 'bi-arrow-return-left',
                'judul' => 'Kembali Maks. H+2',
                'keterangan' => 'Maks. '.self::formatTanggalIndonesia($pengembalian),
            ]),
        ];
    }

    private function tentukanStatusPembayaranTampil(Collection $daftarPembayaran): string
    {
        $adaLunas = $daftarPembayaran->contains(
            fn (Pembayaran $p) => $p->status_pembayaran === self::BAYAR_LUNAS
        );

        if ($adaLunas) {
            return self::BAYAR_LUNAS;
        }

        $dpTerbaru = $daftarPembayaran->firstWhere('jenis_pembayaran', 'DP');

        return $dpTerbaru?->status_pembayaran ?? self::BAYAR_BELUM_DIBAYAR;
    }

    private function ambilAlasanPenolakanAtauPembatalan(
        int $idPesanan,
        string $statusEfektif,
        Collection $daftarPembayaran
    ): ?string {
        if (in_array($statusEfektif, [self::STATUS_DITOLAK, self::STATUS_DIBATALKAN], true)) {
            $keterangan = CatatanStatusPesanan::where('id_pesanan', $idPesanan)
                ->where('status_baru', $statusEfektif)
                ->orderByDesc('waktu_perubahan')
                ->orderByDesc('id_catatan')
                ->value('keterangan');

            if ($keterangan !== null && trim((string) $keterangan) !== '') {
                return $keterangan;
            }
        }

        if ($statusEfektif === self::STATUS_MENUNGGU_DP) {
            $dpTerbaru = $daftarPembayaran->firstWhere('jenis_pembayaran', 'DP');

            if (
                $dpTerbaru !== null
                && $dpTerbaru->status_pembayaran === self::BAYAR_DITOLAK
                && $dpTerbaru->catatan_verifikasi !== null
                && trim((string) $dpTerbaru->catatan_verifikasi) !== ''
            ) {
                return $dpTerbaru->catatan_verifikasi;
            }
        }

        return null;
    }

    private function penjelasanStatus(string $status): string
    {
        return match ($status) {
            self::STATUS_MENUNGGU_DP => 'Booking Anda berhasil dicatat dan menunggu pembayaran DP.',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Bukti pembayaran DP Anda sudah kami terima dan sedang diperiksa oleh admin.',
            self::STATUS_DISETUJUI => 'Pembayaran DP telah terverifikasi. Tim kami akan menyiapkan dekorasi sesuai pesanan Anda.',
            self::STATUS_DITOLAK => 'Mohon maaf, pengajuan booking Anda ditolak oleh admin.',
            self::STATUS_KEDALUWARSA => 'Batas waktu pembayaran DP 48 jam telah berakhir sehingga pesanan otomatis kedaluwarsa.',
            self::STATUS_MENUNGGU_PENGAMBILAN => 'Dekorasi seserahan Anda sudah siap diambil atau dikirim sesuai metode yang dipilih.',
            self::STATUS_SEDANG_DISEWA => 'Seserahan sudah diterima dan sedang dalam masa penyewaan.',
            self::STATUS_MENUNGGU_PEMERIKSAAN => 'Barang telah dikembalikan dan sedang menunggu pemeriksaan kondisi oleh admin.',
            self::STATUS_SELESAI => 'Penyewaan telah selesai dan barang sudah diperiksa. Terima kasih telah mempercayai TwinsArt.',
            self::STATUS_DIBATALKAN => 'Pesanan ini telah dibatalkan.',
            default => 'Status pesanan sedang diproses.',
        };
    }

    private function langkahSelanjutnyaStatus(string $status): string
    {
        return match ($status) {
            self::STATUS_MENUNGGU_DP => 'Silakan transfer DP sebesar 20% dan unggah bukti pembayaran sebelum batas waktu berakhir.',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Mohon tunggu konfirmasi dari admin. Jika ada kendala, Anda dapat menghubungi admin via WhatsApp.',
            self::STATUS_DISETUJUI => 'Lakukan pelunasan 80% dan pengambilan/pengiriman sesuai jadwal (maksimal H-1 sebelum acara).',
            self::STATUS_DITOLAK => 'Silakan lihat alasan penolakan di bawah atau hubungi admin melalui WhatsApp untuk informasi lebih lanjut.',
            self::STATUS_KEDALUWARSA => 'Silakan ajukan booking baru jika masih membutuhkan penyewaan pada tanggal acara tersebut.',
            self::STATUS_MENUNGGU_PENGAMBILAN => 'Silakan ambil pesanan di lokasi TwinsArt atau koordinasikan pengiriman dengan admin.',
            self::STATUS_SEDANG_DISEWA => 'Harap kembalikan seluruh box seserahan paling lambat H+2 setelah tanggal acara.',
            self::STATUS_MENUNGGU_PEMERIKSAAN => 'Admin sedang memeriksa kelengkapan dan kondisi barang yang dikembalikan.',
            self::STATUS_SELESAI => 'Tidak ada tindakan lanjutan yang diperlukan.',
            self::STATUS_DIBATALKAN => 'Jika ingin menyewa kembali, silakan ajukan booking baru atau hubungi admin.',
            default => 'Silakan hubungi admin untuk informasi lebih lanjut.',
        };
    }
}
