<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kelompok_tani_petani', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kelompok_tani_id')
                ->constrained('kelompok_tani')
                ->cascadeOnDelete();

            $table->foreignId('petani_id')
                ->constrained('petani')
                ->cascadeOnDelete();

            // === DATA KEANGGOTAAN (SIMLUHTAN) ===
            $table->string('status_keanggotaan')->nullable();

            $table->string('komoditas_1')->nullable();
            $table->decimal('volume_1', 12, 3)->nullable();

            $table->string('komoditas_2')->nullable();
            $table->decimal('volume_2', 12, 3)->nullable();

            $table->string('komoditas_3')->nullable();
            $table->decimal('volume_3', 12, 3)->nullable();

            $table->string('komoditas_lainnya')->nullable();

            $table->decimal('total_luas_usaha', 12, 4)->nullable();
            $table->decimal('total_luas_milik', 12, 4)->nullable();

            $table->timestamps();

            // cegah dobel relasi
            $table->unique(['kelompok_tani_id', 'petani_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelompok_tani_petani');
    }
};
