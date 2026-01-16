@extends('admin.layouts.main')

@section('content')

  
<div class="row">
    <div class="col-lg-12 d-flex align-items-strech">
      <div class="card w-100">
        <div class="card-header bg-primary">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="card-title fw-semibold text-white">Pegawai</h5>
                </div>
                <div class="col-6 text-right">
                    <a href="/data-pegawai" type="button" class="btn btn-warning float-end me-2" target="_blank">Live Preview</a>
                </div>
            </div>
        </div>
        
        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row">
                <div class="button">
                    <a href="/admin/data-pegawai/create" type="button" class="btn btn-success my-3">Tambah Pegawai</a>
                </div>

                @foreach ($perangkatDesas as $perangkat)
                  <div class="col-xl-3 my-3" data-aos="fade-up">
                    <div class="member">
                      <div class="pic"><img src="{{ asset('storage/' . $perangkat->foto) }}" class="img-fluid" alt="" style="border-radius: 5px"></div>
                      <div class="member-info my-2">
                        <h4 class="text-center">{{ $perangkat->nama }}</h4>
                        <p class="text-center">{{ $perangkat->jabatan }}</p>
                        <div class="text-center">
                            <a href="/admin/data-pegawai/{{ $perangkat->id }}/edit"
                              class="btn btn-warning">
                                Edit Data
                            </a>

                            <form id="delete-form-{{ $perangkat->id }}"
                                  action="/admin/data-pegawai/{{ $perangkat->id }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        class="btn btn-danger swal-confirm"
                                        data-form="delete-form-{{ $perangkat->id }}">
                                    Hapus
                                </button>
                          </form>
                        </div>
                      </div>
                    </div>
                  </div>
                @endforeach
              </div>
              
        </div>

      </div>
    </div>
</div>

@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.swal-confirm').forEach(button => {
        button.addEventListener('click', function () {
            const formId = this.dataset.form;
            const form = document.getElementById(formId);

            Swal.fire({
                title: 'Yakin hapus?',
                text: 'Data pegawai akan dihapus permanen',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit(); // 🔥 INI YANG SEKARANG BARU KEJALAN
                }
            });
        });
    });
});
</script>
@endpush
