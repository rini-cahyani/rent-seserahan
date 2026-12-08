
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan', function (Blueprint $table) {
            $table->string('kunci', 50)->primary();
            $table->text('nilai');
            $table->timestamps();
        });

        DB::table('pengaturan')->insert([
            [
                'kunci' => 'persen_dp',
                'nilai' => '20',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'batas_pembayaran_jam',
                'nilai' => '48',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'jam_unggah_ulang',
                'nilai' => '24',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'min_hari_booking',
                'nilai' => '3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'maks_hari_booking',
                'nilai' => '365',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'hari_pengingat',
                'nilai' => '7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'hari_batas_kembali',
                'nilai' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'nomor_wa_admin',
                'nilai' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'info_rekening',
                'nilai' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'alamat_pengambilan',
                'nilai' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'kunci' => 'jam_operasional',
                'nilai' => '',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan');
    }
};
