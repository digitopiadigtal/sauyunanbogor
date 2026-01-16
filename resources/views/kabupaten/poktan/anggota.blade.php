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
    <div class="card-header ppl-header">
        <h5 class="mb-0 text-white">
            Anggota Poktan: {{ $poktan->nama_poktan }}
        </h5>
        <small class="text-white-50">
            Desa {{ $poktan->desa->nama_desa ?? '-' }},
            Kecamatan {{ $poktan->desa?->kecamatan?->nama_kecamatan ?? '-' }}
        </small>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>NIK</th>
                        <th>Jenis Kelamin</th>
                        <th>No HP</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($petanis as $i => $p)
                        <tr>
                            <td>{{ $petanis->firstItem() + $i }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>
                                @if($p->nik)
                                    {{ substr($p->nik, 0, 6) . str_repeat('*', max(0, strlen($p->nik) - 10)) . substr($p->nik, -4) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $p->jenis_kelamin ?? '-' }}</td>
                            <td>{{ $p->no_hp ?? '-' }}</td>
                            <td>{{ $p->status_keanggotaan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada anggota pada poktan ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $petanis->links() }}
        </div>
    </div>
</div>
@endsection
