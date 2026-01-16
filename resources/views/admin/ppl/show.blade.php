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
    <div class="card">
        <div class="card-header ppl-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-white">Detail Penyuluh</h5>
    </div>

    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-3">Nama</div>
            <div class="col-md-9"><strong>{{ $ppl->name }}</strong></div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">Email</div>
            <div class="col-md-9">{{ $ppl->email }}</div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">NIP</div>
            <div class="col-md-9">
                {{ $ppl->nip ?? '-' }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">No. WhatsApp</div>
            <div class="col-md-9">
                {{ $ppl->no_wa ?? '-' }}
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">Role</div>
            <div class="col-md-9">
                <span class="badge bg-secondary">{{ strtoupper($ppl->role) }}</span>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">Wilayah Kerja</div>
            <div class="col-md-9">
                @forelse($ppl->desas as $d)
                    <span class="badge bg-primary">
                        {{ $d->nama_desa }} ({{ $d->kecamatan->nama_kecamatan ?? '-' }})
                    </span>
                @empty
                    <span class="text-muted">Belum ada wilayah kerja</span>
                @endforelse
            </div>
        </div>


        <a href="/admin/ppl" class="btn btn-secondary">Kembali</a>
        <a href="/admin/ppl/{{ $ppl->id }}/wilayah" class="btn btn-warning">Atur Wilayah</a>
    </div>
</div>
@endsection
