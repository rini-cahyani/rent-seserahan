<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

// Pastikan nama tabel, primary key, dan kolom sesuai dengan migration database final.
// Relasi produk() dapat ditambahkan setelah Model Produk dibuat.
class DetailPesanan extends Model
{
    protected $table = 'detail_pesanan';

    protected $primaryKey = 'id_detail_pesanan';

    protected $fillable = [
        'id_pesanan',
        'id_produk',
        'jumlah',
        'harga_sewa',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'id_pesanan' => 'integer',
            'id_produk' => 'integer',
            'jumlah' => 'integer',
            'harga_sewa' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }

    public function permintaanDekorasi(): HasOne
    {
        return $this->hasOne(PermintaanDekorasi::class, 'id_detail_pesanan', 'id_detail_pesanan');
    }
}
