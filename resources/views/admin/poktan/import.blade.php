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
        <h5 class="mb-0 text-white">Import Data Kelompok Tani</h5>
        <a href="/admin/poktan" class="btn btn-light btn-sm">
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
            <h6 class="fw-bold">Format CSV</h6>
            <p class="mb-2">Gunakan format berikut:</p>
            <table class="table table-sm table-bordered w-auto">
                <thead class="table-light">
                    <tr>
                        <th>desa</th>
                        <th>kecamatan</th>
                        <th>nama_poktan</th>
                        <th>id_poktan</th>
                        <th>jumlah_anggota</th>
                        <th>nama_ketua</th>
                        <th>alamat_sekretariat</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>BANTARJATI</td>
                        <td>KLAPANUNGGAL</td>
                        <td>TEGAL ACENG</td>
                        <td>5087475</td>
                        <td>11</td>
                        <td>MUHAMAD UNAN</td>
                        <td>Desa Bantarjati</td>
                    </tr>
                </tbody>
            </table>

            <ul class="text-muted small mb-0">
                <li>Header harus persis seperti di atas.</li>
                <li>Kolom <code>desa</code> harus sama dengan nama desa di database.</li>
                <li>Jika desa tidak ditemukan, baris akan dilewati.</li>
                <li>Jika poktan dengan nama sama di desa yang sama sudah ada, akan dianggap duplikat.</li>
                <li>Delimiter boleh <code>;</code> atau <code>,</code>.</li>
            </ul>

            <a href="/admin/poktan/template" class="btn btn-sm btn-outline-primary mt-2">
                <i class="ti ti-download me-1"></i> Download Template
            </a>
        </div>

        <form id="form-import" action="/admin/poktan/import" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="poktan">

            <div class="upload-box mb-3">
                <i class="ti ti-file-upload fs-1 text-primary mb-2"></i>
                <p class="mb-2">Pilih file CSV (.csv)</p>
                <input type="file"
                    name="file"
                    class="form-control"
                    accept=".csv"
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
        text: 'Yakin ingin mengimpor data Kelompok Tani dari file ini?',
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
