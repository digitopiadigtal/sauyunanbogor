<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Kecamatan;
use App\Models\Desa;

class ImportBogorWilayah extends Command
{
    protected $signature = 'wilayah:import-bogor';
    protected $description = 'Import Kecamatan & Desa Kabupaten Bogor dari laravolt/indonesia';

    public function handle()
    {
        $this->info('Mencari Kabupaten Bogor...');

        $bogor = DB::table('indonesia_cities')
            ->where('name', 'KABUPATEN BOGOR')
            ->first();

        if (!$bogor) {
            $this->error('Kabupaten Bogor tidak ditemukan!');
            return;
        }

        $this->info('Mengambil semua kecamatan Bogor...');

        $districts = DB::table('indonesia_districts')
            ->where('city_code', $bogor->code)
            ->get();

        if ($districts->isEmpty()) {
            $this->error('Tidak ada kecamatan untuk Bogor.');
            return;
        }

        $bar = $this->output->createProgressBar(count($districts));
        $bar->start();

        foreach ($districts as $d) {
            $kecamatan = Kecamatan::firstOrCreate(
                ['nama_kecamatan' => $d->name],
                ['bpp_id' => 1] // default dulu ke BPP ID 1
            );

            $villages = DB::table('indonesia_villages')
                ->where('district_code', $d->code)
                ->get();

            foreach ($villages as $v) {
                Desa::firstOrCreate([
                    'kecamatan_id' => $kecamatan->id,
                    'nama_desa'    => $v->name,
                ]);
            }

            $bar->advance();
        }

        $bar->finish();

        $this->newLine(2);
        $this->info('Import wilayah Kabupaten Bogor selesai!');
    }
}
