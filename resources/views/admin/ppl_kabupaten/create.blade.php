@extends('admin.layouts.main')

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        <h5 class="mb-0 text-white">Tetapkan PPL Kabupaten</h5>
    </div>

    <div class="card-body">
        <form id="form-ppl-kab" action="/admin/ppl-kabupaten" method="POST">
        @csrf

            <div class="mb-4">
                <label class="form-label fw-bold">Pilih PPL</label>
                <select name="user_id" id="ppl-select" class="form-select" required>
                    <option value="">-- Pilih PPL --</option>
                    @foreach($ppls as $ppl)
                        <option value="{{ $ppl->id }}">
                            {{ $ppl->name }} ({{ $ppl->nip }})
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Hanya PPL reguler yang bisa dijadikan PPL Kabupaten.
                </small>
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
                                    id="bpp{{ $bpp->id }}">
                                <label class="form-check-label" for="bpp{{ $bpp->id }}">
                                    {{ $bpp->nama_bpp }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <small class="text-muted">
                    PPL Kabupaten bisa membina lebih dari satu BPP.
                </small>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="/admin/ppl-kabupaten" class="btn btn-secondary">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById('form-ppl-kab').addEventListener('submit', function(e) {
    e.preventDefault();

    Swal.fire({
        title: 'Konfirmasi',
        text: 'Yakin menetapkan PPL ini sebagai PPL Kabupaten?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Ya, Simpan',
        cancelButtonText: 'Batal'
    }).then((result) => { 
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            e.target.submit();
        }
    });
});
</script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: @json(session('success')),
});
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#ppl-select').select2({
        placeholder: 'Pilih PPL',
        width: '100%'
    });
});
</script>
@endsection
