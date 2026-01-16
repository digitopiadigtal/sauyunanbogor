@extends('admin.layouts.main')

@section('css')
<style>
    .ppl-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 6px 6px 0 0;
    }

    .table-sm td, .table-sm th {
        font-size: 13px;
        vertical-align: middle;
    }

    .badge-komoditas {
        font-size: 12px;
        margin-bottom: 3px;
        display: inline-block;
    }
</style>
@endsection

@section('content')
<div class="card">

    {{-- HEADER --}}
    <div class="card-header ppl-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-white">
                Anggota Poktan: {{ $poktan->nama_poktan }}
            </h5>
            <small class="text-white-50">
                Desa {{ $poktan->desa->nama_desa ?? '-' }}
            </small>
        </div>

        @php
            $isPpl = auth()->user()->role === 'ppl';
        @endphp

        <a href="{{ $isPpl
                ? route('ppl.poktan.anggota.import', $poktan->id)
                : route('admin.poktan.anggota.import', $poktan->id)
            }}"
           class="btn btn-warning btn-sm">
            + Import Anggota
        </a>
    </div>

    {{-- BODY --}}
    <div class="card-body">

        {{-- FLASH MESSAGE --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-sm">
                <thead class="table-light text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>JK</th>
                        <th>Status</th>

                        <th>Komoditas 1</th>
                        <th>Volume 1</th>

                        <th>Komoditas 2</th>
                        <th>Volume 2</th>

                        <th>Komoditas 3</th>
                        <th>Volume 3</th>

                        <th>Komoditas Lainnya</th>

                        <th>Luas Usaha (Ha)</th>
                        <th>Luas Milik (Ha)</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($petanis as $i => $petani)
                    <tr>
                        <td class="text-center">
                            {{ $petanis->firstItem() + $i }}
                        </td>

                        <td>{{ $petani->nama }}</td>
                        <td>{{ $petani->nik }}</td>

                        <td class="text-center">
                            {{ $petani->jenis_kelamin ?? '-' }}
                        </td>

                        <td class="text-center">
                            {{ $petani->pivot->status_keanggotaan ?? '-' }}
                        </td>

                        <td>{{ $petani->pivot->komoditas_1 ?? '-' }}</td>
                        <td class="text-end">{{ $petani->pivot->volume_1 ?? 0 }}</td>

                        <td>{{ $petani->pivot->komoditas_2 ?? '-' }}</td>
                        <td class="text-end">{{ $petani->pivot->volume_2 ?? 0 }}</td>

                        <td>{{ $petani->pivot->komoditas_3 ?? '-' }}</td>
                        <td class="text-end">{{ $petani->pivot->volume_3 ?? 0 }}</td>

                        <td>{{ $petani->pivot->komoditas_lainnya ?? '-' }}</td>

                        <td class="text-end">
                            {{ number_format($petani->pivot->total_luas_usaha ?? 0, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($petani->pivot->total_luas_milik ?? 0, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="text-center text-muted">
                            Belum ada anggota di poktan ini.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>


        {{-- PAGINATION --}}
        <div class="mt-3">
            {{ $petanis->links() }}
        </div>

        {{-- FOOTER --}}
        <div class="mt-3">
            <a href="{{ route('ppl.poktan') }}" class="btn btn-secondary btn-sm">
                ← Kembali ke Data Poktan
            </a>
        </div>

    </div>
</div>
@endsection
