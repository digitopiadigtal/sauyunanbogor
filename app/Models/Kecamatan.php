<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    protected $guarded = ['id'];

    public function bpp()
    {
        return $this->belongsTo(Bpp::class);
    }

    public function desas()
    {
        return $this->hasMany(Desa::class);
    }
}

