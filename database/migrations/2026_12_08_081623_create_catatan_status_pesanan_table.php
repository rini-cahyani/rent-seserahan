
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catatan_status_pesanan', function (Blueprint $table) {
            $table->id('id_catatan');

            $table->unsignedBigInteger('id_pesanan');

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->cascadeOnDelete();

            $table->string('status_sebelumnya', 30)->nullable();
            $table->string('status_baru', 30);
            $table->dateTime('waktu_perubahan');

            $table->unsignedBigInteger('id_pengguna')->nullable();

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->nullOnDelete();

            $table->enum('pelaku', [
                'admin',
                'pelanggan',
                'sistem'
            ]);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catatan_status_pesanan');
    }
};
