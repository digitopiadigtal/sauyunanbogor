@extends('layouts.main')

@section('content')
    <section class="counts section-bg">
        <div class="container">
            <div class="row">
                <div class="col-lg-10 mx-auto" data-aos="fade-up">
                    <div class="row">
                        <div class="col-md-12 mb-5">
                            <div class="card p-3">
                                <div class="card-body">
                                    <p data-aos="fade-right">
                                        <a href="/pengumuman">Pengumuman</a> >> <a
                                            href="{{ $pengumuman->slug }}">{{ $pengumuman->judul }}</a>
                                    </p>

                                    <h1 class="mb-3" data-aos="fade-up" data-aos-delay="100">{{ $pengumuman->judul }}</h1>

                                    <div class="news-date mb-4" data-aos="fade-up" data-aos-delay="200">
                                        <span class="mr-3"> <i class="bi bi-stopwatch-fill"></i>
                                            {{ $pengumuman->created_at->diffForHumans() }}</span> |
                                        <span class="mr-3"><i class="bi bi-person-circle">
                                                {{ $pengumuman->user->name }}</i></span> |
                                        <span><i class="bi bi-fire">Dibaca {{ $pengumuman->views }} Kali</i></span>
                                    </div>

                                    <p data-aos="fade-up" data-aos-delay="300">{!! $pengumuman->isi_pengumuman !!}</p>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection