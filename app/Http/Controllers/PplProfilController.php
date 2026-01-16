<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PplProfilController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user()->load('desas.kecamatan.bpp', 'bpps');

        return view('ppl.profil.index', [
            'profil'   => $user,
            'wilayahs' => $user->desas,   // untuk PPL Desa
            'bpps'     => $user->bpps     // untuk PPL Kabupaten
        ]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'name'  => 'required',
            'email' => 'required|email:rfc,dns',
            'nip'   => 'nullable|string',
            'no_wa' => 'nullable|string',
        ], [
            'name.required'  => 'Wajib menambahkan nama anda !',
            'email.required' => 'Wajib menambahkan email untuk login !',
            'email.email'    => 'Gunakan email yang sah !'
        ]);

        if ($request->hasFile('foto')) {
            if ($user->foto && file_exists(public_path('storage/' . $user->foto))) {
            unlink(public_path('storage/' . $user->foto));
        }

            $path       = 'img-profil/';
            $file       = $request->file('foto');
            $extension  = $file->getClientOriginalExtension();
            $fileName   = uniqid() . '.' . $extension;
            $foto       = $file->storeAs($path, $fileName, 'public');
        } else {
            $foto = $user->foto;
        }

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user->update([
            'foto'  => $foto,
            'name'  => $request->name,
            'email' => $request->email,
            'nip'   => $request->nip,
            'no_wa' => $request->no_wa,
        ]);

        return redirect('/ppl/profil')->with('success', 'Berhasil memperbarui profil');
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required',
            'passwordNew'      => 'required|same:confirmPassword',
        ], [
            'current_password.required' => 'Masukkan Password saat ini !',
            'passwordNew.required'      => 'Masukkan Password baru !',
            'passwordNew.same'          => 'Password tidak sama'
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withOnly(['passwordNew', 'confirmPassword']);
        }

        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()
                ->withErrors(['current_password' => 'Password lama salah !'])
                ->withOnly(['passwordNew', 'confirmPassword']);
        } else {
            User::whereId(auth()->user()->id)->update([
                'password' => Hash::make($request->passwordNew)
            ]);

            Auth::logout();

            return redirect()->route('login')
                ->with('password-success', 'Berhasil Memperbarui Password. Silakan masuk kembali dengan password baru.');
        }
    }
}
