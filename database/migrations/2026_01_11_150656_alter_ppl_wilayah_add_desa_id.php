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
        Schema::table('ppl_wilayah', function (Blueprint $table) {
            // tambahin dulu kolom baru
            $table->unsignedBigInteger('desa_id')->after('user_id');

            $table->foreign('desa_id')
                ->references('id')
                ->on('desas')
                ->cascadeOnDelete();

            // lepas FK lama dulu
            $table->dropForeign(['wilayah_id']);

            // baru drop kolomnya
            $table->dropColumn('wilayah_id');
        });
    }


    public function down(): void
    {
        Schema::table('ppl_wilayah', function (Blueprint $table) {
            $table->unsignedBigInteger('wilayah_id')->nullable();

            $table->dropForeign(['desa_id']);
            $table->dropColumn('desa_id');
        });
    }


};
