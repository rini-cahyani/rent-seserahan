<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    protected $fillable = [
        'nama_produk',
        'jenis',
        'deskripsi',
        'harga_sewa',
        'stok_fisik',
        'foto_produk',
        'status_produk',
    ];

    protected function casts(): array
    {
        return [
            'harga_sewa' => 'decimal:0',
            'stok_fisik' => 'integer',
        ];
    }

    public function detailPesanan(): HasMany
    {
        return $this->hasMany(DetailPesanan::class, 'id_produk', 'id_produk');
    }
}