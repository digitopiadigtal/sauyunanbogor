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
        <h5 class="mb-0 text-white">Data Penyuluh (PPL)</h5>
    </div>

    <div class="card-body">
        <form method="GET" class="d-flex align-items-center gap-2 mb-3">
            <input type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control form-control-sm"
                placeholder="Cari nama PPL..."
                style="max-width: 220px;">

            <select name="bpp"
                    class="form-select form-select-sm"
                    style="max-width: 220px;"
                    onchange="this.form.submit()">
                <option value="">Semua BPP</option>
                @foreach($bpps as $bpp)
                    <option value="{{ $bpp->id }}" @selected(request('bpp') == $bpp->id)>
                        {{ $bpp->nama_bpp }}
                    </option>
                @endforeach
            </select>

            <a href="/admin/ppl" class="btn btn-sm btn-secondary">
                Reset
            </a>

            <div class="ms-auto">
                <a href="/admin/ppl/import" class="btn btn-warning btn-sm shadow-sm">
                    <i class="ti ti-upload me-1"></i> Import PPL
                </a>
            </div>
        </form>


        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>NIP</th>
                    <th>Email</th>
                    <th>No. WA</th>
                    <th>Wilayah Kerja</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ppls as $ppl)
                    <tr>
                        <td>{{ $ppl->name }}</td>
                        <td>{{ $ppl->nip ?? '-' }}</td>
                        <td>{{ $ppl->email }}</td>
                        <td>{{ $ppl->no_wa ?? '-' }}</td>
                        <td>
                            @if($ppl->desas && $ppl->desas->count())
                                <ul class="mb-0 ps-3">
                                    @foreach($ppl->desas as $d)
                                        <li>
                                            {{ $d->nama_desa }}
                                            <small class="text-muted">
                                                ({{ $d->kecamatan->nama_kecamatan ?? '-' }})
                                            </small>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>
                        <td>
                            <a href="/admin/ppl/{{ $ppl->id }}" class="btn btn-sm btn-primary">
                                Detail
                            </a>
                            <a href="/admin/ppl/{{ $ppl->id }}/wilayah" class="btn btn-sm btn-warning">
                                Atur Wilayah
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada data penyuluh.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
<div class="d-flex justify-content-end mt-3">
    {{ $ppls->links() }}
</div>
    </div>
</div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: @json(session('success')),
});
</script>
@endif

@if(session('error'))
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: @json(session('error')),
});
</script>
@endif

<script>
document.addEventListener('DOMContentLoaded', function () {
    let searchTimer = null;
    const searchInput = document.querySelector('input[name="q"]');
    const form = searchInput?.closest('form');

    if (searchInput && form) {
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                form.submit();
            }, 450);
        });
    }
});
</script>


