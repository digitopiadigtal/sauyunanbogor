<?php

namespace App\Services;

use App\Models\Petani;
use App\Models\KelompokTani;
use Illuminate\Support\Facades\DB;

class PetaniImportService
{
    public static function import($file, KelompokTani $poktan, $actor, string $mode = 'admin')
    {
        $handle = fopen($file->getRealPath(), 'r');
        if (!$handle) {
            return ['success'=>0,'duplicate'=>0,'skipped'=>0,'error'=>'File tidak bisa dibuka'];
        }

        $success = $duplicate = $skipped = 0;
        $rowIndex = 0;

        DB::beginTransaction();

        try {
            while (($row = fgetcsv($handle, 0, ';')) !== false) {

                if (count($row) === 1 && str_contains($row[0], ',')) {
                    $row = str_getcsv($row[0], ',');
                }

                if ($rowIndex++ === 0) continue;
                if (count($row) < 19) { $skipped++; continue; }

                $nama = trim($row[1] ?? '');
                $nik  = trim($row[2] ?? '');
                if (!$nama || !$nik) { $skipped++; continue; }

                // 1️⃣ master petani (unik nik)
                $petani = Petani::firstOrCreate(
                    ['nik'=>$nik],
                    [
                        'nama'=>$nama,
                        'tempat_tgl_lahir'=>$row[3] ?? null,
                        'alamat'=>$row[4] ?? null,
                        'jenis_kelamin'=>$row[5] ?? null,
                        'no_hp'=>$row[6] ?? null,
                        'kategori_petani'=>$row[17] ?? null,
                        'titik_koordinat'=>$row[18] ?? null,
                    ]
                );

                $pivotData = [
                    'status_keanggotaan'=>$row[7] ?? null,
                    'komoditas_1'=>$row[8] ?? null,
                    'volume_1'=>self::num($row[9]),
                    'komoditas_2'=>$row[10] ?? null,
                    'volume_2'=>self::num($row[11]),
                    'komoditas_3'=>$row[12] ?? null,
                    'volume_3'=>self::num($row[13]),
                    'komoditas_lainnya'=>$row[14] ?? null,
                    'total_luas_usaha'=>self::num($row[15]),
                    'total_luas_milik'=>self::num($row[16]),
                    'updated_at'=>now(),
                ];

                // 2️⃣ cek pivot
                $exists = DB::table('kelompok_tani_petani')
                    ->where('kelompok_tani_id',$poktan->id)
                    ->where('petani_id',$petani->id)
                    ->exists();

                if ($exists) {
                    // UPDATE pivot
                    DB::table('kelompok_tani_petani')
                        ->where('kelompok_tani_id',$poktan->id)
                        ->where('petani_id',$petani->id)
                        ->update($pivotData);

                    $duplicate++;
                } else {
                    // INSERT pivot
                    $poktan->petanis()->attach($petani->id, $pivotData + [
                        'created_at'=>now()
                    ]);
                    $success++;
                }
            }

            fclose($handle);
            DB::commit();

            return compact('success','duplicate','skipped');

        } catch (\Throwable $e) {
            DB::rollBack();
            return ['success'=>0,'duplicate'=>0,'skipped'=>0,'error'=>$e->getMessage()];
        }
    }

    private static function num($v)
    {
        if ($v === null || trim($v)==='') return null;
        $v = preg_replace('/[^0-9\.,\-]/','',$v);
        if (str_contains($v,',') && str_contains($v,'.')) {
            $v = str_replace('.','',$v);
            $v = str_replace(',','.',$v);
        } else {
            $v = str_replace(',','.',$v);
        }
        return is_numeric($v)?$v:null;
    }
}
