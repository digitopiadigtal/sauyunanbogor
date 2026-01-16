<?php

namespace App\Http\Controllers;

use App\Models\KelompokTani;
use App\Services\PetaniImportService;
use Illuminate\Http\Request;

class PplPoktanAnggotaImportController extends Controller
{
    public function importForm(KelompokTani $poktan)
    {
        $user = auth()->user();

        // 🔐 VALIDASI WILAYAH BINAAN
        if (!$user->desas->contains($poktan->desa_id)) {
            abort(403, 'Poktan bukan wilayah binaan Anda');
        }

        return view('ppl.poktan.anggota-import', compact('poktan'));
    }

    public function importProcess(Request $request, KelompokTani $poktan)
    {
        $user = auth()->user();

        // 🔐 VALIDASI WILAYAH BINAAN
        if (!$user->desas->contains($poktan->desa_id)) {
            abort(403, 'Poktan bukan wilayah binaan Anda');
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        // 🔥 EKSEKUSI SERVICE (INTI LOGIC)
        $result = PetaniImportService::import(
            $request->file('file'),
            $poktan,
            $user,
            'ppl'
        );


        // ❌ ERROR DARI SERVICE
        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        // ✅ FLASH MESSAGE
        return redirect()
        ->route('ppl.poktan.anggota', $poktan->id)
        ->with(
            'success',
            "Import selesai ✅ 
            • Data baru: {$result['success']}
            • Data diperbarui: {$result['updated']}
            • Dilewati: {$result['skipped']}"
        );
    }

    public function downloadTemplate(KelompokTani $poktan)
    {
        return response()->download(
            public_path('templates/template_anggota_poktan.csv'),
            'template_anggota_poktan.csv'
        );
    }

}
