
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->id('id_produk');
            $table->string('nama_produk', 100)->unique();
            $table->enum('jenis', ['hidden_box', 'crystal_box']);
            $table->text('deskripsi')->nullable();
            $table->decimal('harga_sewa', 12, 0);
            $table->unsignedInteger('stok_fisik');
            $table->string('foto_produk', 255)->nullable();
            $table->enum('status_produk', ['aktif', 'nonaktif'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
