@extends('admin.layouts.main')

@section('content')
<div class="card">
    <div class="card-header ppl-header">
        <h5 class="mb-0 text-white">Edit PPL Kabupaten</h5>
    </div>

    <div class="card-body">
        <form action="/admin/ppl-kabupaten/{{ $ppl->id }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="form-label fw-bold">PPL</label>
                <input type="text" class="form-control" 
                       value="{{ $ppl->name }} ({{ $ppl->nip }})" readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">BPP Binaan</label>
                <div class="row">
                    @foreach($bpps as $bpp)
                        <div class="col-md-4 mb-2">
                            <div class="form-check">
                                <input class="form-check-input"
                                    type="checkbox"
                                    name="bpp_ids[]"
                                    value="{{ $bpp->id }}"
                                    id="bpp{{ $bpp->id }}"
                                    {{ $ppl->bpps->contains($bpp->id) ? 'checked' : '' }}>
                                <label class="form-check-label" for="bpp{{ $bpp->id }}">
                                    {{ $bpp->nama_bpp }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="/admin/ppl-kabupaten" class="btn btn-secondary">Kembali</a>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>
@endsection
