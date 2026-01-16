<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('petani', function (Blueprint $table) {
            $table->decimal('volume_1', 12, 2)->nullable()->change();
            $table->decimal('volume_2', 12, 2)->nullable()->change();
            $table->decimal('volume_3', 12, 2)->nullable()->change();
            $table->decimal('total_luas_usaha', 12, 2)->nullable()->change();
            $table->decimal('total_luas_milik', 12, 2)->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('petani', function (Blueprint $table) {
            $table->decimal('volume_1', 5, 2)->nullable()->change();
            $table->decimal('volume_2', 5, 2)->nullable()->change();
            $table->decimal('volume_3', 5, 2)->nullable()->change();
            $table->decimal('total_luas_usaha', 5, 2)->nullable()->change();
            $table->decimal('total_luas_milik', 5, 2)->nullable()->change();
        });
    }
};
