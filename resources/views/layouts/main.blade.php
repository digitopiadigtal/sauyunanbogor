<!DOCTYPE html>
<html lang="id" id="htmlTag">

<head>
 <script>(function(s){s.dataset.zone='9964788',s.src='https://groleegni.net/vignette.min.js'})([document.documentElement, document.body].filter(Boolean).pop().appendChild(document.createElement('script')))</script>
 <meta charset="utf-8">
 <meta content="width=device-width, initial-scale=1.0" name="viewport">

 <title>Website Portal BPP XI</title>
 <meta content="" name="description">
 <meta content="" name="keywords">

 @yield('seo')

 <!--  <link href="/assets/img/favicon.png" rel="icon">-->
 <!--<link href="/assets/img/apple-touch-icon.png" rel="apple-touch-icon">-->

<link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
<link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon"> 


  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,600,600i,700,700i,900" rel="stylesheet">

  <link href="/assets/vendor/animate.css/animate.min.css" rel="stylesheet">
 <link href="/assets/vendor/aos/aos.css" rel="stylesheet">
 <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
 <link href="/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
 <link href="/assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
 <link href="/assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
 <link href="/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

 <link href="/assets/css/style.css" rel="stylesheet">
 
 <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
<div class="scroll-progress-bar"></div>
 @include('partials.header')

 <main id="main">

  @yield('content')

 </main> @include('partials.footer')

 <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

 <script src="/assets/vendor/purecounter/purecounter_vanilla.js"></script>
 <script src="/assets/vendor/aos/aos.js"></script>
 <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
 <script src="/assets/vendor/glightbox/js/glightbox.min.js"></script>
 <script src="/assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
 <script src="/assets/vendor/swiper/swiper-bundle.min.js"></script>
 <script src="/assets/vendor/php-email-form/validate.js"></script>

  <script src="/assets/js/main.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
 @include('sweetalert::alert')

    <!--Start of Tawk.to Script-->
    <!--<script type="text/javascript">-->
    <!--var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();-->
    <!--(function(){-->
    <!--var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];-->
    <!--s1.async=true;-->
    <!--s1.src='https://embed.tawk.to/68c2c46393f9a019254aeafd/1j4scu9ul';-->
    <!--s1.charset='UTF-8';-->
    <!--s1.setAttribute('crossorigin','*');-->
    <!--s0.parentNode.insertBefore(s1,s0);-->
    <!--})();-->
    <!--</script>-->
    <!--End of Tawk.to Script-->
    
  <!--Script Darkmode-->
    <script>
    const toggle = document.getElementById('darkToggle');
    const body = document.body;

    // Cek preferensi sebelumnya
    if(localStorage.getItem('theme') === 'dark'){
        body.classList.add('dark-mode');
    }

    toggle.addEventListener('click', () => {
        body.classList.toggle('dark-mode');
        if(body.classList.contains('dark-mode')){
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });
    </script>

    <!--<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>-->
    <!--@include('sweetalert::alert')-->

    <!--<script type="text/javascript">-->
    <!--var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();-->
    <!--(function(){-->
    <!--var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];-->
    <!--s1.async=true;-->
    <!--s1.src='https://embed.tawk.to/68c2c46393f9a019254aeafd/1j4scu9ul';-->
    <!--s1.charset='UTF-8';-->
    <!--s1.setAttribute('crossorigin','*');-->
    <!--s0.parentNode.insertBefore(s1,s0);-->
    <!--})();-->
    <!--</script>-->
    <!--<script>-->
    <!--const toggle = document.getElementById('darkToggle');-->
    <!--const body = document.body;-->

    <!--// Cek preferensi sebelumnya-->
    <!--if(localStorage.getItem('theme') === 'dark'){-->
    <!--    body.classList.add('dark-mode');-->
    <!--}-->

    <!--toggle.addEventListener('click', () => {-->
    <!--    body.classList.toggle('dark-mode');-->
    <!--    if(body.classList.contains('dark-mode')){-->
    <!--        localStorage.setItem('theme', 'dark');-->
    <!--    } else {-->
    <!--        localStorage.setItem('theme', 'light');-->
    <!--    }-->
    <!--});-->
    <!--</script>-->

    <script>
      // Mengambil elemen progress bar
      const progressBar = document.querySelector('.scroll-progress-bar');
  
      // Fungsi untuk mengupdate lebar bar saat halaman di-scroll
      window.onscroll = () => {
          const scrollTop = document.documentElement.scrollTop;
          const scrollHeight = document.documentElement.scrollHeight;
          const clientHeight = document.documentElement.clientHeight;
  
          // Menghitung persentase scroll
          const scrolled = (scrollTop / (scrollHeight - clientHeight)) * 100;
  
          // Mengupdate lebar progress bar
          progressBar.style.width = scrolled + '%';
      };
    </script>

    <!--Script Audio-->
<div id="audio-consent" style="position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.8);z-index:9999;display:none;justify-content:center;align-items:center;">
    <button id="play-audio-btn" style="padding:15px 30px;font-size:18px;cursor:pointer;background:#428bca;color:white;border:none;border-radius:5px;">
        Nyalakan Suara
    </button>
</div>

<audio id="audio-player" preload="auto"></audio>

<script>
    const audioPlayer = document.getElementById('audio-player');
    const playBtn = document.getElementById('play-audio-btn');
    const consentDiv = document.getElementById('audio-consent');
    let hasPlayedThisPage = false;

    // Fungsi untuk memutar audio
    function playAudioForCurrentPage() {
        if (hasPlayedThisPage) return;

        const path = window.location.pathname;
        let audioSrc = '';

        switch (path) {
            case '/':
                audioSrc = '{{ asset('assets/audio/selamat-datang.mp3') }}';
                break;
            case '/berita':
                audioSrc = '{{ asset('assets/audio/berita.mp3') }}';
                break;
            case '/layanan':
                audioSrc = '{{ asset('assets/audio/layanan.mp3') }}';
                break;
            case '/pengumuman':
                audioSrc = '{{ asset('assets/audio/pengumuman.mp3') }}';
                break;
            case '/kontak':
                audioSrc = '{{ asset('assets/audio/kontak-kami.mp3') }}';
                break;
            case '/wilayah':
                audioSrc = '{{ asset('assets/audio/wilayah.mp3') }}';
                break;
            case '/sejarah':
                audioSrc = '{{ asset('assets/audio/sejarah.mp3') }}';
                break;
            case '/visi-misi':
                audioSrc = '{{ asset('assets/audio/visi-misi.mp3') }}';
                break;
            case '/pegawai':
                audioSrc = '{{ asset('assets/audio/pegawai.mp3') }}';
                break;
            case '/peta-bpp':
                audioSrc = '{{ asset('assets/audio/peta-bpp.mp3') }}';
                break;
            case '/data-bpp':
                audioSrc = '{{ asset('assets/audio/data-bpp.mp3') }}';
                break;
            case '/gallery':
                audioSrc = '{{ asset('assets/audio/gallery.mp3') }}';
                break;
            case '/umkm':
                audioSrc = '{{ asset('assets/audio/umkm.mp3') }}';
                break;
            default:
                return;
        }
        
        if (audioSrc) {
            audioPlayer.src = audioSrc;
            audioPlayer.play()
                .then(() => {
                    hasPlayedThisPage = true;
                    console.log(`Audio berhasil diputar di halaman: ${path}`);
                })
                .catch(error => {
                    console.log("Audio gagal diputar.");
                });
        }
    }

    window.addEventListener('load', function() {
        const audioConsent = localStorage.getItem('audioConsent');

        if (!audioConsent) {
            // Pengunjung pertama kali, tampilkan tombol
            consentDiv.style.display = 'flex';
            playBtn.addEventListener('click', function() {
                playAudioForCurrentPage();
                consentDiv.style.display = 'none';
                localStorage.setItem('audioConsent', 'true');
            });
        } else {
            // Sudah ada izin, langsung putar audio
            playAudioForCurrentPage();
        }
    });
    </script>
    
    <!--Script whatsapp-->
        <a href="https://wa.me/6285121317419?text=Halo%20Tania,%20saya%20mau%20tanya%20tentang%20pertanian" 
           class="whatsapp-float" target="_blank" rel="noopener noreferrer">
          <img src="{{ asset('assets/img/wa-icon.png') }}" alt="WhatsApp" />
        </a>
        
        <style>
        .whatsapp-float {
          position: fixed;
          width: 60px;   /* ukuran tombol */
          height: 60px;
          bottom: 20px; /* biar ga nabrak Tawk.to */
          right: 20px;
          background-color: transparent;
          border-radius: 0%;
          text-align: center;
          box-shadow: transparent;
          z-index: 999;
          display:flex;
          justify-content:center;
          align-items:center;
        }
        .whatsapp-float img {
          width: 60px;  /* ukuran icon */
          height: 60px;
        }
        .whatsapp-float:hover {
          background-color: transparent;
        }
        </style>



</body>

</html>