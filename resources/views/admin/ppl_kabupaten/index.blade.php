@extends('admin.layouts.main')

@section('content')
<div class="card">
    <div class="card-header bg-primary d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-white">Data PPL Kabupaten</h5>
    </div>

    <div class="card-body">
        <div class="d-flex justify-content-end mb-3">
            <a href="/admin/ppl-kabupaten/create" class="btn btn-warning btn-sm shadow-sm">
                <i class="ti ti-plus me-1"></i> Tambah PPL Kabupaten
            </a>
        </div>
        <p class="text-muted">
            PPL Kabupaten adalah penyuluh yang memegang wilayah tingkat BPP.
        </p>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIP</th>
                    <th>BPP</th>
                    <th width="140">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ppls as $ppl)
                    <tr>
                        <td>{{ $ppl->name }}</td>

                        <td>
                            <span class="text-muted">
                                {{ $ppl->email ?? '-' }}
                            </span>
                        </td>

                        <td>{{ $ppl->nip ?? '-' }}</td>

                        <td>
                            @if($ppl->bpps->count())
                                <ul class="mb-0 ps-3">
                                    @foreach($ppl->bpps as $bpp)
                                        <li>{{ $bpp->nama_bpp }}</li>
                                    @endforeach
                                </ul>
                            @else
                                -
                            @endif
                        </td>

                        <td class="d-flex gap-1">
                            <a href="/admin/ppl-kabupaten/{{ $ppl->id }}/edit"
                            class="btn btn-sm btn-primary">
                                Edit
                            </a>

                            <form action="/admin/ppl-kabupaten/{{ $ppl->id }}"
                                method="POST"
                                class="form-hapus">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada PPL Kabupaten.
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
@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.querySelectorAll('.form-hapus').forEach(form => {
    form.addEventListener('submit', function(e){
        e.preventDefault();

        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data PPL Kabupaten ini akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>

@if(session('success'))
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: @json(session('success')),
        });
    </script>
@endif

@endsection


