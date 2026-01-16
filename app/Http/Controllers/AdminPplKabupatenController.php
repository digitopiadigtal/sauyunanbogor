<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminPplKabupatenController extends Controller
{
    public function index()
    {
        $ppls = \App\Models\User::where('is_korluh', 1)
            ->with('bpps')
            ->orderBy('name')
            ->paginate(10);

        return view('admin.ppl_kabupaten.index', compact('ppls'));
    }

    public function create()
    {
        $ppls = User::where('role', 'ppl')
            ->where('level', 'desa')
            ->orderBy('name')
            ->get();

        $bpps = \App\Models\Bpp::orderBy('nama_bpp')->get();

        return view('admin.ppl_kabupaten.create', compact('ppls', 'bpps'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bpp_ids' => 'required|array',
            'bpp_ids.*' => 'exists:bpps,id',
        ]);

        $user = \App\Models\User::findOrFail($request->user_id);

        // tandai dia sebagai PPL Kabupaten
        $user->update([
            'is_korluh' => 1, // atau kolom flag yg lu pakai
        ]);

        // relasi many-to-many user <-> bpp
        $user->bpps()->sync($request->bpp_ids);

        return redirect('/admin/ppl-kabupaten')
            ->with('success', 'PPL Kabupaten berhasil ditetapkan.');
    }

    public function destroy($id)
    {
        $user = \App\Models\User::findOrFail($id);

        // cabut relasi bpp kabupaten
        $user->bpps()->detach();

        // turunkan status korluh
        $user->update(['is_korluh' => 0]);

        return redirect('/admin/ppl-kabupaten')
            ->with('success', 'PPL Kabupaten berhasil dihapus.');
    }

    public function edit($id)
    {
        $ppl = \App\Models\User::with('bpps')->findOrFail($id);
        $bpps = \App\Models\Bpp::orderBy('nama_bpp')->get();

        return view('admin.ppl_kabupaten.edit', compact('ppl', 'bpps'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'bpp_ids' => 'required|array',
            'bpp_ids.*' => 'exists:bpps,id',
        ]);

        $user = \App\Models\User::findOrFail($id);

        // sync ulang BPP binaan
        $user->bpps()->sync($request->bpp_ids);

        return redirect('/admin/ppl-kabupaten')
            ->with('success', 'Data PPL Kabupaten berhasil diperbarui.');
    }




}

