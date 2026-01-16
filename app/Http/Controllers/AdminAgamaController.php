<?php

namespace App\Http\Controllers;

use App\Models\Agama;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdminAgamaController extends Controller
{
    public function index()
    {
        return view('admin.agama.index', [
            'agamas' => Agama::all()
        ]);
    }

    public function edit(string $id)
    {
        $agama = Agama::find($id);

        return view('admin.agama.edit', [
            'agama' => $agama
        ]);
    }

    public function update(Request $request, string $id)
    {
        $agama = Agama::find($id);

        $validator = Validator::make($request->all(), [
            'agama'     => 'required',
            'penganut'  => 'required|numeric'
        ], [
            'agama.required'    => 'Form Nama Kelembagaan tidak boleh kosong !',
            'penganut.required' => 'Form Jumlah Petani tidak boleh kosong !',
            'penganut.numeric'  => 'Format yang diijinkan adalah angka !'
        ]);

        if ($validator->fails()) {
            return redirect('/admin/kelembagaan/' . $agama->id . '/edit')
                ->withErrors($validator)
                ->withInput();
        }

        $agama->update([
            'agama'     => $request->agama,    // kolom DB masih 'agama'
            'penganut'  => $request->penganut, // kolom DB masih 'penganut'
        ]);

        return redirect('/admin/kelembagaan')
            ->with('success', 'Berhasil mengedit data kelembagaan !');
    }
}
