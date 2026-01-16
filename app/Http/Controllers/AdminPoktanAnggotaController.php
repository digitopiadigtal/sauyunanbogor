<?php

namespace App\Http\Controllers;

use App\Models\KelompokTani;
use App\Models\Petani;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\PetaniImportService;

class AdminPoktanAnggotaController extends Controller
{
    public function index(KelompokTani $poktan)
    {
        $petanis = $poktan->petanis()
            ->orderBy('petani.nama')
            ->paginate(20);

        return view('admin.poktan.anggota.index', compact('poktan', 'petanis'));
    }

    public function importForm(KelompokTani $poktan)
    {
        return view('admin.poktan.anggota.import', compact('poktan'));
    }

    public function downloadTemplate(KelompokTani $poktan)
    {
        $filename = 'template_anggota_poktan.csv';
        $path = public_path('templates/' . $filename);

        abort_unless(file_exists($path), 404, 'File template tidak ditemukan');

        return response()->download($path, $filename);
    }

    public function importProcess(Request $request, KelompokTani $poktan)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        $result = PetaniImportService::import(
            $request->file('file'),
            $poktan,
            auth()->user() // actor
        );

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        return redirect('/admin/poktan/' . $poktan->id . '/anggota')
            ->with('success',
                "Import selesai. 
                Berhasil: {$result['success']}, 
                Update: {$result['duplicate']}, 
                Dilewati: {$result['skipped']}"
            );
    }
}
