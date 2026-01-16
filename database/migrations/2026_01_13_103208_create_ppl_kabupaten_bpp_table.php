<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppl_kabupaten_bpp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bpp_id')->constrained('bpps')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['user_id', 'bpp_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppl_kabupaten_bpp');
    }
};

