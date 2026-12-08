
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('opsi_warna', function (Blueprint $table) {
            $table->id('id_warna');

            $table->enum('jenis_warna', [
                'bunga',
                'kain'
            ]);

            $table->string('nama_warna', 50);

            $table->enum('status', [
                'aktif',
                'nonaktif'
            ])->default('aktif');

            $table->unique(
                ['jenis_warna', 'nama_warna'],
                'opsi_warna_jenis_nama_unique'
            );

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('opsi_warna');
    }
};
