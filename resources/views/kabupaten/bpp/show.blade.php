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
    <div class="card-header">
        <h5 class="mb-0">Wilayah BPP: {{ $bpp->nama_bpp }}</h5>
    </div>
    <div class="card-body">
        @foreach($bpp->kecamatans as $kec)
            <div class="mb-3">
                <strong>{{ $kec->nama_kecamatan }}</strong>
                <ul>
                    @foreach($kec->desas as $desa)
                        @foreach($desa->kelompokTani as $poktan)
                            <li>
                                <a href="/kabupaten/poktan/{{ $poktan->id }}/anggota">
                                    {{ $poktan->nama_poktan }}
                                </a>
                            </li>
                        @endforeach
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>
@endsection
