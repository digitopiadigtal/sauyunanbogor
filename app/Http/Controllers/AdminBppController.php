<?php

namespace App\Http\Controllers;

use App\Models\Bpp;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Kecamatan;

class AdminBppController extends Controller
{
    public function index()
    {
        $bpps = Bpp::with(['kecamatans', 'users'])
            ->orderBy('nama_bpp')
            ->get();

        return view('admin.bpp.index', compact('bpps'));
    }

    public function create()
    {
        return view('admin.bpp.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bpp' => 'required|string|max:255',
            'alamat'   => 'nullable|string',
        ]);

        Bpp::create([
            'nama_bpp' => $request->nama_bpp,
            'alamat'   => $request->alamat,
        ]);

        return redirect('/admin/bpp')->with('success', 'BPP berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bpp = Bpp::with('kecamatans')->findOrFail($id);

        // Semua kecamatan (Bogor)
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();

        // Kandidat korluh: PPL yang wilayahnya berada di BPP ini
        $korluhCandidates = User::where('role', 'ppl')
            ->whereHas('desas.kecamatan', function ($q) use ($bpp) {
                $q->where('bpp_id', $bpp->id);
            })
            ->orderBy('name')
            ->get();

        return view('admin.bpp.edit', compact(
            'bpp',
            'kecamatans',
            'korluhCandidates'
        ));
    }

    public function update(Request $request, $id)
    {
        $bpp = Bpp::findOrFail($id);

        $request->validate([
            'nama_bpp'   => 'required|string|max:255',
            'alamat'     => 'nullable|string',
            'korluh_id'  => 'nullable|exists:users,id',
            'kecamatans' => 'array',
            'kecamatans.*' => 'exists:kecamatans,id',
        ]);

        $bpp->update([
            'nama_bpp' => $request->nama_bpp,
            'alamat'   => $request->alamat,
            'korluh_id'=> $request->korluh_id,
        ]);

        // Sink wilayah kecamatan
        $selected = $request->input('kecamatans', []);

        // Lepas semua kecamatan yang sebelumnya milik BPP ini
        Kecamatan::where('bpp_id', $bpp->id)->update(['bpp_id' => null]);

        // Assign kecamatan yang dipilih
        if (!empty($selected)) {
            Kecamatan::whereIn('id', $selected)->update(['bpp_id' => $bpp->id]);
        }

        return redirect('/admin/bpp')->with('success', 'Data BPP berhasil diperbarui.');
    }
}
