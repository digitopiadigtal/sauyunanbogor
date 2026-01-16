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
        <h5 class="mb-0 text-white">
            Import Anggota Poktan: {{ $poktan->nama_poktan }}
        </h5>
        <small class="text-white-50">
            Desa {{ $poktan->desa->nama_desa ?? '-' }}
        </small>
    </div>

    <div class="card-body">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST"
              action="{{ route('ppl.poktan.anggota.import.process', $poktan->id) }}"
              enctype="multipart/form-data">
            @csrf

            <div class="mb-3">

                {{-- LABEL + TEMPLATE --}}
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <label class="form-label fw-semibold mb-0">
                        File CSV Anggota (SIMLUHTAN)
                    </label>

                    <a href="{{ route('ppl.poktan.anggota.template', $poktan->id) }}"
                    class="btn btn-outline-primary btn-sm">
                        ⬇ Template Anggota
                    </a>
                </div>

                {{-- FILE INPUT --}}
                <input type="file"
                    name="file"
                    class="form-control"
                    accept=".csv"
                    required>

                {{-- HINT --}}
                <small class="text-muted">
                    Gunakan file export SIMLUHTAN (delimiter <code>;</code>)
                </small>

            </div>


            <div class="d-flex gap-2">
                <a href="{{ route('ppl.poktan.anggota', $poktan->id) }}"
                   class="btn btn-secondary">
                    Batal
                </a>

                <button type="submit" class="btn btn-info">
                    Import Sekarang
                </button>
            </div>
        </form>

    </div>
</div>
@endsection
