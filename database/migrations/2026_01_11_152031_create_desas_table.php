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
    if (!Schema::hasTable('desas')) {
        Schema::create('desas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('kecamatan_id');
            $table->string('nama_desa');
            $table->timestamps();

            $table->foreign('kecamatan_id')
                ->references('id')
                ->on('kecamatans')
                ->cascadeOnDelete();
        });
    }
}


    public function down(): void
    {
        Schema::dropIfExists('desas');
    }

};
