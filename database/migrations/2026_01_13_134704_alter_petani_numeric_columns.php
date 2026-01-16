<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('petani', function (Blueprint $table) {
        $table->decimal('volume_1', 10, 2)->nullable()->change();
        $table->decimal('volume_2', 10, 2)->nullable()->change();
        $table->decimal('volume_3', 10, 2)->nullable()->change();
        $table->decimal('total_luas_usaha', 10, 2)->nullable()->change();
        $table->decimal('total_luas_milik', 10, 2)->nullable()->change();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
