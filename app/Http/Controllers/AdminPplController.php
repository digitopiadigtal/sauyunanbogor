<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Bpp;
use App\Models\Kecamatan;
use App\Models\Desa;
use Illuminate\Http\Request;
use App\Imports\PplImport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Excel as ExcelExcel;
use PhpOffice\PhpSpreadsheet\IOFactory;


class AdminPplController extends Controller
{
   public function index(Request $request)
    {
        $query = User::where('role', 'ppl')
            ->with('desas.kecamatan');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where('name', 'like', "%{$q}%");
        }

        if ($request->filled('bpp')) {
            $bppId = $request->bpp;

            $query->whereHas('desas.kecamatan.bpp', function ($q) use ($bppId) {
                $q->where('id', $bppId);
            });
        }

        // ganti get() -> paginate()
        $ppls = $query->orderBy('name')->paginate(5)->withQueryString();
        $bpps = \App\Models\Bpp::orderBy('nama_bpp')->get();

        return view('admin.ppl.index', compact('ppls', 'bpps'));
    }

    public function show($id)
    {
        $ppl = User::with('desas.kecamatan')->findOrFail($id);

        return view('admin.ppl.show', compact('ppl'));
    }

    public function ajaxKecamatan($bppId)
    {
        return Kecamatan::where('bpp_id', $bppId)
            ->orderBy('nama_kecamatan')
            ->get(['id', 'nama_kecamatan']);
    }

    public function ajaxDesa($kecamatanId, Request $request)
    {
        $pplId = $request->query('ppl');

        $selected = [];
        if ($pplId) {
            $selected = \DB::table('ppl_wilayah')
                ->where('user_id', $pplId)
                ->pluck('desa_id')
                ->toArray();
        }

        $desas = Desa::where('kecamatan_id', $kecamatanId)
            ->orderBy('nama_desa')
            ->get()
            ->map(function ($d) use ($selected) {
                return [
                    'id' => $d->id,
                    'nama_desa' => $d->nama_desa,
                    'checked' => in_array($d->id, $selected),
                ];
            });

        return response()->json($desas);
    }


    public function wilayah($id)
    {
        $ppl = User::with('desas.kecamatan')->findOrFail($id);
        $bpps = Bpp::with('kecamatans.desas')->get();

        return view('admin.ppl.wilayah', compact('ppl', 'bpps'));
    }

    public function storeWilayah(Request $request, $id)
    {
        $ppl = User::findOrFail($id);

        $request->validate([
            'desa_id' => 'array'
        ]);

        $desaIds = array_unique($request->desa_id ?? []);

        $ppl->desas()->sync($desaIds);

        return redirect('/admin/ppl')
            ->with('success', 'Wilayah kerja PPL berhasil diperbarui.');
    }


    public function importForm()
    {
        return view('admin.ppl.import');
    }

    public function importProcess(Request $request)
    {
        // GUARDIAN
        if ($request->type !== 'ppl') {
            return back()->with('error', 'File ini bukan untuk import PPL.');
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

            if (count($row) < 2) {
                $skipped++;
                continue;
            }

            // Kolom terakhir = NIP
            $nipRaw = trim(end($row));
            $nip = preg_replace('/\D+/', '', $nipRaw);

            // Sisanya = nama
            array_pop($row);
            $nama = trim(implode(',', $row));

            if (!$nama || !$nip) {
                $skipped++;
                continue;
            }

            if (\App\Models\User::where('nip', $nip)->exists()) {
                $duplicate++;
                continue;
            }

            \App\Models\User::create([
                'name'     => $nama,
                'nip'      => $nip,
                'email'    => \Illuminate\Support\Str::slug($nama) . '@bpp-bogorkab.web.id',
                'no_wa'    => '08123456789',
                'role'     => 'ppl',
                'foto'     => null,
                'password' => bcrypt('bogor123'),
            ]);

            $success++;
        }

        fclose($handle);

        return redirect('/admin/ppl')->with(
            'success',
            "Import selesai. Berhasil: {$success} | Duplikat: {$duplicate} | Dilewati: {$skipped}"
        );
    }

    public function downloadTemplate()
    {
        $content = "nama;nip\n\"rahmad Dyanto\";198210122023211009\n";

        return response($content)
            ->header('Content-Type', 'text/csv; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename=template_ppl.csv');
    }




}
