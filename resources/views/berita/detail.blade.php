@extends('layouts.main')

@section('seo')
    <title>{{ $berita->judul }}</title>
    <meta name="description" content="{{ $berita->excerpt }}">
    
    {{-- Meta Tag Open Graph (Untuk Facebook, WhatsApp, dll.) --}}
    <meta property="og:title" content="{{ $berita->judul }}">
    <meta property="og:description" content="{{ $berita->excerpt }}">
    <meta property="og:image" content="{{ is_array($berita->gambar) ? asset('storage/' . $berita->gambar[0]) : asset('storage/' . $berita->gambar) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="article">
    <meta property="og:site_name" content="Website Portal BPP XI">

    {{-- Meta Tag Twitter Card (Untuk Twitter) --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $berita->judul }}">
    <meta name="twitter:description" content="{{ $berita->excerpt }}">
    <meta name="twitter:image" content="{{ is_array($berita->gambar) ? asset('storage/' . $berita->gambar[0]) : asset('storage/' . $berita->gambar) }}">

    {{-- Structured Data (Breadcrumbs) --}}
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [{
        "@type": "ListItem",
        "position": 1,
        "name": "Berita",
        "item": "{{ url('/berita') }}"
      },{
        "@type": "ListItem",
        "position": 2,
        "name": "{{ $berita->judul }}",
        "item": "{{ url()->current() }}"
      }]
    }
    </script>
@endsection

@section('content')
<section class="counts section-bg">
    <div class="container">
        <div class="row">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="row">
                    <div class="col-md-12 mb-5">
                        <div class="card">
                            <div class="card-body">
                                {{-- Breadcrumb --}}
                                <p>Berita >> <a href="/berita/{{ $berita->slug }}">{{ $berita->judul }}</a></p>
                                <h1>{{ $berita->judul }}</h1>

                                <div class="news-date mb-4">
                                    <span class="mr-3"> <i class="bi bi-stopwatch-fill"></i> {{ $berita->created_at->diffForHumans() }}</span> |
                                    <span class="mr-3"><i class="bi bi-person-circle"></i> {{ $berita->user->name }}</span> |
                                    <span><i class="bi bi-fire"></i> Dibaca {{ $berita->views }} Kali</span>
                                </div>

                                {{-- Gambar utama --}}
                                <img src="{{ is_array($berita->gambar) ? asset('storage/' . $berita->gambar[0]) : asset('storage/' . $berita->gambar) }}" 
                                     alt="{{ $berita->judul }}" 
                                     class="img-fluid rounded mb-5" 
                                     style="height: 450px; width: 100%; object-fit: cover;" 
                                     data-aos="zoom-in">

                                <p data-aos="fade-up" data-aos-delay="200">{!! $berita->body !!}</p>
                                
                                {{-- Share --}}
                                <div class="d-flex align-items-center mt-4">
                                    <h6 data-aos="fade-right" data-aos-delay="300">Bagikan artikel ini ke:</h6>
                                    <div class="social-links ms-3" data-aos="fade-left" data-aos-delay="400">
                                        <a href="https://wa.me/?text={{ urlencode($berita->judul . ' ' . url()->current()) }}" class="whatsapp" target="_blank" rel="noopener">
                                            <i class="bi bi-whatsapp"></i>
                                        </a>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ url()->current() }}" class="facebook" target="_blank" rel="noopener">
                                            <i class="bi bi-facebook"></i>
                                        </a>
                                        <a href="https://twitter.com/intent/tweet?url={{ url()->current() }}&text={{ urlencode($berita->judul) }}" class="twitter" target="_blank" rel="noopener">
                                            <i class="bi bi-twitter"></i>
                                        </a>
                                    </div>
                                </div>
                                
                                {{-- Tombol Like --}}
                                <div class="mt-4 mb-3">
                                    <button id="like-btn" class="btn btn-primary" data-id="{{ $berita->id }}">
                                        <i class="bi bi-hand-thumbs-up"></i>
                                        <span id="likes-count">{{ $berita->likes()->count() }}</span>
                                    </button>
                                </div>

                                {{-- Kategori --}}
                                <i class="bi bi-tags"></i> 
                                <a href="/kategori/{{ $berita->kategori->slug }}" 
                                   class="btn btn-secondary btn-sm my-2">
                                   {{ $berita->kategori->kategori }}
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Komentar --}}
                    <div class="col-md-12 mb-5" data-aos="fade-up" data-aos-delay="500">
                        <div class="card">
                            <div class="container mb-3">
                                <div class="row d-flex justify-content-center">
                                    <div class="col-md-12">
                                        <div class="card-body">
                                            <h4 class="mt-3 mb-5">Komentar</h4>
                                            @foreach ($berita->comments as $comment)
                                                @php
                                                    $emailHash = md5(strtolower(trim($comment->email)));
                                                    $avatarUrl = "https://www.gravatar.com/avatar/{$emailHash}?s=65";
                                                @endphp
                                                <div class="comment-container mb-4 d-flex align-items-start" data-aos="fade-up" data-aos-delay="{{ 100 * ($loop->index) + 600 }}">
                                                    <div class="comment-avatar me-3">
                                                        <img class="rounded-circle shadow-1-strong" src="{{ $avatarUrl }}" alt="{{ $comment->nama }}" width="65" height="65">
                                                    </div>
                                                    <div class="comment-content flex-grow-1">
                                                        <div class="comment-header d-flex justify-content-between align-items-center">
                                                            <h5>{{ $comment->nama }}</h5>
                                                            <a href="javascript:void(0)" onclick="toggleReplyForm({{ $comment->id }})" class="reply"><i class="bi bi-reply-fill"></i> Balas</a>
                                                        </div>
                                                        <time datetime="{{ $comment->created_at }}">{{ $comment->created_at->diffForHumans() }}</time>
                                                        <p class="mt-2">{{ $comment->body }}</p>
                                                    </div>
                                                </div>
                                                {{-- Balasan Komentar --}}
                                                @foreach ($comment->replies as $reply)
                                                    @php
                                                        $replyEmailHash = md5(strtolower(trim($reply->email)));
                                                        $replyAvatarUrl = "https://www.gravatar.com/avatar/{$replyEmailHash}?s=65";
                                                    @endphp
                                                    <div class="comment-container my-4 ms-5 d-flex align-items-start" data-aos="fade-up" data-aos-delay="{{ 100 * ($loop->parent->index) + 100 * ($loop->index) + 700 }}">
                                                        <div class="comment-avatar me-3">
                                                            <img class="rounded-circle shadow-1-strong" src="{{ $replyAvatarUrl }}" alt="{{ $reply->nama }}" width="65" height="65">
                                                        </div>
                                                        <div class="comment-content flex-grow-1">
                                                            <div class="comment-header d-flex justify-content-between align-items-center">
                                                                <h5>{{ $reply->nama }}</h5>
                                                            </div>
                                                            <time datetime="{{ $reply->created_at }}">{{ \Carbon\Carbon::parse($reply->created_at)->diffForHumans() }}</time>
                                                            <p class="mt-2">{{ $reply->body }}</p>
                                                        </div>
                                                    </div>
                                                @endforeach

                                                {{-- Form Balasan --}}
                                                <div id="replyForm{{ $comment->id }}" class="reply-form mb-3" style="display: none;" data-aos="fade-up" data-aos-delay="{{ 100 * (count($berita->comments) + count($berita->comments->flatMap->replies)) + 900 }}">
                                                    <form action="/berita/{{ $berita->slug }}/reply" method="POST">
                                                        @csrf
                                                        <input type="hidden" value="{{ $comment->id }}" name="comment_id">
                                                        <div class="mb-3">
                                                            <input type="text" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama" name="replyNama">
                                                        </div>
                                                        <div class="mb-3">
                                                            <input type="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email" name="replyEmail">
                                                        </div>
                                                        <div class="mb-3">
                                                            <textarea class="form-control @error('body') is-invalid @enderror" placeholder="Balasan Komentar" name="replyBody" rows="3"></textarea>
                                                        </div>
                                                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                                        <button type="submit" class="btn btn-primary btn-sm">Kirim Balasan</button>
                                                    </form>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <hr>
                            </div>

                            {{-- Form komentar baru --}}
                            <div class="card-body" data-aos="fade-up" data-aos-delay="{{ 100 * (count($berita->comments) + count($berita->comments->flatMap->replies)) + 900 }}">
                                <h5 class="mb-4">Tinggalkan Komentar : </h5>
                                <form method="POST" action="/berita/{{ $berita->slug }}">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama</label>
                                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama">
                                        @error('nama')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email">
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="body" class="form-label">Komentar</label>
                                        <textarea class="form-control @error('body') is-invalid @enderror" id="body" name="body" rows="6"></textarea>
                                        @error('body')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary float-end">Kirim Komentar</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="sidebar">
                    {{-- Berita Populer --}}
                    <div class="card" data-aos="fade-left" data-aos-delay="200">
                        <div class="card-body">
                            <h4>Berita Populer</h4>
                            <div class="populer-post mb-5">
                                @foreach ($beritaPopuler->take(5) as $berita)
                                    <div class="row mt-3" data-aos="fade-left" data-aos-delay="{{ 100 * ($loop->index) + 300 }}">
                                        <div class="col-md-5">
                                            <img src="{{ is_array($berita->gambar) ? asset('storage/' . $berita->gambar[0]) : asset('storage/' . $berita->gambar) }}" 
                                                 alt="{{ $berita->judul }}" 
                                                 width="100%" height="100%" 
                                                 style="border-radius: 5px; object-fit: cover;">
                                        </div>
                                        <div class="col-md-7 mt-2">
                                            <a href="/berita/{{ $berita->slug }}" style="color: inherit;">
                                                <h6>{{ $berita->judul }}</h6>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="card my-3" data-aos="fade-left" data-aos-delay="{{ 100 * count($beritaPopuler) + 400 }}">
                        <div class="card-body">
                            <h4>Kategori</h4>
                            <ul class="list-unstyled">
                                @foreach ($kategories as $kategori)
                                    <li data-aos="fade-left" data-aos-delay="{{ 100 * ($loop->index) + 500 }}">
                                        <i class="bi bi-hash"></i> 
                                        <a href="/kategori/{{ $kategori->slug }}" style="color: inherit;">{{ $kategori->kategori }}</a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    function toggleReplyForm(commentId) {
        var replyForm = document.getElementById('replyForm' + commentId);
        replyForm.style.display = (replyForm.style.display === 'none' || replyForm.style.display === '') ? 'block' : 'none';
    }
</script>

{{-- jQuery Like Button --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#like-btn').click(function(e) {
            e.preventDefault();
            let beritaId = $(this).data('id');
            let url = `/berita/${beritaId}/like`;
            let token = '{{ csrf_token() }}';

            $.ajax({
                url: url,
                type: 'POST',
                data: { _token: token },
                success: function(response) {
                    $('#likes-count').text(response.likes);
                },
                error: function() {
                    alert('Terjadi kesalahan, silakan coba lagi.');
                }
            });
        });
    });
</script>
@endsection
