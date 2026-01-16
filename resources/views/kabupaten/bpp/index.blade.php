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
@section('content')
<div class="card">
    <div class="card-header ppl-header">
        <h5 class="mb-0 text-white">BPP Binaan Saya</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama BPP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bpps as $i => $bpp)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $bpp->nama_bpp }}</td>
                        <td>
                            <a href="/kabupaten/bpp/{{ $bpp->id }}/ringkasan" class="btn btn-sm btn-primary">
                                Lihat
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-muted">
                            Belum ada BPP binaan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
