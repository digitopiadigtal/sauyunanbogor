<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
            <a href="/" class="text-nowrap logo-img my-2">
                <img src="{{ asset('storage/' . $logo->logo) }}" alt="Logo" width="200">
            </a>
            <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
                <i class="ti ti-x fs-8"></i>
            </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Home</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="/dashboard" aria-expanded="false">
                        <span>
                            <i class="ti ti-layout-dashboard"></i>
                        </span>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>
            </ul>
            @if(auth()->user()->isAdmin())
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Tampilan</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="/admin/slider " aria-expanded="false">
                        <span>
                            <i class="ti ti-photo-minus"></i>
                        </span>
                        <span class="hide-menu">Slider</span>
                    </a>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link" href="/admin/video-profile " aria-expanded="false">
                        <span>
                            <i class="ti ti-brand-youtube"></i>
                        </span>
                        <span class="hide-menu">Video Profile</span>
                    </a>
                </li>


                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Publikasi</span>
                </li>
                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-world-upload"></i>
                        </span>
                        <span class="hide-menu">Profil</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/wilayah" aria-expanded="false">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Wilayah</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/sejarah" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Sejarah</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/visi-misi" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Visi & misi</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/data-pegawai" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Data Pegawai</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/peta-bpp" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Peta</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-edit"></i>
                        </span>
                        <span class="hide-menu">Berita</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/berita" aria-expanded="false">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Daftar Berita</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/komentar" aria-expanded="false">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Komentar</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/kategori" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Kategori</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-chart-bar"></i>
                        </span>
                        <span class="hide-menu">Data</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/kelembagaan" aria-expanded="false">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Kelembagaan</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/kelas-kelompok" aria-expanded="false">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Kelas Kelompok</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="/admin/komoditas" class="sidebar-link">
                                <div class="round-16 d-flex align-items-center justify-content-center">
                                    <i class="ti ti-point"></i>
                                </div>
                                <span class="hide-menu">Komodtas</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link has-arrow" href="#" aria-expanded="false">
                        <span class="d-flex">
                            <i class="ti ti-info-circle"></i>
                        </span>
                        <span class="hide-menu">Informasi</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/umkm " aria-expanded="false">
                                <span>
                                    <i class="ti ti-point"></i>
                                </span>
                                <span class="hide-menu">Umkm Petani</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/layanan " aria-expanded="false">
                                <span>
                                    <i class="ti ti-point"></i>
                                </span>
                                <span class="hide-menu">Layanan</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/gallery " aria-expanded="false">
                                <span>
                                    <i class="ti ti-point"></i>
                                </span>
                                <span class="hide-menu">Gallery</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/pengumuman " aria-expanded="false">
                                <span>
                                    <i class="ti ti-point"></i>
                                </span>
                                <span class="hide-menu">Pengumuman</span>
                            </a>
                        </li>

                        <li class="sidebar-item">
                            <a class="sidebar-link" href="/admin/apbdes " aria-expanded="false">
                                <span>
                                    <i class="ti ti-point"></i>
                                </span>
                                <span class="hide-menu">ApbDES</span>
                            </a>
                        </li>
                    </ul>
                </li>


                <li class="sidebar-item">
                    <a class="sidebar-link" href="/admin/kontak " aria-expanded="false">
                        <span>
                            <i class="ti ti-mail-forward"></i>
                        </span>
                        <span class="hide-menu">Kontak</span>
                    </a>
                </li>

                <ul id="sidebarnav">
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Penyuluhan</span>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/admin/ppl" aria-expanded="false">
                            <span>
                                <i class="ti ti-users"></i>
                            </span>
                            <span class="hide-menu">Data Penyuluh (PPL)</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/admin/ppl-kabupaten">
                            <span>
                                <i class="ti ti-building"></i>
                            </span>
                            <span class="hide-menu">PPL Kabupaten</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/admin/bpp" aria-expanded="false">
                            <span>
                                <i class="ti ti-building-community"></i>
                            </span>
                            <span class="hide-menu">Data BPP</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/admin/poktan" aria-expanded="false">
                            <span>
                                <i class="ti ti-leaf"></i>
                            </span>
                            <span class="hide-menu">Data Poktan</span>
                        </a>
                    </li>
                </ul>

                <ul id="sidebarnav">
                    <li class="nav-small-cap">
                        <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                        <span class="hide-menu">Pengaturan</span>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/admin/identitas-situs " aria-expanded="false">
                            <span>
                                <i class="ti ti-brand-laravel"></i>
                            </span>
                            <span class="hide-menu">Identitas Situs</span>
                        </a>
                    </li>
                    <li class="sidebar-item">
                        <a class="sidebar-link" href="/admin/profil " aria-expanded="false">
                            <span>
                                <i class="ti ti-user"></i>
                            </span>
                            <span class="hide-menu">Profil</span>
                        </a>
                    </li>

                </ul>
            @endif
            @if(auth()->user()->isPplDesa())
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Penyuluh</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="/ppl/profil" aria-expanded="false">
                        <span>
                            <i class="ti ti-user"></i>
                        </span>
                        <span class="hide-menu">Profil Saya</span>
                    </a>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="{{ route('ppl.poktan') }}">
                        <span>
                            <i class="ti ti-leaf"></i>
                        </span>
                        <span class="hide-menu">Data Poktan</span>
                    </a>
                </li>

            </ul>
            @endif

            @if(auth()->user()->isPplKabupaten())
            <ul id="sidebarnav">
                <li class="nav-small-cap">
                    <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
                    <span class="hide-menu">Kabupaten</span>
                </li>

                <li class="sidebar-item">
                    <a class="sidebar-link" href="/kabupaten/bpp" aria-expanded="false">
                        <span>
                            <i class="ti ti-building-community"></i>
                        </span>
                        <span class="hide-menu">BPP Binaan</span>
                    </a>
                </li>
            </ul>
            @endif


        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>
