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
    if (!Schema::hasTable('kecamatans')) {
        Schema::create('kecamatans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('bpp_id');
            $table->string('nama_kecamatan');
            $table->timestamps();

            $table->foreign('bpp_id')
                ->references('id')
                ->on('bpps')
                ->cascadeOnDelete();
        });
    }
}


    public function down(): void
    {
        Schema::dropIfExists('kecamatans');
    }

};
