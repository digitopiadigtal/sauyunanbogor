<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Petani;
use Illuminate\Support\Facades\DB;

class MigratePetaniToPivot extends Command
{
    protected $signature = 'migrate:petani-pivot';
    protected $description = 'Pindahkan relasi petani ke pivot';

    public function handle()
    {
        $petanis = Petani::whereNotNull('kelompok_tani_id')->get();

        foreach ($petanis as $p) {
            DB::table('kelompok_tani_petani')->insertOrIgnore([
                'kelompok_tani_id' => $p->kelompok_tani_id,
                'petani_id'        => $p->id,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }

        $this->info('Migrasi selesai');
    }
}

