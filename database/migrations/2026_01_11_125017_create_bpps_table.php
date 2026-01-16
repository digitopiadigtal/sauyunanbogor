<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bpps', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bpp');
            $table->text('alamat')->nullable();

            // Koordinator Penyuluh (Korluh)
            $table->unsignedBigInteger('korluh_id')->nullable();

            $table->timestamps();

            // Relasi ke users
            $table->foreign('korluh_id')
                ->references('id')
                ->on('users')
                ->nullOnDelete();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bpps');
    }
};
