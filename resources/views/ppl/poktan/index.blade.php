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
        padding: 30px;
        background: #f8f9fc;
    }

    .upload-box h6 {
        font-weight: 600;
    }

    .upload-box ul {
        padding-left: 18px;
        margin-bottom: 0;
    }
</style>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-header ppl-header">
        <h5 class="mb-0 text-white">Data Poktan Wilayah Binaan</h5>
    </div>

    <div class="card-body">

        {{-- INFO UPLOAD --}}
        <div class="upload-box mb-4">
            <h6>📌 Panduan Upload Data Poktan</h6>
            <ul class="text-muted small">
                <li>Download data Poktan dari <strong>SIMLUHTAN</strong></li>
                <li>Copy / sesuaikan ke template sistem ini</li>
                <li>Upload menggunakan file <strong>CSV (;) / Excel yang disimpan CSV</strong></li>
            </ul>

            <div class="mt-3 d-flex gap-2">
                <a href="{{ route('ppl.poktan.template') }}"
                   class="btn btn-sm btn-outline-primary">
                    ⬇ Download Template
                </a>

                <a href="{{ route('ppl.poktan.import') }}"
                   class="btn btn-sm btn-primary">
                    ⬆ Upload Data Poktan
                </a>
            </div>
        </div>

        {{-- FILTER --}}
        <form method="GET" class="row mb-3 g-2">
            <div class="col-md-5">
                <input type="text"
                       name="q"
                       value="{{ request('q') }}"
                       class="form-control form-control-sm"
                       placeholder="🔍 Cari nama poktan...">
            </div>

            <div class="col-md-4">
                <select name="desa_id"
                        class="form-select form-select-sm"
                        onchange="this.form.submit()">
                    <option value="">Semua Desa</option>
                    @foreach($desas as $desa)
                        <option value="{{ $desa->id }}"
                            @selected(request('desa_id') == $desa->id)>
                            {{ $desa->nama_desa }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <a href="{{ route('ppl.poktan') }}"
                   class="btn btn-sm btn-secondary w-100">
                    Reset Filter
                </a>
            </div>
        </form>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Poktan</th>
                        <th>Desa</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($poktans as $i => $poktan)
                        <tr>
                            <td>{{ $poktans->firstItem() + $i }}</td>
                            <td>{{ $poktan->nama_poktan }}</td>
                            <td>{{ $poktan->desa->nama_desa ?? '-' }}</td>
                            <td>
                                <a href="{{ route('ppl.poktan.anggota', $poktan->id) }}"
                                   class="btn btn-sm btn-info">
                                    Anggota
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                Belum ada data poktan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        <div class="mt-3 d-flex justify-content-end">
            {{ $poktans->links() }}
        </div>

    </div>
</div>
@endsection
