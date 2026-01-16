@extends('layouts.main')

@section('content')
    <section class="counts section-bg">
        <div class="section-title" data-aos="fade-up">
            <h2>Gallery</h2>
        </div>
        <div class="container">
            <div class="row">
                @foreach ($galerrys as $gallery)
                    <div class="col-lg-3" data-aos="fade-up" data-aos-delay="{{ 100 * ($loop->index) }}">
                        <picture>
                            <img src="{{ asset('storage/' . $gallery->gambar) }}" class="img-fluid img-thumbnail"
                                alt="Gallery" style="width: 300px; height: 200px; object-fit: cover;">
                            <p>{{ $gallery->keterangan }}</p>
                        </picture>
                    </div>
                @endforeach
            </div>
            <div class="paginate my-3" style="text-align: center" data-aos="fade-up" data-aos-delay="{{ count($galerrys) * 100 + 100 }}">
                {{ $galerrys->links() }}
            </div>
        </div>
    </section>
@endsection