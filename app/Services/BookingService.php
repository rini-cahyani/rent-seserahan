<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\PermintaanDekorasi;
use App\Models\Pesanan;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Throwable;

// Model Pesanan, DetailPesanan, dan PermintaanDekorasi memakai Eloquent ORM;
// tabel milik modul lain (produk, pengaturan, pembayaran, pengembalian, catatan_status_pesanan) sementara memakai DB::table().
class BookingService
{
    private const ZONA_WAKTU = 'Asia/Jakarta';

    private const KODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    // (perlu diskusi) Pastikan nilai enum status pesanan sama dengan skema database & modul admin.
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

    // (perlu diskusi) Pastikan nilai jenis produk & status pembayaran seragam antar modul.
    public const JENIS_HIDDEN_BOX = 'hidden_box';
    public const JENIS_CRYSTAL_BOX = 'crystal_box';

    public const BAYAR_BELUM_DIBAYAR = 'Belum Dibayar';
    public const BAYAR_MENUNGGU_VERIFIKASI = 'Menunggu Verifikasi';
    public const BAYAR_DP_TERVERIFIKASI = 'DP Terverifikasi';
    public const BAYAR_DITOLAK = 'Ditolak';
    public const BAYAR_LUNAS = 'Lunas';

    // Nilai fallback sementara sebelum tabel `pengaturan` tersedia.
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

    // =========================================================================
    // HELPER PENGATURAN & FORMAT
    // =========================================================================

    // (perlu diskusi) Pastikan nama tabel `pengaturan` serta kolom `kunci` & `nilai` sesuai.
    public static function ambilPengaturan(string $kunci, mixed $default = null): mixed
    {
        $fallback = $default ?? (self::PENGATURAN_DEFAULT[$kunci] ?? null);

        try {
            $nilai = DB::table('pengaturan')->where('kunci', $kunci)->value('nilai');

            return ($nilai === null || $nilai === '') ? $fallback : $nilai;
        } catch (Throwable) {
            return $fallback;
        }
    }

    public static function ambilPengaturanInt(string $kunci, int $default): int
    {
        return (int) self::ambilPengaturan($kunci, $default);
    }

    /**
     * @param  array<int, string>  $daftarKunci
     * @return array<string, string|null>
     */
    public static function ambilBanyakPengaturan(array $daftarKunci): array
    {
        $hasil = [];
        foreach ($daftarKunci as $kunci) {
            $hasil[$kunci] = self::PENGATURAN_DEFAULT[$kunci] ?? null;
        }

        try {
            $rows = DB::table('pengaturan')
                ->whereIn('kunci', $daftarKunci)
                ->pluck('nilai', 'kunci');

            foreach ($rows as $kunci => $nilai) {
                if ($nilai !== null && $nilai !== '') {
                    $hasil[$kunci] = $nilai;
                }
            }
        } catch (Throwable) {
            // Fallback ke nilai default bila tabel belum tersedia.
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
            $bersih = '62' . substr($bersih, 3);
        } elseif (str_starts_with($bersih, '08')) {
            $bersih = '62' . substr($bersih, 1);
        } elseif (! str_starts_with($bersih, '62')) {
            return null;
        }

        if (! preg_match('/^62[0-9]{8,13}$/', $bersih)) {
            return null;
        }

        return $bersih;
    }

    public static function formatRupiah(int|float|string $nominal): string
    {
        return 'Rp ' . number_format((int) round((float) $nominal), 0, ',', '.');
    }

    public static function formatTanggalIndonesia(CarbonInterface $tanggal, bool $denganHari = false): string
    {
        $teks = $tanggal->day . ' ' . self::NAMA_BULAN[$tanggal->month] . ' ' . $tanggal->year;

        return $denganHari
            ? self::NAMA_HARI[$tanggal->dayOfWeek] . ', ' . $teks
            : $teks;
    }

    public static function formatTanggalJamWib(CarbonInterface $waktu): string
    {
        $wib = $waktu->copy()->setTimezone(self::ZONA_WAKTU);

        return self::formatTanggalIndonesia($wib) . ', ' . $wib->format('H.i') . ' WIB';
    }

    public static function buatLinkWhatsApp(string $nomor, string $pesan = ''): string
    {
        $normalized = self::normalisasiWhatsApp($nomor) ?? preg_replace('/\D+/', '', $nomor);
        $url = 'https://wa.me/' . $normalized;

        return $pesan !== '' ? $url . '?text=' . rawurlencode($pesan) : $url;
    }

    // =========================================================================
    // LOGIKA STOK SEMENTARA (BELUM DISAMBUNGKAN KE SERVICE LAIN)
    // =========================================================================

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

    // (perlu diskusi) Pastikan status yang menahan stok & nama kolom `periode_stok`, `batas_pembayaran` disesuaikan.
    public function hitungTeralokasi(int $idProduk, CarbonInterface $periodeStok, ?CarbonInterface $sekarang = null): int
    {
        $sekarang ??= Carbon::now(self::ZONA_WAKTU);

        $statusPenahanTetap = [
            self::STATUS_MENUNGGU_VERIFIKASI,
            self::STATUS_DISETUJUI,
            self::STATUS_MENUNGGU_PENGAMBILAN,
            self::STATUS_SEDANG_DISEWA,
            self::STATUS_MENUNGGU_PEMERIKSAAN,
        ];

        return (int) DetailPesanan::query()
            ->join('pesanan', 'detail_pesanan.id_pesanan', '=', 'pesanan.id_pesanan')
            ->where('detail_pesanan.id_produk', $idProduk)
            ->whereDate('pesanan.periode_stok', $periodeStok->toDateString())
            ->where(function ($query) use ($statusPenahanTetap, $sekarang) {
                $query->whereIn('pesanan.status_pesanan', $statusPenahanTetap)
                    ->orWhere(function ($sub) use ($sekarang) {
                        $sub->where('pesanan.status_pesanan', self::STATUS_MENUNGGU_DP)
                            ->where('pesanan.batas_pembayaran', '>', $sekarang->format('Y-m-d H:i:s'));
                    });
            })
            ->sum('detail_pesanan.jumlah');
    }

    /**
     *  Mengembalikan info periode & sisa stok produk aktif untuk endpoint cek stok form booking.
     *
     * @return array<string, mixed>
     */
    public function cekKetersediaanUntukTanggal(CarbonInterface $tanggalAcara): array
    {
        $sekarang = Carbon::now(self::ZONA_WAKTU);
        $acara = Carbon::instance($tanggalAcara)->startOfDay();
        $periodeStok = $this->tentukanPeriodeStok($acara);
        $isAkhirPekan = $acara->isWeekend();

        $tanggalMulai = $periodeStok->copy();
        $tanggalSelesai = $isAkhirPekan ? $periodeStok->copy()->addDay() : $periodeStok->copy();
        $hariBatasKembali = max(1, self::ambilPengaturanInt('hari_batas_kembali', 2));
        $pengambilan = $acara->copy()->subDay();
        $pengembalian = $acara->copy()->addDays($hariBatasKembali);

        $labelPeriode = $isAkhirPekan
            ? $tanggalMulai->day . '–' . self::formatTanggalIndonesia($tanggalSelesai)
            : self::formatTanggalIndonesia($tanggalMulai);

        $daftarProduk = DB::table('produk')
            ->where('status_produk', 'aktif')
            ->orderBy('id_produk')
            ->get();

        $produkKetersediaan = $daftarProduk->map(function (object $produk) use ($periodeStok, $sekarang) {
            $teralokasi = $this->hitungTeralokasi((int) $produk->id_produk, $periodeStok, $sekarang);
            $stokFisik = (int) $produk->stok_fisik;
            $tersedia = max(0, $stokFisik - $teralokasi);
            $hargaSewa = (int) $produk->harga_sewa;

            return [
                'id_produk' => (int) $produk->id_produk,
                'nama_produk' => $produk->nama_produk,
                'jenis' => $produk->jenis,
                'memiliki_warna_kain' => $produk->jenis === self::JENIS_HIDDEN_BOX,
                'harga_sewa' => $hargaSewa,
                'harga_sewa_format' => self::formatRupiah($hargaSewa),
                'stok_fisik' => $stokFisik,
                'teralokasi' => $teralokasi,
                'tersedia' => $tersedia,
                'status_teks' => $tersedia > 0
                    ? "{$tersedia} / {$stokFisik} unit tersedia"
                    : 'Tidak tersedia',
                'tersedia_untuk_booking' => $tersedia > 0,
            ];
        })->values()->all();

        return [
            'periode' => [
                'periode_stok' => $periodeStok->toDateString(),
                'tanggal_mulai' => $tanggalMulai->toDateString(),
                'tanggal_selesai' => $tanggalSelesai->toDateString(),
                'is_akhir_pekan' => $isAkhirPekan,
                'label_periode' => $labelPeriode,
                'tanggal_acara' => $acara->toDateString(),
                'tanggal_acara_format' => self::formatTanggalIndonesia($acara, true),
                'tanggal_pengambilan' => $pengambilan->toDateString(),
                'tanggal_pengambilan_format' => self::formatTanggalIndonesia($pengambilan),
                'tanggal_pengembalian' => $pengembalian->toDateString(),
                'tanggal_pengembalian_format' => self::formatTanggalIndonesia($pengembalian),
            ],
            'produk' => $produkKetersediaan,
        ];
    }

    // =========================================================================
    // PENYIMPANAN PESANAN & STATUS PENGAJUAN (Eloquent ORM)
    // =========================================================================

    /**
     * Transaksi penyimpanan pesanan + lock baris produk untuk mencegah double-booking.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function buatBooking(array $data): Pesanan
    {
        return DB::transaction(function () use ($data) {
            $sekarang = Carbon::now(self::ZONA_WAKTU);
            $tanggalAcara = Carbon::parse($data['tanggal_acara'], self::ZONA_WAKTU)->startOfDay();
            $periodeStok = $this->tentukanPeriodeStok($tanggalAcara);
            $items = $data['items'];

            $productIds = collect($items)
                ->pluck('id_produk')
                ->map(static fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            //  Nanti bisa diganti memakai Model Produk setelah dibuat.
            $produkTerkunci = DB::table('produk')
                ->whereIn('id_produk', $productIds)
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

            $totalDimintaPerProduk = [];
            foreach ($items as $item) {
                $idProduk = (int) $item['id_produk'];
                $totalDimintaPerProduk[$idProduk] = ($totalDimintaPerProduk[$idProduk] ?? 0) + (int) $item['jumlah'];
            }

            foreach ($totalDimintaPerProduk as $idProduk => $jumlahDiminta) {
                $produk = $produkTerkunci->get($idProduk);
                $teralokasi = $this->hitungTeralokasi($idProduk, $periodeStok, $sekarang);
                $tersedia = max(0, (int) $produk->stok_fisik - $teralokasi);

                if ($jumlahDiminta > $tersedia) {
                    $pesanStok = $tersedia > 0
                        ? "Stok {$produk->nama_produk} pada periode tersebut hanya tersisa {$tersedia} unit (Anda memesan total {$jumlahDiminta} unit)."
                        : "Stok {$produk->nama_produk} pada periode tersebut sudah tidak tersedia.";

                    throw ValidationException::withMessages([
                        'items' => $pesanStok,
                    ]);
                }
            }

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

            $pesanan = Pesanan::create([
                'kode_booking' => $kodeBooking,
                'nama_pelanggan' => trim((string) $data['nama_pelanggan']),
                'nomor_whatsapp' => $data['nomor_whatsapp'],
                'tanggal_acara' => $tanggalAcara->toDateString(),
                'periode_stok' => $periodeStok->toDateString(),
                'tanggal_booking' => $sekarang,
                'batas_pembayaran' => $sekarang->copy()->addHours($batasJam),
                'total_biaya' => $totalBiaya,
                'nominal_dp' => $nominalDp,
                'sisa_pembayaran' => $sisaPembayaran,
                'persen_dp' => $persenDp,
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

            // (perlu diskusi) Nanti bisa diganti memakai Model CatatanStatusPesanan jika sudah dibuat.
            $waktuSimpan = $sekarang->format('Y-m-d H:i:s');
            DB::table('catatan_status_pesanan')->insert([
                'id_pesanan' => $pesanan->id_pesanan,
                'status_sebelumnya' => null,
                'status_baru' => self::STATUS_MENUNGGU_DP,
                'waktu_perubahan' => $waktuSimpan,
                'id_pengguna' => null,
                'pelaku' => 'sistem',
                'keterangan' => 'Pengajuan booking berhasil dibuat oleh pelanggan.',
                'created_at' => $waktuSimpan,
                'updated_at' => $waktuSimpan,
            ]);

            return $pesanan->load('detailPesanan.permintaanDekorasi');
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
            $kode = 'TWA-' . $acak;
        } while (Pesanan::query()->where('kode_booking', $kode)->exists());

        return $kode;
    }

    public function cariBookingTerverifikasi(string $kodeBooking, string $nomorWhatsAppNormalized): ?Pesanan
    {
        return Pesanan::query()
            ->with('detailPesanan.permintaanDekorasi')
            ->where('kode_booking', strtoupper(trim($kodeBooking)))
            ->where('nomor_whatsapp', $nomorWhatsAppNormalized)
            ->first();
    }

    public function cariBookingById(int $idPesanan): ?Pesanan
    {
        return Pesanan::query()
            ->with('detailPesanan.permintaanDekorasi')
            ->find($idPesanan);
    }

    /**
     * Menyusun data status pengajuan yang aman untuk ditampilkan ke pelanggan
     * (tanpa mengekspos `catatan_admin` maupun berkas `bukti_pembayaran`).
     *
     * @return array<string, mixed>
     */
    public function susunDataStatusUntukPelanggan(Pesanan $pesanan): array
    {
        $pesanan->loadMissing('detailPesanan.permintaanDekorasi');

        $sekarang = Carbon::now(self::ZONA_WAKTU);
        $tanggalBooking = Carbon::parse($pesanan->tanggal_booking, self::ZONA_WAKTU);
        $batasPembayaran = Carbon::parse($pesanan->batas_pembayaran, self::ZONA_WAKTU);
        $tanggalAcara = Carbon::parse($pesanan->tanggal_acara, self::ZONA_WAKTU);

        $statusEfektif = $pesanan->status_pesanan;
        if ($statusEfektif === self::STATUS_MENUNGGU_DP && $batasPembayaran->lessThanOrEqualTo($sekarang)) {
            $statusEfektif = self::STATUS_KEDALUWARSA;
        }

        // kolom & isi tabel `pembayaran` serta `pengembalian` perlu diselaraskan dengan modul Admin/Pembayaran.
        $daftarPembayaran = DB::table('pembayaran')
            ->where('id_pesanan', $pesanan->id_pesanan)
            ->orderByDesc('id_pembayaran')
            ->get();

        $statusPembayaran = $this->tentukanStatusPembayaranTampil($daftarPembayaran);
        $bisaUnggahBuktiDp = $statusEfektif === self::STATUS_MENUNGGU_DP
            && $statusPembayaran !== self::BAYAR_MENUNGGU_VERIFIKASI;

        $alasan = $this->ambilAlasanPenolakanAtauPembatalan(
            (int) $pesanan->id_pesanan,
            $statusEfektif,
            $daftarPembayaran
        );

        $hariBatasKembali = max(1, self::ambilPengaturanInt('hari_batas_kembali', 2));
        $pengembalianRencana = DB::table('pengembalian')
            ->where('id_pesanan', $pesanan->id_pesanan)
            ->value('tanggal_pengembalian_rencana');

        $tanggalPengambilan = $tanggalAcara->copy()->subDay();
        $tanggalPengembalian = $pengembalianRencana
            ? Carbon::parse($pengembalianRencana, self::ZONA_WAKTU)
            : $tanggalAcara->copy()->addDays($hariBatasKembali);

        // Nanti bisa diganti `$detail->produk->nama_produk` setelah Model Produk sudah dibuat.
        $namaProdukMap = DB::table('produk')
            ->whereIn('id_produk', $pesanan->detailPesanan->pluck('id_produk')->unique()->all())
            ->pluck('nama_produk', 'id_produk');

        $totalUnit = 0;
        $rincianItem = $pesanan->detailPesanan->map(function (DetailPesanan $detail) use (&$totalUnit, $namaProdukMap) {
            $totalUnit += $detail->jumlah;
            $dekorasi = $detail->permintaanDekorasi;

            return [
                'nama_produk' => $namaProdukMap->get($detail->id_produk, 'Produk'),
                'jumlah' => $detail->jumlah,
                'harga_sewa' => $detail->harga_sewa,
                'harga_sewa_format' => self::formatRupiah($detail->harga_sewa),
                'subtotal' => $detail->subtotal,
                'subtotal_format' => self::formatRupiah($detail->subtotal),
                'warna_bunga' => $dekorasi?->warna_bunga,
                'warna_kain' => $dekorasi?->warna_kain,
                'catatan_dekorasi' => $dekorasi?->catatan_dekorasi,
            ];
        })->values()->all();

        $pengaturan = self::ambilBanyakPengaturan([
            'info_rekening',
            'nomor_wa_admin',
            'alamat_pengambilan',
            'jam_operasional',
        ]);

        $nomorWaAdmin = (string) ($pengaturan['nomor_wa_admin'] ?? '');
        $linkWaAdmin = $nomorWaAdmin !== ''
            ? self::buatLinkWhatsApp(
                $nomorWaAdmin,
                "Halo Admin TwinsArt, saya ingin menanyakan pesanan dengan Kode Booking: {$pesanan->kode_booking}."
            )
            : null;

        $pesanSimpan = "Simpan Data Booking TwinsArt\n"
            . "Kode Booking: {$pesanan->kode_booking}\n"
            . 'Tanggal Acara: ' . self::formatTanggalIndonesia($tanggalAcara, true) . "\n"
            . 'Total Biaya: ' . self::formatRupiah($pesanan->total_biaya) . "\n"
            . "DP ({$pesanan->persen_dp}%): " . self::formatRupiah($pesanan->nominal_dp) . "\n"
            . 'Batas DP: ' . self::formatTanggalJamWib($batasPembayaran);

        // nama route `pembayaran.create` perlu disesuaikan dengan modul Unggah Bukti Pembayaran.
        $urlUnggahBukti = Route::has('pembayaran.create')
            ? route('pembayaran.create')
            : url('/pembayaran');

        return [
            'kode_booking' => $pesanan->kode_booking,
            'nama_pelanggan' => $pesanan->nama_pelanggan,
            'nomor_whatsapp' => $pesanan->nomor_whatsapp,
            'catatan_pelanggan' => $pesanan->catatan_pelanggan,
            'status_pesanan' => $statusEfektif,
            'penjelasan_status' => $this->penjelasanStatus($statusEfektif),
            'langkah_selanjutnya' => $this->langkahSelanjutnyaStatus($statusEfektif),
            'status_pembayaran' => $statusPembayaran,
            'alasan_penolakan_atau_pembatalan' => $alasan,
            'tanggal_acara' => $tanggalAcara->toDateString(),
            'tanggal_acara_format' => self::formatTanggalIndonesia($tanggalAcara, true),
            'tanggal_pengambilan_format' => self::formatTanggalIndonesia($tanggalPengambilan, true),
            'tanggal_pengembalian_format' => self::formatTanggalIndonesia($tanggalPengembalian, true),
            'tanggal_booking_format' => self::formatTanggalJamWib($tanggalBooking),
            'batas_pembayaran_iso' => $batasPembayaran->toIso8601String(),
            'batas_pembayaran_format' => self::formatTanggalJamWib($batasPembayaran),
            'bisa_unggah_bukti_dp' => $bisaUnggahBuktiDp,
            'total_unit' => $totalUnit,
            'total_biaya' => $pesanan->total_biaya,
            'total_biaya_format' => self::formatRupiah($pesanan->total_biaya),
            'persen_dp' => $pesanan->persen_dp,
            'nominal_dp' => $pesanan->nominal_dp,
            'nominal_dp_format' => self::formatRupiah($pesanan->nominal_dp),
            'sisa_pembayaran' => $pesanan->sisa_pembayaran,
            'sisa_pembayaran_format' => self::formatRupiah($pesanan->sisa_pembayaran),
            'items' => $rincianItem,
            'info_rekening' => $pengaturan['info_rekening'],
            'alamat_pengambilan' => $pengaturan['alamat_pengambilan'],
            'jam_operasional' => $pengaturan['jam_operasional'],
            'link_wa_admin' => $linkWaAdmin,
            'link_simpan_wa' => self::buatLinkWhatsApp($pesanan->nomor_whatsapp, $pesanSimpan),
            'url_unggah_bukti' => $urlUnggahBukti,
        ];
    }

    private function tentukanStatusPembayaranTampil(Collection $daftarPembayaran): string
    {
        $adaLunas = $daftarPembayaran->contains(
            static fn (object $p) => $p->status_pembayaran === self::BAYAR_LUNAS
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
        // Pastikan admin menyimpan alasan penolakan/pembatalan pada `catatan_status_pesanan.keterangan` atau `pembayaran.catatan_verifikasi`.
        if (in_array($statusEfektif, [self::STATUS_DITOLAK, self::STATUS_DIBATALKAN], true)) {
            $keterangan = DB::table('catatan_status_pesanan')
                ->where('id_pesanan', $idPesanan)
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
            self::STATUS_MENUNGGU_DP => 'Booking Anda berhasil dicatat dan stok sedang ditahan sementara.',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Bukti pembayaran DP Anda sudah kami terima dan sedang diperiksa oleh admin.',
            self::STATUS_DISETUJUI => 'Pembayaran DP telah terverifikasi. Tim kami akan menyiapkan dekorasi sesuai pesanan Anda.',
            self::STATUS_DITOLAK => 'Mohon maaf, pengajuan booking Anda ditolak oleh admin.',
            self::STATUS_KEDALUWARSA => 'Batas waktu pembayaran DP 48 jam telah berakhir sehingga stok otomatis dilepas.',
            self::STATUS_MENUNGGU_PENGAMBILAN => 'Dekorasi seserahan Anda sudah siap diambil di lokasi TwinsArt.',
            self::STATUS_SEDANG_DISEWA => 'Seserahan sudah diambil dan sedang dalam masa penyewaan.',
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
            self::STATUS_DISETUJUI => 'Ambil seserahan pada jadwal pengambilan (maksimal H-1) sambil melakukan pelunasan 80%.',
            self::STATUS_DITOLAK => 'Silakan lihat alasan penolakan di bawah atau hubungi admin melalui WhatsApp untuk informasi lebih lanjut.',
            self::STATUS_KEDALUWARSA => 'Silakan ajukan booking baru jika masih membutuhkan penyewaan pada tanggal acara tersebut.',
            self::STATUS_MENUNGGU_PENGAMBILAN => 'Silakan datang ke lokasi TwinsArt sesuai jam operasional untuk pelunasan 80% dan serah terima barang.',
            self::STATUS_SEDANG_DISEWA => 'Harap kembalikan seluruh box seserahan paling lambat H+2 setelah tanggal acara.',
            self::STATUS_MENUNGGU_PEMERIKSAAN => 'Admin sedang memeriksa kelengkapan dan kondisi barang yang dikembalikan.',
            self::STATUS_SELESAI => 'Tidak ada tindakan lanjutan yang diperlukan.',
            self::STATUS_DIBATALKAN => 'Jika ingin menyewa kembali, silakan ajukan booking baru atau hubungi admin.',
            default => 'Silakan hubungi admin untuk informasi lebih lanjut.',
        };
    }
}
