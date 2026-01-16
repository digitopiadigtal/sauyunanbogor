<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UmkmController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\AnggaranController;
use App\Http\Controllers\DataDesaController;
use App\Http\Controllers\kategoriController;
use App\Http\Controllers\PetaDesaController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\AdminPetaController;
use App\Http\Controllers\AdminUmkmController;
use App\Http\Controllers\AdminAgamaController;
use App\Http\Controllers\AdminBeritaController;
use App\Http\Controllers\AdminKontakController;
use App\Http\Controllers\AdminProfilController;
use App\Http\Controllers\AdminSliderController;
use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminGalleryController;
use App\Http\Controllers\AdminLayananController;
use App\Http\Controllers\AdminSejarahController;
use App\Http\Controllers\AdminWilayahController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AdminAnggaranController;
use App\Http\Controllers\AdminKategoriController;
use App\Http\Controllers\AdminVisiMisiController;
use App\Http\Controllers\PerangkatDesaController;
use App\Http\Controllers\AdminPekerjaanController;
use App\Http\Controllers\AdminAnnouncementController;
use App\Http\Controllers\AdminJenisKelaminController;
use App\Http\Controllers\AdminVideoProfileController;
use App\Http\Controllers\AdminPerangkatDesaController;
use App\Http\Controllers\AdminIdentitasSitusController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\AdminPplController;
use App\Http\Controllers\AdminBppController;
use App\Http\Controllers\AdminPoktanController;
use App\Http\Controllers\AdminPplKabupatenController;
use App\Http\Controllers\AdminPoktanAnggotaController;
use App\Http\Controllers\PplPoktanAnggotaImportController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [BerandaController::class, 'index']);

Route::get('/berita/{beritas:slug}', [BeritaController::class, 'berita']);
Route::get('/berita', [BeritaController::class, 'index']);

Route::post('/berita/{slug}', [CommentController::class, 'comment']);
Route::post('/berita/{slug}/reply', [CommentController::class, 'commentReply']);

Route::get('/kategori/{kategori:slug}', [kategoriController::class, 'index']);

Route::get('/wilayah', [WilayahController::class, 'index']);

Route::get('/sejarah', [SejarahController::class, 'index']);

Route::get('/visi-misi', [VisiMisiController::class, 'index']);

Route::get('/data-pegawai', [PerangkatDesaController::class, 'index']);

Route::get('/data-bpp', [DataDesaController::class, 'index']);

Route::get('/peta-bpp', [PetaDesaController::class, 'index']);

Route::get('/umkm', [UmkmController::class, 'index']);
Route::get('/umkm/{umkm:slug}', [UmkmController::class, 'detail']);

Route::get('/kontak', [KontakController::class, 'index']);

Route::get('/layanan', [LayananController::class, 'index']);

Route::get('/gallery', [GalleryController::class, 'index']);

Route::get('/pengumuman', [AnnouncementController::class, 'index']);
Route::get('/pengumuman/{pengumuman:slug}', [AnnouncementController::class, 'detail']);

Route::get('/apbdesa', [AnggaranController::class, 'index']);
Route::get('/apbdesa/{anggaran:slug}', [AnggaranController::class, 'detail']);

//Admin Dashboard 
Auth::routes();

Route::get('/dashboard', [HomeController::class, 'index'])->name('home');

Route::get('/ppl/dashboard', [\App\Http\Controllers\PplController::class, 'index'])
    ->name('ppl.dashboard')
    ->middleware('auth');

// ==============================
// PPL DESA - POKTAN
// ==============================
Route::middleware('auth')->prefix('ppl')->group(function () {

    // 📄 LIST POKTAN
    Route::get('/poktan',
        [\App\Http\Controllers\PplPoktanController::class, 'index']
    )->name('ppl.poktan');

    // 📥 DOWNLOAD TEMPLATE CSV
    Route::get('/poktan/template',
        [\App\Http\Controllers\PplPoktanController::class, 'downloadTemplate']
    )->name('ppl.poktan.template');

    // 📤 FORM IMPORT POKTAN
    Route::get('/poktan/import',
        [\App\Http\Controllers\PplPoktanController::class, 'importForm']
    )->name('ppl.poktan.import');

    // 📤 PROSES IMPORT POKTAN
    Route::post('/poktan/import',
        [\App\Http\Controllers\PplPoktanController::class, 'importProcess']
    )->name('ppl.poktan.import.process');

    // 👥 LIST ANGGOTA
    Route::get('/poktan/{poktan}/anggota',
        [\App\Http\Controllers\PplPoktanAnggotaController::class, 'index']
    )->name('ppl.poktan.anggota');

    // 👥 FORM IMPORT ANGGOTA
    Route::get('/poktan/{poktan}/anggota/import',
        [\App\Http\Controllers\PplPoktanAnggotaController::class, 'importForm']
    )->name('ppl.poktan.anggota.import');

    // 👥 PROSES IMPORT ANGGOTA
    Route::post('/poktan/{poktan}/anggota/import',
        [\App\Http\Controllers\PplPoktanAnggotaController::class, 'importProcess']
    )->name('ppl.poktan.anggota.import.process');

    Route::get(
        '/poktan/{poktan}/anggota/template',
        [PplPoktanAnggotaImportController::class, 'downloadTemplate']
    )->name('ppl.poktan.anggota.template');

});



Route::resource('/admin/slider', AdminSliderController::class);

Route::get('/admin/berita/slug', [AdminBeritaController::class, 'slug']);
Route::resource('/admin/berita', AdminBeritaController::class);

Route::get('/admin/komentar', [AdminCommentController::class, 'index']);
Route::delete('/admin/komentar/{id}', [AdminCommentController::class, 'destroy']);

Route::get('/admin/kategori/slug', [AdminKategoriController::class, 'slug']);
route::resource('/admin/kategori', AdminKategoriController::class);

Route::get('admin/wilayah', [AdminWilayahController::class, 'index']);
Route::get('admin/wilayah/{id}/edit', [AdminWilayahController::class, 'edit']);
Route::put('admin/wilayah/{id}', [AdminWilayahController::class, 'update']);

Route::get('admin/sejarah', [AdminSejarahController::class, 'index']);
Route::get('admin/sejarah/{id}/edit', [AdminSejarahController::class, 'edit']);
Route::put('admin/sejarah/{id}', [AdminSejarahController::class, 'update']);

Route::get('admin/visi-misi', [AdminVisiMisiController::class, 'index']);
Route::get('admin/visi-misi/{id}/edit', [AdminVisiMisiController::class, 'edit']);
Route::put('admin/visi-misi/{id}', [AdminVisiMisiController::class, 'update']);

Route::resource('admin/data-pegawai', AdminPerangkatDesaController::class);

Route::get('/admin/peta-bpp', [AdminPetaController::class, 'index']);
Route::put('/admin/peta-bpp/{id}', [AdminPetaController::class, 'update']);

Route::resource('admin/kelembagaan', AdminAgamaController::class);

Route::resource('admin/kelas-kelompok', AdminJenisKelaminController::class);

Route::resource('admin/komoditas', AdminPekerjaanController::class);

Route::get('/admin/umkm/slug', [AdminUmkmController::class, 'slug']);
Route::resource('admin/umkm', AdminUmkmController::class);

Route::get('/admin/kontak', [AdminKontakController::class, 'index']);
Route::put('/admin/kontak/{id}', [AdminKontakController::class, 'update']);

Route::get('/admin/video-profile', [AdminVideoProfileController::class, 'index']);
Route::put('/admin/video-profile/{id}', [AdminVideoProfileController::class, 'update']);

Route::get('/admin/identitas-situs/', [AdminIdentitasSitusController::class, 'index']);
Route::put('/admin/identitas-situs/{id}', [AdminIdentitasSitusController::class, 'update']);

Route::get('/admin/ppl-kabupaten', [AdminPplKabupatenController::class, 'index']);
Route::get('/admin/ppl-kabupaten/create', [AdminPplKabupatenController::class, 'create']);
Route::post('/admin/ppl-kabupaten', [AdminPplKabupatenController::class, 'store']);
Route::delete('/admin/ppl-kabupaten/{id}', [AdminPplKabupatenController::class, 'destroy']);
Route::get('/admin/ppl-kabupaten/{id}/edit', [AdminPplKabupatenController::class, 'edit']);
Route::put('/admin/ppl-kabupaten/{id}', [AdminPplKabupatenController::class, 'update']);

Route::get('/admin/ppl', [\App\Http\Controllers\AdminPplController::class, 'index']);
Route::get('/admin/ppl/import', [AdminPplController::class, 'importForm']);
Route::post('/admin/ppl/import', [AdminPplController::class, 'importProcess']);
Route::get('/admin/ppl/template', [AdminPplController::class, 'downloadTemplate']);
Route::get('/admin/ppl/{id}', [\App\Http\Controllers\AdminPplController::class, 'show']);
Route::get('/admin/ppl/{id}/wilayah', [\App\Http\Controllers\AdminPplController::class, 'wilayah']);
Route::post('/admin/ppl/{id}/wilayah', [\App\Http\Controllers\AdminPplController::class, 'storeWilayah']);
Route::get('/admin/ajax/kecamatan/{bpp}', [AdminPplController::class, 'ajaxKecamatan']);
Route::get('/admin/ajax/desa/{kecamatan}', [AdminPplController::class, 'ajaxDesa']);

// Panel PPL Kabupaten
Route::get('/ppl-kabupaten/dashboard', [\App\Http\Controllers\PplKabupatenController::class, 'index'])->middleware('auth')->name('ppl.kabupaten.dashboard');

// =======================================================
// PANEL KABUPATEN (ROLE KABUPATEN)
// =======================================================
Route::middleware(['auth', 'kabupaten'])
    ->prefix('kabupaten')
    ->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {
        return view('ppl.dashboard');
    });

    // =====================
    // BPP
    // =====================
    Route::get('/bpp', [\App\Http\Controllers\KabupatenBppController::class, 'index']);

    // ⚠️ HARUS DI ATAS /bpp/{bpp}
    Route::get(
        '/bpp/{bpp}/ringkasan',
        [\App\Http\Controllers\KabupatenBppController::class, 'ringkasan']
    );

    Route::get(
        '/bpp/{bpp}',
        [\App\Http\Controllers\KabupatenBppController::class, 'show']
    );

    // =====================
    // POKTAN
    // =====================
    Route::get(
        '/poktan',
        [\App\Http\Controllers\KabupatenPoktanController::class, 'index']
    );

    Route::get(
        '/bpp/{bpp}/kecamatan/{kecamatan}',
        [\App\Http\Controllers\KabupatenPoktanController::class, 'byKecamatan']
    );

    Route::get(
        '/poktan/{poktan}/anggota',
        [\App\Http\Controllers\KabupatenPoktanAnggotaController::class, 'index']
    );
});


Route::get('/admin/bpp', [AdminBppController::class, 'index']);
Route::get('/admin/bpp/create', [AdminBppController::class, 'create']);
Route::post('/admin/bpp', [AdminBppController::class, 'store']);
Route::get('/admin/bpp/{id}/edit', [AdminBppController::class, 'edit']);
Route::put('/admin/bpp/{id}', [AdminBppController::class, 'update']);

Route::get('/admin/poktan', [AdminPoktanController::class, 'index']);
Route::get('/admin/poktan/import', [AdminPoktanController::class, 'importForm']);
Route::post('/admin/poktan/import', [AdminPoktanController::class, 'importProcess']);
Route::get('/admin/poktan/template', [AdminPoktanController::class, 'downloadTemplate']);

Route::get('/admin/poktan/{poktan}/anggota', [AdminPoktanAnggotaController::class, 'index']);
Route::get('/admin/poktan/{poktan}/anggota/import', [AdminPoktanAnggotaController::class, 'importForm']);
Route::post('/admin/poktan/{poktan}/anggota/import', [AdminPoktanAnggotaController::class, 'importProcess']);
Route::get('/admin/poktan/{poktan}/anggota/template', [AdminPoktanAnggotaController::class, 'downloadTemplate']);

Route::get('/admin/ajax/kecamatan/{bpp}', function ($bppId) {
    return \App\Models\Kecamatan::where('bpp_id', $bppId)
        ->orderBy('nama_kecamatan')
        ->get(['id', 'nama_kecamatan']);
})->middleware('auth');

Route::get('/admin/ajax/desa/{kecamatan}', function ($kecamatanId) {
    return \App\Models\Desa::where('kecamatan_id', $kecamatanId)
        ->orderBy('nama_desa')
        ->get(['id', 'nama_desa']);
})->middleware('auth');

Route::get('/admin/profil/', [AdminProfilController::class, 'index']);
Route::put('/admin/profil/{id}', [AdminProfilController::class, 'update']);
Route::put('/admin/profil/', [AdminProfilController::class, 'changePassword']);

Route::get('/ppl/profil', [\App\Http\Controllers\PplProfilController::class, 'index'])
    ->name('ppl.profil')
    ->middleware('auth');

Route::put('/ppl/profil', [\App\Http\Controllers\PplProfilController::class, 'update'])
    ->middleware('auth');

Route::put('/ppl/profil/password', [\App\Http\Controllers\PplProfilController::class, 'changePassword'])
    ->middleware('auth');

Route::resource('/admin/layanan', AdminLayananController::class);

Route::resource('/admin/gallery', AdminGalleryController::class);

Route::get('/admin/pengumuman/slug', [AdminAnnouncementController::class, 'slug']);
Route::resource('/admin/pengumuman', AdminAnnouncementController::class);

Route::get('/admin/apbdes', [AdminAnggaranController::class, 'slug']);
Route::resource('/admin/apbdes', AdminAnggaranController::class);

// ... tombol like

Route::post('/berita/{beritaId}/like', [LikeController::class, 'store'])->name('berita.like');