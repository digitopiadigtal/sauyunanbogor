<?php

namespace App\Http\Controllers;

use App\Models\KelompokTani;
use App\Models\Bpp;
use App\Models\Kecamatan;

class KabupatenPoktanController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil ID BPP binaan user
        $bppIds = $user->bpps()->pluck('bpps.id');

        // Ambil semua poktan yang berada di desa
        // yang kecamatannya termasuk dalam BPP binaan
        $poktans = KelompokTani::with(['desa.kecamatan.bpp'])
            ->whereHas('desa.kecamatan', function ($q) use ($bppIds) {
                $q->whereIn('bpp_id', $bppIds);
            })
            ->orderBy('nama_poktan')
            ->get();

        return view('kabupaten.poktan.index', compact('poktans'));
    }

    public function byKecamatan(Bpp $bpp, Kecamatan $kecamatan)
    {
        $user = auth()->user();

        if (!$user->bpps->contains($bpp->id) || $kecamatan->bpp_id !== $bpp->id) {
            abort(403);
        }

        $poktans = KelompokTani::whereHas('desa', function ($q) use ($kecamatan) {
                $q->where('kecamatan_id', $kecamatan->id);
            })
            ->with(['desa.kecamatan'])
            ->orderBy('nama_poktan')
            ->paginate(10);

        return view('kabupaten.poktan.index', compact('poktans', 'kecamatan'));
    }


}
