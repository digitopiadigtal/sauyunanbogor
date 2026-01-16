@extends('admin.layouts.main')

@section('css')
<style>
  .hover-shadow {
    transition: all .2s ease;
  }
  .hover-shadow:hover {
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
    transform: translateY(-2px);
  }
</style>
@endsection

@section('content')
<div class="row">
  <div class="col-lg-12">
      <div class="card overflow-hidden bg-info text-white">
          <div class="card-body p-4">
            <h4 class="card-title fw-semibold text-white">
              Selamat Datang {{ auth()->user()->name }}, di Dashboard Penyuluh
            </h4>
            <p class="mt-2">
              Ini adalah halaman khusus Penyuluh Pertanian Lapangan (PPL).
            </p>
          </div>
      </div>
  </div>
</div>

<div class="row mt-3">
  <div class="col-lg-4">
    <a href="/ppl/profil" style="text-decoration: none; color: inherit;">
      <div class="card h-100 hover-shadow">
        <div class="card-body">
          <h5 class="fw-semibold">Profil Saya</h5>
          <p>Lihat & perbarui data diri penyuluh.</p>
        </div>
      </div>
    </a>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="fw-semibold">Kegiatan</h5>
        <p>Input laporan kegiatan penyuluhan.</p>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-body">
        <h5 class="fw-semibold">Berita Saya</h5>
        <p>Kelola berita yang saya buat.</p>
      </div>
    </div>
  </div>
</div>
@endsection
