<?php

namespace App\Http\Controllers;

use App\Models\Bpp;

class KabupatenBppController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // ambil hanya BPP binaan user kabupaten
        $bpps = $user->bpps()->orderBy('nama_bpp')->get();

        return view('kabupaten.bpp.index', compact('bpps'));
    }

    public function show(Bpp $bpp)
    {
        $user = auth()->user();

        // pastikan BPP ini memang binaan dia
        if (!$user->bpps->contains($bpp->id)) {
            abort(403);
        }

        $bpp->load('kecamatans.desas.kelompokTani');

        return view('kabupaten.bpp.show', compact('bpp'));
    }

    public function ringkasan(Bpp $bpp)
    {
        $user = auth()->user();

        // validasi: BPP ini memang binaan user kabupaten
        if (!$user->bpps->contains($bpp->id)) {
            abort(403);
        }

        $kecamatans = $bpp->kecamatans()
            ->withCount([
                'desas as jumlah_poktan' => function ($q) {
                    $q->join('kelompok_tani', 'kelompok_tani.desa_id', '=', 'desas.id');
                }
            ])
            ->orderBy('nama_kecamatan')
            ->get();

        return view('kabupaten.bpp.ringkasan', compact('bpp', 'kecamatans'));
    }



}
