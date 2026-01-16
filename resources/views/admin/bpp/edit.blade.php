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
        <h5 class="mb-0 text-white">Edit BPP</h5>
    </div>

    <div class="card-body">
        <form method="POST" action="/admin/bpp/{{ $bpp->id }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama BPP</label>
                <input type="text" name="nama_bpp" class="form-control" value="{{ $bpp->nama_bpp }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="3">{{ $bpp->alamat }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Korluh</label>
                <select name="korluh_id" class="form-select">
                    <option value="">- Pilih Korluh -</option>
                    @foreach($korluhCandidates as $ppl)
                        <option value="{{ $ppl->id }}" @selected($bpp->korluh_id == $ppl->id)>
                            {{ $ppl->name }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Hanya PPL yang berada di wilayah BPP ini yang bisa dipilih.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Wilayah Kecamatan</label>

                <div class="row">
                    @foreach($kecamatans as $kec)
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="kecamatans[]"
                                    value="{{ $kec->id }}"
                                    id="kec-{{ $kec->id }}"
                                    @checked($kec->bpp_id == $bpp->id)
                                >
                                <label class="form-check-label" for="kec-{{ $kec->id }}">
                                    {{ $kec->nama_kecamatan }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>

                <small class="text-muted">
                    Kecamatan yang dicentang akan menjadi wilayah binaan BPP ini.
                    Desa akan otomatis ikut berdasarkan kecamatan.
                </small>
            </div>


            <div class="d-flex justify-content-end gap-2">
                <a href="/admin/bpp" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
