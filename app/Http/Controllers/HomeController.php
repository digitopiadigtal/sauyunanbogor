<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Models\Comment;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->isPplDesa()) {
            return redirect()->route('ppl.dashboard');
        }

        if ($user->isPplKabupaten()) {
            return redirect()->route('ppl.kabupaten.dashboard');
        }

        // Admin
        $today = Carbon::today('Asia/Jakarta');
        $query = Berita::whereDate('updated_at', $today)->get();
        $viewsToday = $query->sum('views');

        $totalBerita    = Berita::count();
        $totalProduk    = Umkm::count();
        $beritas        = Berita::orderBy('created_at', 'DESC')->take(10)->get();
        $komentars      = Comment::orderBy('created_at', 'DESC')->take(10)->get();

        return view('admin.dashboard', [
            'totalBerita'    => $totalBerita,
            'totalProduk'    => $totalProduk,
            'viewsToday'     => $viewsToday,
            'beritas'        => $beritas,
            'komentars'      => $komentars
        ]);
    }

}
