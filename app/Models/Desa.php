<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Desa extends Model
{
    protected $guarded = ['id'];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function ppls()
    {
        return $this->belongsToMany(
            User::class,
            'ppl_wilayah',
            'desa_id',
            'user_id'
        );
    }

    // Relasi ke Kelompok Tani
    public function kelompokTani()
    {
        return $this->hasMany(KelompokTani::class);
    }
}
