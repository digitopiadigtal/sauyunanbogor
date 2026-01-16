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
        <h5 class="mb-0 text-white">Data BPP</h5>
        <a href="/admin/bpp/create" class="btn btn-light btn-sm">
            <i class="ti ti-plus"></i> Tambah BPP
        </a>
    </div>

    <div class="card-body">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama BPP</th>
                    <th>Alamat</th>
                    <th>Jumlah Kecamatan</th>
                    <th>Korluh</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bpps as $bpp)
                    <tr>
                        <td>{{ $bpp->nama_bpp }}</td>
                        <td>{{ $bpp->alamat ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary">
                                {{ $bpp->kecamatans->count() }}
                            </span>
                        </td>
                        <td>
                            {{ optional($bpp->korluh)->name ?? '-' }}
                        </td>
                        <td>
                            <a href="/admin/bpp/{{ $bpp->id }}/edit" class="btn btn-sm btn-warning">
                                Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada data BPP.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
