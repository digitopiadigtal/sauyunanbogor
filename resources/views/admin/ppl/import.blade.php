@extends('admin.layouts.main')

@section('css')
<style>
    .ppl-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 6px 6px 0 0;
    }

    .upload-box {
        border: 2px dashed #d1d3e2;
        border-radius: 8px;
        padding: 40px;
        text-align: center;
        background: #f8f9fc;
        transition: .2s;
    }

    .upload-box:hover {
        background: #eef1ff;
        border-color: #4e73df;
    }
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header ppl-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-white">Import Data Penyuluh (PPL)</h5>
        <a href="/admin/ppl" class="btn btn-light btn-sm">
            <i class="ti ti-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-4">
            <h6 class="fw-bold">Format Excel</h6>
            <p class="mb-2">Gunakan format paling sederhana:</p>
            <table class="table table-sm table-bordered w-auto">
                <thead class="table-light">
                    <tr>
                        <th>nama</th>
                        <th>nip</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Penyuluh</td>
                        <td>1xxxxxxxxxxxxxx09</td>
                    </tr>
                </tbody>
            </table>

            <ul class="text-muted small mb-0">
                <li>Header harus persis: <code>nama</code> dan <code>nip</code></li>
                <li>Email akan otomatis dibuat: <code>nama@bpp-bogorkab.web.id</code></li>
                <li>No. WA default: <code>08123456789</code></li>
                <li>Password default semua PPL: <code>bogor123</code></li>
                <li>Wilayah & BPP diatur belakangan oleh admin</li>
            </ul>
            <a href="/admin/ppl/template" class="btn btn-sm btn-outline-primary">
                <i class="ti ti-download me-1"></i> Download Template
            </a>
        </div>

        <form id="form-import" action="/admin/ppl/import" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="ppl">

            <div class="upload-box mb-3">
                <i class="ti ti-file-upload fs-1 text-primary mb-2"></i>
                <p class="mb-2">Pilih file Excel (.xlsx / .csv)</p>
                <input type="file"
                    name="file"
                    class="form-control"
                    accept=".xlsx,.csv"
                    required>
            </div>

            <div class="d-flex justify-content-end">
                <button type="submit" class="btn btn-warning">
                    <i class="ti ti-upload me-1"></i> Import Sekarang
                </button>
            </div>
        </form>

    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('form-import').addEventListener('submit', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Konfirmasi Import',
        text: 'Yakin ingin mengimpor data PPL dari file ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Import!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang mengimpor data, mohon tunggu.',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            e.target.submit();
        }
    });
});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: @json(session('success')),
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: @json(session('error')),
});
</script>
@endif
@endsection
