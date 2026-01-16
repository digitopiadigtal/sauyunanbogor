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
    <h5 class="mb-0 text-white">
        Ringkasan Poktan – {{ $bpp->nama_bpp }}
    </h5>
</div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kecamatan</th>
                    <th>Jumlah Poktan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kecamatans as $i => $kec)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $kec->nama_kecamatan }}</td>
                    <td>{{ $kec->jumlah_poktan }}</td>
                    <td>
                        <a href="/kabupaten/bpp/{{ $bpp->id }}/kecamatan/{{ $kec->id }}"
                           class="btn btn-sm btn-outline-primary">
                            Lihat Poktan
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
