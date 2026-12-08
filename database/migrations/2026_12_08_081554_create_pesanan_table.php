
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->id('id_pesanan');

            $table->string('kode_booking', 12)->unique();
            $table->string('nama_pelanggan', 100);
            $table->string('nomor_whatsapp', 15)->index();

            $table->date('tanggal_acara');
            $table->date('periode_stok')->index();

            $table->dateTime('tanggal_booking');
            $table->dateTime('batas_pembayaran');

            $table->decimal('total_biaya', 12, 0)->default(0);
            $table->decimal('nominal_dp', 12, 0)->default(0);
            $table->decimal('sisa_pembayaran', 12, 0)->default(0);

            $table->unsignedTinyInteger('persen_dp')->default(20);

            $table->text('catatan_pelanggan')->nullable();
            $table->text('catatan_admin')->nullable();

            $table->enum('status_pesanan', [
                'Menunggu Pembayaran DP',
                'Menunggu Verifikasi',
                'Disetujui',
                'Ditolak',
                'Kedaluwarsa',
                'Menunggu Pengambilan',
                'Sedang Disewa',
                'Menunggu Pemeriksaan',
                'Selesai',
                'Dibatalkan'
            ])->default('Menunggu Pembayaran DP')->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
