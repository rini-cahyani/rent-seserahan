<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

// nama tabel, primary key, dan kolom perlu disesuaikan dengan migration database final.
// Relasi ke Pembayaran, Pengembalian, dan CatatanStatusPesanan dapat ditambahkan setelah Model terkait dibuat.
class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_booking',
        'nama_pelanggan',
        'nomor_whatsapp',
        'tanggal_acara',
        'periode_stok',
        'tanggal_booking',
        'batas_pembayaran',
        'total_biaya',
        'nominal_dp',
        'sisa_pembayaran',
        'persen_dp',
        'catatan_pelanggan',
        'catatan_admin',
        'status_pesanan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_acara' => 'date',
            'periode_stok' => 'date',
            'tanggal_booking' => 'datetime',
            'batas_pembayaran' => 'datetime',
            'total_biaya' => 'integer',
            'nominal_dp' => 'integer',
            'sisa_pembayaran' => 'integer',
            'persen_dp' => 'integer',
        ];
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
