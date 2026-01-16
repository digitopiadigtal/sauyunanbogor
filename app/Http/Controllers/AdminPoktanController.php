<?php

namespace App\Http\Controllers;

use App\Models\KelompokTani;
use App\Models\Desa;
use Illuminate\Http\Request;

class AdminPoktanController extends Controller
{
    public function index(Request $request)
    {
        $query = KelompokTani::query()
            ->select('kelompok_tani.*')
            ->leftJoin('desas', 'desas.id', '=', 'kelompok_tani.desa_id')
            ->leftJoin('kecamatans', 'kecamatans.id', '=', 'desas.kecamatan_id')
            ->leftJoin('bpps', 'bpps.id', '=', 'kecamatans.bpp_id')
            ->with('desa.kecamatan.bpp');

        if ($request->filled('q')) {
            $query->where('kelompok_tani.nama_poktan', 'like', "%{$request->q}%");
        }

        if ($request->filled('bpp')) {
            $query->where('bpps.id', $request->bpp);
        }

        $allowedSorts = [
            'nama_poktan'    => 'kelompok_tani.nama_poktan',
            'id_poktan'      => 'kelompok_tani.id_poktan',
            'jumlah_anggota' => 'kelompok_tani.jumlah_anggota',
            'desa'           => 'desas.nama_desa',
            'kecamatan'      => 'kecamatans.nama_kecamatan',
            'bpp'            => 'bpps.nama_bpp',
        ];

        $sortKey = $request->get('sort', 'nama_poktan');
        $sortCol = $allowedSorts[$sortKey] ?? 'kelompok_tani.nama_poktan';
        $dir     = $request->get('dir') === 'desc' ? 'desc' : 'asc';

        $poktans = $query
            ->orderBy($sortCol, $dir)
            ->paginate(10)
            ->withQueryString();

        $bpps = \App\Models\Bpp::orderBy('nama_bpp')->get();

        return view('admin.poktan.index', compact('poktans', 'bpps', 'sortKey', 'dir'));
    }



    public function importForm()
    {
        return view('admin.poktan.import');
    }

    private function normalizeWilayah($value)
    {
        return preg_replace('/[^A-Z0-9]/', '', strtoupper(trim($value)));
    }

    public function importProcess(Request $request)
    {
        // GUARDIAN: pastikan form memang untuk poktan
        if ($request->type !== 'poktan') {
            return back()->with('error', 'File ini bukan untuk import Poktan.');
        }

        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        if (!$handle) {
            return back()->with('error', 'Gagal membuka file.');
        }

        $success = 0;
        $duplicate = 0;
        $skipped = 0;
        $rowIndex = 0;

        while (($row = fgetcsv($handle, 2000, ',')) !== false) {

            // Normalisasi delimiter
            if (count($row) === 1 && str_contains($row[0], ';')) {
                $row = explode(';', $row[0]);
            }

            // Skip header
            if ($rowIndex === 0) {
                $rowIndex++;
                continue;
            }

            if (count($row) < 3) {
                $skipped++;
                continue;
            }

            /*
                Format:
                desa;kecamatan;nama_poktan;id_poktan;jumlah_anggota;nama_ketua;alamat_sekretariat
            */
            $rawDesa      = $row[0] ?? '';
            $rawKecamatan = $row[1] ?? '';
            $namaPoktan   = trim($row[2] ?? '');
            $idPoktan     = trim($row[3] ?? null);
            $jumlah       = (int) ($row[4] ?? 0);
            $ketua        = trim($row[5] ?? null);
            $alamat       = trim($row[6] ?? null);

            if (!$rawDesa || !$rawKecamatan || !$namaPoktan) {
                $skipped++;
                continue;
            }

            // Normalisasi wilayah (anti typo spasi/titik)
            $keyDesa      = $this->normalizeWilayah($rawDesa);
            $keyKecamatan = $this->normalizeWilayah($rawKecamatan);

            $desa = Desa::with('kecamatan')->get()->first(function ($d) use ($keyDesa, $keyKecamatan) {
                if (!$d->kecamatan) return false;

                return
                    $this->normalizeWilayah($d->nama_desa) === $keyDesa &&
                    $this->normalizeWilayah($d->kecamatan->nama_kecamatan) === $keyKecamatan;
            });

            if (!$desa) {
                $skipped++;
                continue;
            }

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

        return redirect('/admin/poktan')->with(
            'success',
            "Import selesai. Berhasil: {$success} | Duplikat: {$duplicate} | Dilewati: {$skipped}"
        );
    }


    public function downloadTemplate()
    {
        $content =
            "desa;kecamatan;nama_poktan;id_poktan;jumlah_anggota;nama_ketua;alamat_sekretariat\n" .
            "BANTARJATI;KLAPANUNGGAL;TEGAL ACENG;5087475;11;MUHAMAD UNAN;Desa Bantarjati\n";

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename=template_poktan.csv');
    }
}
