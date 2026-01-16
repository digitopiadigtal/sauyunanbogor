<?php

namespace App\Http\Controllers;

use App\Models\KelompokTani;
use App\Services\PetaniImportService;
use Illuminate\Http\Request;

class PplPoktanAnggotaController extends Controller
{
    public function index(KelompokTani $poktan)
    {
        $user = auth()->user();

        // VALIDASI WILAYAH
        if (!$user->desas->contains($poktan->desa_id)) {
            abort(403, 'Poktan bukan wilayah binaan Anda');
        }

        $petanis = $poktan->petanis()
            ->orderBy('nama')
            ->paginate(15);

        return view('ppl.poktan.anggota.index', compact('poktan', 'petanis'));
    }

    /**
     * FORM IMPORT ANGGOTA
     */
    public function importForm(KelompokTani $poktan)
    {
        $user = auth()->user();

        if (!$user->desas->contains($poktan->desa_id)) {
            abort(403, 'Poktan bukan wilayah binaan Anda');
        }

        return view('ppl.poktan.anggota.import', compact('poktan'));
    }

    /**
     * PROSES IMPORT ANGGOTA
     */
    public function importProcess(Request $request, KelompokTani $poktan)
    {
        $user = auth()->user();

        if (!$user->desas->contains($poktan->desa_id)) {
            abort(403, 'Poktan bukan wilayah binaan Anda');
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        $result = PetaniImportService::import(
            $request->file('file'),
            $poktan,
            $user,
            'ppl'
        );

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return redirect()
            ->route('ppl.poktan.anggota', $poktan->id)
            ->with(
                'success',
                "Import selesai — Berhasil: {$result['success']} | Duplikat: {$result['duplicate']} | Dilewati: {$result['skipped']}"
            );
    }
}
