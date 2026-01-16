@extends('admin.layouts.main')
@section('css')
<style>
    .ppl-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 6px 6px 0 0;
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header ppl-header">
        <h5 class="mb-0 text-white">Tambah BPP</h5>
    </div>

    <div class="card-body">
        <form method="POST" action="/admin/bpp">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama BPP</label>
                <input type="text" name="nama_bpp" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"></textarea>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="/admin/bpp" class="btn btn-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
