@extends('admin.layouts.main')

@section('content')
<div class="row">
    <div class="col-lg-12 d-flex align-items-strech">
      <div class="card w-100">
        <div class="card-header bg-info">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="card-title fw-semibold text-white">Profil Penyuluh</h5>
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
                <div class="col-lg-4">
                    <div class="card">
                        <img src="{{ asset('storage/'. $profil->foto) }}" alt="Foto Profil" class="rounded img-preview py-3" id="preview">
                    </div>
                </div>
                <div class="col-lg-8">
                    <form method="POST" action="/ppl/profil" enctype="multipart/form-data">
                        @method('put')
                        @csrf

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto Profil <span style="color: red">*</span></label><br>
                            <input type="file" class="form-control" name="foto" id="foto" onchange="previewImage()">
                            @error('foto')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Penyuluh <span style="color: red">*</span></label>
                                <input type="text" class="form-control" name="name" id="name" value="{{ old('name', $profil->name) }}">
                                @error('name')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label">NIP</label>
                                <input type="text" class="form-control" name="nip"
                                    value="{{ old('nip', $profil->nip) }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No. WhatsApp</label>
                                <input type="text" class="form-control" name="no_wa"
                                    value="{{ old('no_wa', $profil->no_wa) }}">
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email <span style="color: red">*</span></label>
                                <input type="text" class="form-control" name="email" id="email" value="{{ old('email', $profil->email) }}">
                                @error('email')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>


                        <button type="submit" class="btn btn-info m-1 float-end">Update</button>
                   </form>
                </div>
            </div>

        </div>
      </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-lg-12 d-flex align-items-strech">
        <div class="card w-100">
            <div class="card-header bg-secondary">
                <div class="row align-items-center">
                    <div class="col-6">
                        <h5 class="card-title fw-semibold text-white">Wilayah Kerja Saya</h5>
                    </div>
                </div>
            </div>

            <div class="card-body">
                {{-- PPL DESA --}}
                @if(auth()->user()->isPplDesa())
                    @if($wilayahs->count())
                        @php
                            $grouped = $wilayahs->groupBy(fn($d) => $d->kecamatan->nama_kecamatan ?? '-');
                        @endphp

                        @foreach($grouped as $namaKec => $desas)
                            <div class="mb-3">
                                <strong class="d-block mb-1">
                                    {{ $namaKec }}
                                    <small class="text-muted">
                                        ({{ $desas->first()->kecamatan->bpp->nama_bpp ?? '-' }})
                                    </small>
                                </strong>

                                <ul class="list-group">
                                    @foreach($desas as $desa)
                                        <li class="list-group-item py-1">
                                            {{ $desa->nama_desa }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-warning mb-0">
                            Belum ada wilayah kerja yang ditetapkan oleh admin.
                        </div>
                    @endif
                @endif

                {{-- PPL KABUPATEN --}}
                @if(auth()->user()->isPplKabupaten())
                    @if($bpps->count())
                        <ul class="list-group">
                            @foreach($bpps as $bpp)
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $bpp->nama_bpp }}
                                    <span class="badge bg-info">BPP Binaan</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="alert alert-warning mb-0">
                            Belum ada BPP binaan yang ditetapkan oleh admin.
                        </div>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-12 d-flex align-items-strech">
      <div class="card w-100">
        <div class="card-header bg-info">
            <div class="row align-items-center">
                <div class="col-6">
                    <h5 class="card-title fw-semibold text-white">Perbarui Password</h5>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">
                    <form method="POST" action="/ppl/profil/password">
                        @method('put')
                        @csrf

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Masukkan Password Lama <span style="color: red">*</span></label>
                            <input type="password" class="form-control" name="current_password" id="current_password">
                            @error('current_password')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="passwordNew" class="form-label">Masukkan Password Baru <span style="color: red">*</span></label>
                            <input type="password" class="form-control" name="passwordNew" id="passwordNew">
                            @error('passwordNew')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="confirmPassword" class="form-label">Konfirmasi Password <span style="color: red">*</span></label>
                            <input type="password" class="form-control" name="confirmPassword" id="confirmPassword">
                            @error('confirmPassword')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-info m-1 float-end">Update</button>
                   </form>
                </div>
            </div>
        </div>
      </div>
    </div>
</div>

<script>
    function previewImage(){
        var preview     = document.getElementById('preview');
        var fileInput   = document.getElementById('foto');
        var file        = fileInput.files[0];
        var reader      = new FileReader();

        reader.onload = function(e){
            preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
    }
</script>
@endsection
