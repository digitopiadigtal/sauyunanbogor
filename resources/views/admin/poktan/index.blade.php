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
        <h5 class="mb-0 text-white">Data Kelompok Tani</h5>
    </div>

    <div class="card-body">
        <form method="GET" class="d-flex align-items-center gap-2 mb-3">
            <input type="text"
                name="q"
                value="{{ request('q') }}"
                class="form-control form-control-sm"
                placeholder="Cari nama poktan..."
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

            <a href="/admin/poktan" class="btn btn-sm btn-secondary">
                Reset
            </a>

            <div class="ms-auto">
                <a href="/admin/poktan/import" class="btn btn-warning btn-sm shadow-sm">
                    <i class="ti ti-upload me-1"></i> Import Poktan
                </a>
            </div>
        </form>

        @php
            function sortLink($label, $field, $sort, $dir) {
                $newDir = ($sort === $field && $dir === 'asc') ? 'desc' : 'asc';
                $icon = '';
                if ($sort === $field) {
                    $icon = $dir === 'asc' ? ' ▲' : ' ▼';
                }

                return '<a href="'.request()->fullUrlWithQuery([
                    'sort' => $field,
                    'dir'  => $newDir,
                ]).'" class="text-decoration-none">'.$label.$icon.'</a>';
            }
        @endphp

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="50">No</th>
                    <th>{!! sortLink('Nama Poktan', 'nama_poktan', $sortKey, $dir) !!}</th>
                    <th>{!! sortLink('ID Poktan', 'id_poktan', $sortKey, $dir) !!}</th>
                    <th>{!! sortLink('Desa', 'desa', $sortKey, $dir) !!}</th>
                    <th>{!! sortLink('Kecamatan', 'kecamatan', $sortKey, $dir) !!}</th>
                    <th>{!! sortLink('BPP', 'bpp', $sortKey, $dir) !!}</th>
                    <th>{!! sortLink('Jumlah Anggota', 'jumlah_anggota', $sortKey, $dir) !!}</th>
                    <th>Ketua</th>
                </tr>
            </thead>
            <tbody>
                @forelse($poktans as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <a href="/admin/poktan/{{ $p->id }}/anggota" class="text-decoration-none">
                                {{ $p->nama_poktan }}
                            </a>
                        </td>
                        <td>{{ $p->id_poktan ?? '-' }}</td>
                        <td>{{ $p->desa->nama_desa ?? '-' }}</td>
                        <td>{{ $p->desa->kecamatan->nama_kecamatan ?? '-' }}</td>
                        <td>{{ $p->desa->kecamatan->bpp->nama_bpp ?? '-' }}</td>
                        <td class="text-center">{{ $p->jumlah_anggota }}</td>
                        <td>{{ $p->nama_ketua ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada data kelompok tani.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3 d-flex justify-content-end">
            {{ $poktans->links() }}
        </div>

    </div>
</div>
@endsection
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
            }, 350);
        });
    }
});
</script>
