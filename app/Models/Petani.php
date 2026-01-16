<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Petani extends Model
{
    use HasFactory;

    protected $table = 'petani';

    protected $guarded = ['id'];

    public function kelompokTani()
    {
        return $this->belongsToMany(
            \App\Models\KelompokTani::class,
            'kelompok_tani_petani'
        )->withPivot([
            'status_keanggotaan',
            'komoditas_1', 'volume_1',
            'komoditas_2', 'volume_2',
            'komoditas_3', 'volume_3',
            'komoditas_lainnya',
            'total_luas_usaha',
            'total_luas_milik',
        ])->withTimestamps();
    }

}
