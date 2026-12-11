<?php

namespace App\Services;

use App\Models\DetailPesanan;
use App\Models\Produk;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class StokService
{
    /**
     * Status pesanan yang masih menggunakan kapasitas stok.
     */
    private const STATUS_MENGGUNAKAN_STOK = [
        BookingService::STATUS_MENUNGGU_DP,
        BookingService::STATUS_MENUNGGU_VERIFIKASI,
        BookingService::STATUS_DISETUJUI,
        BookingService::STATUS_MENUNGGU_PENGAMBILAN,
        BookingService::STATUS_SEDANG_DISEWA,
        BookingService::STATUS_MENUNGGU_PEMERIKSAAN,
    ];

    /**
     * Kapasitas mingguan berdasarkan jenis produk.
     */
    private function kapasitasPerPeriode(Produk $produk): int
    {
        return match ($produk->jenis) {
            BookingService::JENIS_HIDDEN_BOX => 30,
            BookingService::JENIS_CRYSTAL_BOX => 15,
            default => 0,
        };
    }

    /**
     * Menghitung kapasitas, stok terpakai, dan sisa stok produk
     * berdasarkan periode stok.
     */
    public function ringkasan(
        Produk $produk,
        CarbonInterface $periodeStok
    ): array {
        $sekarang = Carbon::now(BookingService::ZONA_WAKTU);

        $stokTerpakai = DetailPesanan::query()
            ->join(
                'pesanan',
                'detail_pesanan.id_pesanan',
                '=',
                'pesanan.id_pesanan'
            )
            ->where('detail_pesanan.id_produk', $produk->id_produk)
            ->whereDate('pesanan.periode_stok', $periodeStok->toDateString())
            ->whereIn(
                'pesanan.status_pesanan',
                self::STATUS_MENGGUNAKAN_STOK
            )
            ->where(function ($query) use ($sekarang) {
                $query->where(
                    'pesanan.status_pesanan',
                    '!=',
                    BookingService::STATUS_MENUNGGU_DP
                )->orWhere(
                    'pesanan.batas_pembayaran',
                    '>',
                    $sekarang
                );
            })
            ->sum('detail_pesanan.jumlah');

        $kapasitas = $this->kapasitasPerPeriode($produk);
        $terpakai = (int) $stokTerpakai;
        $sisa = max(0, $kapasitas - $terpakai);

        return [
            'id_produk' => (int) $produk->id_produk,
            'nama_produk' => $produk->nama_produk,
            'kapasitas' => $kapasitas,
            'terpakai' => $terpakai,
            'sisa' => $sisa,
            'periode_stok' => $periodeStok->toDateString(),
        ];
    }

    /**
     * Memastikan jumlah produk yang diminta tidak melebihi stok tersisa.
     */
    public function validasiKetersediaan(
        array $items,
        CarbonInterface $periodeStok,
        Collection $produkTerkunci
    ): void {
        $jumlahPerProduk = collect($items)
            ->groupBy('id_produk')
            ->map(fn ($baris) => $baris->sum(
                fn ($item) => (int) $item['jumlah']
            ));

        foreach ($jumlahPerProduk as $idProduk => $jumlahDiminta) {
            $produk = $produkTerkunci->get((int) $idProduk);

            if (! $produk) {
                continue;
            }

            $stok = $this->ringkasan($produk, $periodeStok);

            if ((int) $jumlahDiminta > $stok['sisa']) {
                throw ValidationException::withMessages([
                    'items' => "Stok {$produk->nama_produk} tidak mencukupi. "
                        ."Stok tersisa {$stok['sisa']} unit, "
                        ."sedangkan Anda memesan {$jumlahDiminta} unit.",
                ]);
            }
        }
    }
}
