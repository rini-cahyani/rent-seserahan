
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');

            $table->unsignedBigInteger('id_pesanan');

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->cascadeOnDelete();

            $table->enum('jenis_pembayaran', [
                'DP',
                'Pelunasan'
            ]);

            $table->decimal('jumlah_pembayaran', 12, 0);
            $table->date('tanggal_pembayaran');

            $table->string('nama_pengirim', 100)->nullable();
            $table->string('bukti_pembayaran', 255)->nullable();

            $table->enum('status_pembayaran', [
                'Menunggu Verifikasi',
                'DP Terverifikasi',
                'Lunas',
                'Ditolak'
            ]);

            $table->dateTime('tanggal_verifikasi')->nullable();

            $table->unsignedBigInteger('id_pengguna_verifikator')->nullable();

            $table->foreign('id_pengguna_verifikator')
                ->references('id_pengguna')
                ->on('pengguna')
                ->nullOnDelete();

            $table->text('catatan_verifikasi')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
