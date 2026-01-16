<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petani', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelompok_tani_id')
                ->constrained('kelompok_tani')
                ->cascadeOnDelete();

            $table->string('nama');
            $table->string('nik')->unique();

            $table->string('tempat_tgl_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('jenis_kelamin')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('status_keanggotaan')->nullable();

            $table->string('komoditas_1')->nullable();
            $table->decimal('volume_1', 10, 2)->nullable();

            $table->string('komoditas_2')->nullable();
            $table->decimal('volume_2', 10, 2)->nullable();

            $table->string('komoditas_3')->nullable();
            $table->decimal('volume_3', 10, 2)->nullable();

            $table->text('komoditas_lainnya')->nullable();

            $table->decimal('total_luas_usaha', 10, 2)->nullable();
            $table->decimal('total_luas_milik', 10, 2)->nullable();

            $table->string('kategori_petani')->nullable();
            $table->string('titik_koordinat')->nullable();

            $table->timestamps();

            $table->index('kelompok_tani_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petani');
    }
};
