<?php

namespace App\Services;

use App\Models\CatatanStatusPesanan;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PengembalianService
{
    /**
     * Mencatat hasil pemeriksaan barang yang dikembalikan pelanggan.
     */
    public function periksaPengembalian(
        int $idPengembalian,
        array $data,
        ?int $idPengguna = null
    ): Pengembalian {
        return DB::transaction(function () use (
            $idPengembalian,
            $data,
            $idPengguna
        ) {
            $pengembalian = Pengembalian::query()
                ->with('pesanan')
                ->lockForUpdate()
                ->findOrFail($idPengembalian);

            if ($pengembalian->status_pengembalian === 'Sudah Diperiksa') {
                throw ValidationException::withMessages([
                    'pengembalian' => 'Pengembalian ini sudah diperiksa sebelumnya.',
                ]);
            }

            $pesanan = $pengembalian->pesanan;

            if (! $pesanan) {
                throw ValidationException::withMessages([
                    'pengembalian' => 'Data pesanan tidak ditemukan.',
                ]);
            }

            $statusSebelumnya = $pesanan->status_pesanan;

            // Simpan hasil pemeriksaan pengembalian.
            $pengembalian->tanggal_pengembalian_aktual =
                $data['tanggal_pengembalian_aktual'];

            $pengembalian->status_pengembalian = 'Sudah Diperiksa';

            $pengembalian->kondisi_barang =
                $data['kondisi_barang'];

            $pengembalian->catatan_admin =
                isset($data['catatan_admin'])
                ? trim($data['catatan_admin'])
                : null;

            $pengembalian->save();

            // Pesanan dinyatakan selesai setelah pemeriksaan.
            $pesanan->status_pesanan = BookingService::STATUS_SELESAI;
            $pesanan->save();

            // Catat perubahan status ke riwayat pesanan.
            if ($statusSebelumnya !== BookingService::STATUS_SELESAI) {
                CatatanStatusPesanan::create([
                    'id_pesanan' => $pesanan->id_pesanan,
                    'status_sebelumnya' => $statusSebelumnya,
                    'status_baru' => BookingService::STATUS_SELESAI,
                    'waktu_perubahan' => Carbon::now(
                        BookingService::ZONA_WAKTU
                    ),
                    'id_pengguna' => $idPengguna,
                    'pelaku' => 'admin',
                    'keterangan' => 'Pengembalian telah diperiksa oleh admin. '
                        .'Kondisi barang: '.$data['kondisi_barang'].'.',
                ]);
            }

            return $pengembalian->fresh(['pesanan']);
        });
    }
}
