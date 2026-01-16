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
    <div class="card-header ppl-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-white">
                Import Anggota Poktan: {{ $poktan->nama_poktan }}
            </h5>
            <small class="text-white-50">Desa: {{ $poktan->desa->nama_desa ?? '-' }}</small>
        </div>
    </div>

    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="/admin/poktan/{{ $poktan->id }}/anggota/import"
              method="POST"
              enctype="multipart/form-data"
              id="importForm">

            @csrf

            <div class="mb-3">
                <label class="form-label">File CSV Anggota (format Simluhtan)</label>
                <input type="file"
                       name="file"
                       class="form-control"
                       accept=".csv"
                       required>
                <small class="text-muted">
                    Gunakan template agar format sesuai.
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="/admin/poktan/{{ $poktan->id }}/anggota"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-warning" id="btnSubmit">
                    Import Sekarang
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

@section('js')
<script>
document.getElementById('importForm').addEventListener('submit', function (e) {
    e.preventDefault();

    Swal.fire({
        title: 'Yakin import data?',
        text: 'Data akan dimasukkan ke dalam kelompok ini.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, import',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            e.target.submit();
        }
    });
});
</script>
@endsection
