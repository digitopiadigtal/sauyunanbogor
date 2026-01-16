<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bpp extends Model
{
    protected $guarded = ['id'];

    public function kecamatans()
    {
        return $this->hasMany(\App\Models\Kecamatan::class);
    }

    public function users()
    {
        return $this->hasMany(\App\Models\User::class, 'bpp_id');
    }

    public function korluh()
    {
        return $this->belongsTo(\App\Models\User::class, 'korluh_id');
    }

}

