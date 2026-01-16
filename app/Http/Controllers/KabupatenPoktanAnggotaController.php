<?php

namespace App\Http\Controllers;

use App\Models\KelompokTani;

class KabupatenPoktanAnggotaController extends Controller
{
    public function index(KelompokTani $poktan)
    {
        $user = auth()->user();

        // ambil semua BPP binaan user kabupaten
        $bppIds = $user->bpps()->pluck('bpps.id')->toArray();

        // validasi: poktan ini harus berada di BPP binaan dia
        $valid = $poktan->desa
            && $poktan->desa->kecamatan
            && in_array($poktan->desa->kecamatan->bpp_id, $bppIds);

        if (!$valid) {
            abort(403);
        }

        // ambil anggota poktan (paginate)
        $petanis = $poktan->petanis()
            ->orderBy('nama')
            ->paginate(15);


        return view('kabupaten.poktan.anggota', compact('poktan', 'petanis'));
    }
}
