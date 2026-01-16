<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'bpp_id')) {
                $table->unsignedBigInteger('bpp_id')->nullable()->after('role');
            }

            if (!Schema::hasColumn('users', 'is_korluh')) {
                $table->boolean('is_korluh')->default(false)->after('bpp_id');
            }
        });
    }


    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'bpp_id')) {
                $table->dropColumn('bpp_id');
            }

            if (Schema::hasColumn('users', 'is_korluh')) {
                $table->dropColumn('is_korluh');
            }
        });
    }

};
