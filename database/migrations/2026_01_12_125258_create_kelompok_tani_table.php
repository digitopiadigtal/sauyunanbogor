<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kelompok_tani', function (Blueprint $table) {
            $table->id();

            $table->foreignId('desa_id')
                ->constrained('desas')
                ->cascadeOnDelete();

            $table->string('nama_poktan');
            $table->string('id_poktan')->nullable();
            $table->unsignedInteger('jumlah_anggota')->default(0);
            $table->string('nama_ketua')->nullable();
            $table->text('alamat_sekretariat')->nullable();

            $table->timestamps();

            $table->index('nama_poktan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kelompok_tani');
    }
};

