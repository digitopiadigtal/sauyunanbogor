<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('berita_id')->constrained('beritas')->onDelete('cascade');
            $table->string('ip_address'); // Menyimpan IP, lebih mudah jika user tidak login
            $table->timestamps();

            // Pastikan satu IP hanya bisa like satu berita sekali
            $table->unique(['berita_id', 'ip_address']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};