
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->text('alamat')->nullable();

            $table->enum('metode_pengambilan', [
                'Ambil Sendiri',
                'Jasa Kirim'
            ])->default('Ambil Sendiri');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropColumn([
                'alamat',
                'metode_pengambilan'
            ]);
        });
    }
};
