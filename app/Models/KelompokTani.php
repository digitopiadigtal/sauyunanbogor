<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Petani;

class KelompokTani extends Model
{
    protected $table = 'kelompok_tani';

    protected $guarded = ['id'];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    // Helper akses langsung
    public function kecamatan()
    {
        if (!$this->desa) {
            return null;
        }

        return $this->desa->kecamatan();
    }

    public function petanis()
    {
        return $this->belongsToMany(
            Petani::class,
            'kelompok_tani_petani'
        )->withPivot([
            'status_keanggotaan',
            'komoditas_1',
            'volume_1',
            'komoditas_2',
            'volume_2',
            'komoditas_3',
            'volume_3',
            'komoditas_lainnya',
            'total_luas_usaha',
            'total_luas_milik',
        ])->withTimestamps();
    }



}