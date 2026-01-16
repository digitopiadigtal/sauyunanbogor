<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'foto',
        'role',
        'level',
        'nip',
        'no_wa',
        'bpp_id',
        'is_korluh',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /* =========================
     |  Helper Role & Level
     ========================= */

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Semua penyuluh (desa + kabupaten)
     */
    public function isPpl(): bool
    {
        return $this->role === 'ppl';
    }

    /**
     * Penyuluh Lapangan (level desa)
     */
    public function isPplDesa(): bool
    {
        return $this->role === 'ppl' && $this->level === 'desa';
    }

    /**
     * Penyuluh Kabupaten (megang BPP)
     */
    public function isPplKabupaten(): bool
    {
        return $this->role === 'ppl' && $this->level === 'kabupaten';
    }

    /* =========================
     |  Relasi
     ========================= */

    /**
     * Wilayah kerja PPL Desa
     * Pivot: ppl_wilayah (user_id, desa_id)
     */
    public function desas()
    {
        return $this->belongsToMany(
            \App\Models\Desa::class,
            'ppl_wilayah',
            'user_id',
            'desa_id'
        );
    }

    /**
     * BPP binaan PPL Kabupaten
     * Pivot: ppl_kabupaten_bpp (user_id, bpp_id)
     */
    public function bpps()
    {
        return $this->belongsToMany(
            \App\Models\Bpp::class,
            'ppl_kabupaten_bpp',
            'user_id',
            'bpp_id'
        );
    }
}
