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
</style>
@endsection

@section('content')
<div class="card">
    <div class="card-header ppl-header">
        <h5 class="mb-0 text-white">Import Data Poktan (Wilayah Binaan)</h5>
    </div>

    <div class="card-body">

        {{-- INFO / PANDUAN --}}
        <div class="upload-box mb-4">
            <h6 class="fw-bold mb-2">📌 Panduan Upload Data Poktan</h6>
            <ul class="text-muted small mb-0">
                <li>Data Poktan hanya boleh untuk <strong>Desa Binaan Anda</strong></li>
                <li>Download data dari <strong>SIMLUHTAN</strong></li>
                <li>Copy & sesuaikan ke template sistem</li>
                <li>Upload file <strong>CSV</strong> (delimiter titik koma <code>;</code>)</li>
            </ul>
        </div>

        {{-- FORM --}}
        <form method="POST"
              action="{{ route('ppl.poktan.import.process') }}"
              enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="type" value="poktan">

            {{-- PILIH DESA --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">
                    Desa Binaan <span class="text-danger">*</span>
                </label>
                <select name="desa_id" class="form-control" required>
                    <option value="">-- Pilih Desa --</option>
                    @foreach($desas as $desa)
                        <option value="{{ $desa->id }}">
                            {{ $desa->nama_desa }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Data Poktan akan dikaitkan ke desa yang dipilih.
                </small>
            </div>

            {{-- FILE --}}
            <div class="mb-4">
                <label class="form-label fw-semibold">
                    File CSV Poktan <span class="text-danger">*</span>
                </label>
                <input type="file"
                       name="file"
                       class="form-control"
                       accept=".csv"
                       required>

                <small class="text-muted">
                    Format kolom:
                    <br>
                    <code>
                        nama_poktan;id_poktan;jumlah_anggota;nama_ketua;alamat_sekretariat
                    </code>
                </small>
            </div>

            {{-- ACTION --}}
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-info">
                    Import Data Poktan
                </button>

                <a href="{{ route('ppl.poktan') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>
@endsection
