<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OpsiWarna extends Model
{
    protected $table = 'opsi_warna';
    protected $primaryKey = 'id_warna';

    protected $fillable = [
        'jenis_warna',
        'nama_warna',
        'status',
    ];
}