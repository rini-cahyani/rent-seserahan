
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengembalian', function (Blueprint $table) {
            $table->id('id_pengembalian');

            $table->unsignedBigInteger('id_pesanan')->unique();

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->cascadeOnDelete();

            $table->date('tanggal_pengembalian_rencana');
            $table->date('tanggal_pengembalian_aktual')->nullable();

            $table->enum('status_pengembalian', [
                'Belum Dikembalikan',
                'Menunggu Pemeriksaan',
                'Sudah Diperiksa'
            ])->default('Belum Dikembalikan');

            $table->enum('kondisi_barang', [
                'Baik',
                'Rusak Ringan',
                'Rusak Berat',
                'Tidak Lengkap'
            ])->nullable();

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengembalian');
    }
};
