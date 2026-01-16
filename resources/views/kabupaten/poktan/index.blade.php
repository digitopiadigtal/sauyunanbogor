@extends('admin.layouts.main')

@section('css')
<style>
    .ppl-header {
        background: linear-gradient(135deg, #4e73df, #224abe);
        border-radius: 6px 6px 0 0;
    }

    .search-box {
        max-width: 300px;
    }

    .table thead th {
        background-color: #f8f9fc;
        font-weight: 600;
        white-space: nowrap;
    }

    .poktan-nama {
        font-weight: 600;
        color: #224abe;
    }

    .alamat {
        font-size: 0.85rem;
        color: #6c757d;
        line-height: 1.3;
    }

    .search-header {
    background: #ffffff;
    border: 2px solid rgba(255,255,255,0.6);
    color: #224abe;
    width: 260px;
    height: 34px;
    padding-left: 12px;
    font-size: 0.85rem;
    box-shadow: 0 2px 6px rgba(0,0,0,0.15);
    }

    .search-header::placeholder {
        color: #6c757d;
    }

    .search-header:focus {
        outline: none;
        border-color: #ffffff;
        box-shadow: 0 0 0 0.15rem rgba(255,255,255,0.5);
    }

</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        {{-- HEADER --}}
        <div class="card-header ppl-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-white">
                Poktan Binaan Saya
            </h5>
            <div class="position-relative">
            <input
                type="text"
                id="searchPoktan"
                class="form-control form-control-sm search-header"
                placeholder="🔍 Cari nama poktan..."
                autocomplete="off"
            >
        </div>

        </div>

        {{-- BODY --}}
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered align-middle" id="poktanTable">
                    <thead class="text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Poktan</th>
                            <th>ID</th>
                            <th>Anggota</th>
                            <th>Desa</th>
                            <th>Ketua</th>
                            <th>Alamat Sekretariat</th>
                            <th width="110">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($poktans as $i => $p)
                        <tr>
                            <td class="text-center">{{ $i + 1 }}</td>

                            <td class="poktan-nama">
                                {{ $p->nama_poktan }}
                            </td>

                            <td class="text-center">
                                {{ $p->id_poktan ?? '-' }}
                            </td>

                            <td class="text-center">
                                <span class="badge bg-light text-dark">
                                    {{ $p->jumlah_anggota ?? 0 }}
                                </span>
                            </td>

                            <td>{{ $p->desa->nama_desa ?? '-' }}</td>

                            <td>{{ $p->nama_ketua ?? '-' }}</td>

                            <td class="alamat">
                                {{ $p->alamat_sekretariat ?? '-' }}
                            </td>

                            <td class="text-center">
                                <a href="/kabupaten/poktan/{{ $p->id }}/anggota"
                                   class="btn btn-sm btn-primary">
                                    Anggota
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Tidak ada data poktan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @if(method_exists($poktans, 'links'))
                    <div class="mt-4 d-flex justify-content-between align-items-center">
                        {{-- Tombol Kembali --}}
                        <a href="{{ url()->previous() }}"
                        class="btn btn-sm btn-outline-primary">
                            ← Kembali
                        </a>

                        {{-- Pagination --}}
                        <div>
                            {{ $poktans->links() }}
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
document.getElementById('searchPoktan').addEventListener('keyup', function () {
    let keyword = this.value.toLowerCase();
    let rows = document.querySelectorAll('#poktanTable tbody tr');

    rows.forEach(row => {
        let nama = row.querySelector('.poktan-nama')?.innerText.toLowerCase() || '';
        row.style.display = nama.includes(keyword) ? '' : 'none';
    });
});
</script>
@endsection
