@extends('admin.layouts.main')

@section('css')
<style>
    .ppl-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 6px 6px 0 0;
    }

    .table-wrapper {
        overflow-x: auto;
        width: 100%;
    }

    .table-wrapper table {
        min-width: 1600px;
        font-size: 12px;
        white-space: nowrap;
    }

    .table-wrapper th,
    .table-wrapper td {
        padding: 6px 8px;
        vertical-align: middle;
    }

    .table-wrapper thead th {
        background: #f8fafc;
        position: sticky;
        top: 0;
        z-index: 2;
    }
</style>
@endsection
@php
    function fmt($v) {
        if ($v === null || $v === '') return '-';
        return rtrim(rtrim(number_format((float)$v, 2, '.', ''), '0'), '.');
    }
@endphp

@section('content')
<div class="card">
    <div class="card-header ppl-header d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 text-white">Data Anggota Poktan: {{ $poktan->nama_poktan }}</h5>
            <small class="text-white-50">Desa: {{ $poktan->desa->nama_desa ?? '-' }}</small>
        </div>
    </div>

    <div class="card-body">

        <div class="d-flex align-items-center mb-3">
            <a href="/admin/poktan" class="btn btn-sm btn-secondary">
                ← Kembali
            </a>

            <div class="ms-auto d-flex gap-2">
                <a href="/admin/poktan/{{ $poktan->id }}/anggota/template"
                class="btn btn-sm btn-outline-primary">
                    <i class="ti ti-download me-1"></i> Template
                </a>

                <a href="/admin/poktan/{{ $poktan->id }}/anggota/import"
                class="btn btn-sm btn-warning shadow-sm">
                    <i class="ti ti-upload me-1"></i> Import Anggota
                </a>
            </div>
        </div>

        <div class="table-wrapper">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Tempat/Tgl Lahir</th>
                        <th>Alamat</th>
                        <th>Jenis Kelamin</th>
                        <th>No HP</th>
                        <th>Status</th>

                        <th>Komoditas 1</th>
                        <th>Volume 1</th>
                        <th>Komoditas 2</th>
                        <th>Volume 2</th>
                        <th>Komoditas 3</th>
                        <th>Volume 3</th>
                        <th>Komoditas Lainnya</th>

                        <th>Total Luas Usaha (Ha)</th>
                        <th>Total Lahan Dimiliki (Ha)</th>
                        <th>Kategori Petani</th>
                        <th>Titik Koordinat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($petanis as $i => $p)
                        <tr>
                        <td>{{ $petanis->firstItem() + $i }}</td>

                            {{-- MASTER PETANI --}}
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->nik }}</td>
                            <td>{{ $p->tempat_tgl_lahir }}</td>
                            <td>{{ $p->alamat }}</td>
                            <td>{{ $p->jenis_kelamin }}</td>
                            <td>{{ $p->no_hp }}</td>

                            {{-- DATA PIVOT --}}
                            <td>{{ $p->pivot->status_keanggotaan ?? '-' }}</td>

                            <td>{{ $p->pivot->komoditas_1 ?? '-' }}</td>
                            <td class="text-end">{{ fmt($p->pivot->volume_1) }}</td>

                            <td>{{ $p->pivot->komoditas_2 ?? '-' }}</td>
                            <td class="text-end">{{ fmt($p->pivot->volume_2) }}</td>

                            <td>{{ $p->pivot->komoditas_3 ?? '-' }}</td>
                            <td class="text-end">{{ fmt($p->pivot->volume_3) }}</td>

                            <td>{{ $p->pivot->komoditas_lainnya ?? '-' }}</td>

                            <td class="text-end">
                                {{ number_format((float) ($p->pivot->total_luas_usaha ?? 0), 2, '.', '') }}
                            </td>
                            <td class="text-end">
                                {{ number_format((float) ($p->pivot->total_luas_milik ?? 0), 2, '.', '') }}
                            </td>

                            {{-- MASTER --}}
                            <td>{{ $p->kategori_petani }}</td>
                            <td>{{ $p->titik_koordinat }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="19" class="text-center text-muted">
                                Belum ada data anggota.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-flex justify-content-end">
            {{ $petanis->links() }}
        </div>

    </div>
</div>
@endsection
