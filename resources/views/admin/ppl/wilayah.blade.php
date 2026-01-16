@extends('admin.layouts.main')

@section('content')
<div class="card">
    <div class="card-header bg-warning">
        <h5 class="mb-0">Atur Wilayah Kerja PPL</h5>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3">
            <strong>Nama Penyuluh:</strong> {{ $ppl->name }} <br>
            <strong>Email:</strong> {{ $ppl->email }} <br>
            <strong>NIP:</strong> {{ $ppl->nip ?? '-' }} <br>
            <strong>No. WhatsApp:</strong> {{ $ppl->no_wa ?? '-' }}
        </div>

        <form action="/admin/ppl/{{ $ppl->id }}/wilayah" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">BPP</label>
                <select id="bpp" class="form-select">
                    <option value="">-- Pilih BPP --</option>
                    @foreach($bpps as $bpp)
                        <option value="{{ $bpp->id }}">{{ $bpp->nama_bpp }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Kecamatan</label>
                <select id="kecamatan" class="form-select" disabled>
                    <option value="">-- Pilih Kecamatan --</option>
                </select>
            </div>

            <div class="row" id="desa-wrapper"></div>

            <div class="mt-3">
                <a href="/admin/ppl" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-warning">Simpan Wilayah</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('additional-js')
<script>
const bppSelect = document.getElementById('bpp');
const kecamatanSelect = document.getElementById('kecamatan');
const desaWrapper = document.getElementById('desa-wrapper');

bppSelect.addEventListener('change', function () {
    let bppId = this.value;

    kecamatanSelect.innerHTML = '<option value="">Loading...</option>';
    kecamatanSelect.disabled = true;
    desaWrapper.innerHTML = '';

    if (!bppId) {
        kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
        return;
    }

    fetch(`/admin/ajax/kecamatan/${bppId}`)
        .then(r => r.json())
        .then(data => {
            kecamatanSelect.innerHTML = '<option value="">-- Pilih Kecamatan --</option>';
            data.forEach(k => {
                kecamatanSelect.innerHTML += `<option value="${k.id}">${k.nama_kecamatan}</option>`;
            });
            kecamatanSelect.disabled = false;
        });
});

kecamatanSelect.addEventListener('change', function () {
    let kecamatanId = this.value;

    if (!kecamatanId) return;

    fetch(`/admin/ajax/desa/${kecamatanId}?ppl={{ $ppl->id }}`)
        .then(r => r.json())
        .then(data => {
            const block = document.createElement('div');
            block.className = 'mb-3';

            let html = `<h6 class="fw-bold mt-3">${this.options[this.selectedIndex].text}</h6><div class="row">`;

            data.forEach(d => {
                html += `
                <div class="col-md-4 mb-2">
                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="desa_id[]"
                               value="${d.id}"
                               id="desa${d.id}"
                               ${d.checked ? 'checked' : ''}>
                        <label class="form-check-label" for="desa${d.id}">
                            ${d.nama_desa}
                        </label>
                    </div>
                </div>`;
            });

            html += `</div>`;
            block.innerHTML = html;
            desaWrapper.appendChild(block);
        });
});
</script>
@endsection
