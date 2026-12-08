
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_dekorasi', function (Blueprint $table) {
            $table->id('id_permintaan_dekorasi');

            $table->unsignedBigInteger('id_detail_pesanan')->unique();

            $table->foreign('id_detail_pesanan')
                ->references('id_detail_pesanan')
                ->on('detail_pesanan')
                ->cascadeOnDelete();

            $table->string('warna_bunga', 50);
            $table->string('warna_kain', 50)->nullable();
            $table->string('catatan_dekorasi', 500)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_dekorasi');
    }
};
