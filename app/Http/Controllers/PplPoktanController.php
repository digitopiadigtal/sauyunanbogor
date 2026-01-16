<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KelompokTani;
use App\Models\Desa;
use Illuminate\Support\Facades\DB;

class PplPoktanController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // desa binaan PPL
        $desas = $user->desas()->orderBy('nama_desa')->get();
        $desaIds = $desas->pluck('id');

        $query = KelompokTani::with('desa')
            ->whereIn('desa_id', $desaIds);

        // filter desa
        if ($request->filled('desa_id')) {
            $query->where('desa_id', $request->desa_id);
        }

        // search nama poktan
        if ($request->filled('q')) {
            $query->where('nama_poktan', 'like', '%' . $request->q . '%');
        }

        $poktans = $query
            ->orderBy('nama_poktan')
            ->paginate(15)
            ->withQueryString();

        return view('ppl.poktan.index', compact('poktans', 'desas'));
    }

    public function importProcess(Request $request)
    {
        $user = auth()->user();

        // guard
        if ($request->type !== 'poktan') {
            return back()->with('error', 'File ini bukan untuk import Poktan.');
        }

        $request->validate([
            'desa_id' => 'required|integer',
            'file'    => 'required|file|mimes:csv,txt'
        ]);

        // 🔐 pastikan desa ini milik PPL
        $desa = $user->desas()->where('desas.id', $request->desa_id)->first();

        if (!$desa) {
            abort(403, 'Desa tidak termasuk wilayah binaan Anda.');
        }

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        if (!$handle) {
            return back()->with('error', 'Gagal membuka file.');
        }

        $success   = 0;
        $duplicate = 0;
        $skipped   = 0;
        $rowIndex  = 0;

        DB::beginTransaction();

        try {

            while (($row = fgetcsv($handle, 2000, ';')) !== false) {

                // skip header
                if ($rowIndex === 0) {
                    $rowIndex++;
                    continue;
                }

                /*
                    FORMAT CSV PPL:
                    nama_poktan;id_poktan;jumlah_anggota;nama_ketua;alamat_sekretariat
                */

                $namaPoktan = trim($row[0] ?? '');
                $idPoktan   = trim($row[1] ?? null);
                $jumlah     = (int) ($row[2] ?? 0);
                $ketua      = trim($row[3] ?? null);
                $alamat     = trim($row[4] ?? null);

                if (!$namaPoktan) {
                    $skipped++;
                    continue;
                }

                // ❌ cegah duplikat (desa + nama)
                $exists = KelompokTani::where('desa_id', $desa->id)
                    ->whereRaw('LOWER(nama_poktan) = ?', [strtolower($namaPoktan)])
                    ->exists();

                if ($exists) {
                    $duplicate++;
                    continue;
                }

                KelompokTani::create([
                    'desa_id'            => $desa->id,
                    'nama_poktan'        => $namaPoktan,
                    'id_poktan'          => $idPoktan,
                    'jumlah_anggota'     => $jumlah,
                    'nama_ketua'         => $ketua,
                    'alamat_sekretariat' => $alamat,
                ]);

                $success++;
            }

            fclose($handle);
            DB::commit();

        } catch (\Throwable $e) {
            DB::rollBack();
            fclose($handle);
            throw $e;
        }

        return redirect()
            ->route('ppl.poktan')
            ->with(
                'success',
                "Import selesai. Berhasil: {$success} | Duplikat: {$duplicate} | Dilewati: {$skipped}"
            );
    }

    public function downloadTemplate()
    {
        return response()->download(
            public_path('templates/template_poktan.csv')
        );
    }



}
