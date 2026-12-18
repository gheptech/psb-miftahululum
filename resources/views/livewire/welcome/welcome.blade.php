<div>
    <!-- Hero Section -->
    <section id="hero" class="hero-section position-relative d-flex align-items-center">
        <!-- Background Image -->
        <div class="hero-bg position-absolute w-100 h-100" 
            style="background-image: url('{{ $background && $background->image_path 
                ? asset('storage/' . $background->image_path) 
                : asset('portal/images/hero.jpeg') }}');">
        </div>
        <div class="hero-overlay position-absolute w-100 h-100"></div>

        <div class="container position-relative z-index-1 pt-5">
            <div class="row align-items-center g-5 pt-5">
                <div class="col-lg-7 text-white @if (!session()->has('error')) reveal-up @endif">
                    @if($jadwalAktif)
                        <span class="badge bg-gold text-dark rounded-pill px-3 py-2 mb-4 fw-bold shadow-sm">Tahun Ajaran {{ $tahunAjaranName }}</span>
                        @php
                            $words = explode(' ', $welcomeTitle, 2);
                        @endphp

                        <h1 class="display-3 fw-bolder mb-3 text-white lh-sm d-flex flex-column">
                            {{ $words[0] }}
                            <span class="text-gold font-playfair">{{ $words[1] ?? '' }}</span>
                        </h1>
                        <p class="lead mb-5 opacity-90 fs-5" style="max-width: 600px">
                            {{ $welcomeDescription }}
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('register') }}"
                            class="btn btn-gold btn-lg rounded-pill px-5 fw-bold shadow-lg d-flex align-items-center">
                            Daftar Sekarang <i class="fa-solid fa-arrow-right ms-2"></i>
                            </a>
                            <a href="#tutorial" class="btn btn-glass btn-lg rounded-pill px-4 d-flex align-items-center">
                            <i class="fa-regular fa-circle-play me-2 fs-4"></i> Cara
                            Mendaftar
                            </a>
                        </div>
                        @else
                            <!-- Tampilan alternatif jika tidak ada jadwal aktif -->
                            <div class="p-5 rounded-3 shadow-lg text-center text-white" 
                                style="background-color: rgba(0, 0, 0, 0.5);">
                                <span class="badge bg-secondary px-4 py-2 mb-3 shadow-sm">
                                    <i class="fa fa-clock me-2"></i> Pendaftaran Belum Dibuka
                                </span>

                                <h1 class="text-gold font-playfair display-4 fw-bold mb-3">
                                    Mohon Tunggu
                                </h1>

                                <p class="lead mb-4 text-light mx-auto" style="max-width: 650px;">
                                    Saat ini belum ada jadwal pendaftaran yang aktif. Silakan cek kembali nanti
                                    untuk informasi terbaru.
                                </p>

                                <div class="d-flex justify-content-center">
                                    <a href="#jadwal" 
                                    class="btn btn-outline-light btn-lg rounded-pill px-4 d-flex align-items-center shadow-sm">
                                        <i class="fa fa-calendar me-2"></i> Lihat Jadwal
                                    </a>
                                </div>
                            </div>
                        @endif
                </div>

                <!-- Quick Login Card -->
                <div class="col-lg-5 @if (!session()->has('error')) reveal-left @endif">
                    @if (Auth::check())
                        @if (Auth::user()->type == 'user')
                            @if ($pendaftaranUser->isNotEmpty())
                                <div class="glass-card p-4 p-md-5 rounded-4 shadow-lg border border-white border-opacity-25">
                                    <h3 class="fw-bold text-white mb-3">Status Pendaftaran</h3>

                                    @foreach ($pendaftaranUser as $pendaftaran)
                                        <p class="text-white-50 small mb-4">
                                            Nomor Registrasi: <strong>{{ $pendaftaran->no_daftar }}</strong><br>
                                            Status:
                                            @if ($pendaftaran->status === 'Pending')
                                                <span class="text-gold fw-semibold">Pending</span>
                                            @elseif ($pendaftaran->status === 'Diterima')
                                                <span class="text-success fw-semibold">Diterima</span>
                                            @else
                                                <span class="text-danger fw-semibold">{{ $pendaftaran->status }}</span>
                                            @endif
                                        </p>
                                    @endforeach

                                    <a href="{{ route('resume.santri', ['userId' => Auth::id()]) }}"
                                        class="btn btn-gold w-100 py-3 rounded-3 fw-bold shadow-sm">
                                        Lihat Detail
                                    </a>
                                </div>
                            @else
                                <div class="glass-card p-4 p-md-5 rounded-4 shadow-lg border border-white border-opacity-25">
                                    <h3 class="fw-bold text-white mb-3">Status Pendaftaran</h3>
                                    <p class="text-white-50 small mb-4">
                                        Anda belum memiliki data pendaftaran pada tahun ajaran ini.
                                    </p>
                                    <a href="{{ route('register') }}"
                                    class="btn btn-gold w-100 py-3 rounded-3 fw-bold shadow-sm">
                                        Daftar Sekarang
                                    </a>
                                </div>
                            @endif
                        @else
                            <div class="glass-card p-4 p-md-5 rounded-4 shadow-lg border border-white border-opacity-25">
                                <div class="text-center mb-4">
                                    <h3 class="fw-bold text-white mb-1">Selamat Datang</h3>
                                    <p class="text-white-50 small">Anda login sebagai <strong>{{ Auth::user()->type }}</strong></p>
                                </div>
                                <a href="{{ route('dashboard') }}" class="btn btn-gold w-100 py-3 rounded-3 fw-bold mb-3 shadow-sm">
                                    Ke Dashboard
                                </a>
                                @livewire('auth.logout-portal')
                            </div>
                        @endif
                    @else
                        <div class="glass-card p-4 p-md-5 rounded-4 shadow-lg border border-white border-opacity-25">
                            <div class="text-center mb-4">
                                <h3 class="fw-bold text-white mb-1">Masuk Akun</h3>
                                <p class="text-white-50 small">
                                    Silakan login untuk melanjutkan pendaftaran
                                </p>
                            </div>
                            @if (session()->has('error'))
                                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                                    {{ session('error') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                    Data yang dimasukkan tidak valid.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif
                            <form wire:submit.prevent="login">
                                <div class="mb-3">
                                    <label class="form-label text-white-50 small fw-medium">Email / Nomor Telepon</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white bg-opacity-10 border-0 text-white"><i class="fa-solid fa-user"></i></span>
                                        <input type="text" wire:model="email_or_phone" class="form-control form-control-lg bg-white bg-opacity-10 border-0 text-white glass-input" placeholder="Masukkan email" required />
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <label class="form-label text-white-50 small fw-medium mb-0">Kata Sandi</label>
                                        <a href="{{ route('password.request') }}" class="text-gold small text-decoration-none">Lupa Sandi?</a>
                                    </div>
                                    <div class="input-group">
                                        <span class="input-group-text bg-white bg-opacity-10 border-0 text-white"><i
                                            class="fa-solid fa-lock"></i></span>
                                        <input type="password" wire:model="password"
                                            class="form-control form-control-lg bg-white bg-opacity-10 border-0 text-white glass-input password-field"
                                            placeholder="Masukkan kata sandi" required />
                                        <span class="input-group-text bg-white bg-opacity-10 border-0 text-white-50 toggle-password" style="cursor: pointer;"><i class="fa-regular fa-eye-slash"></i></span>
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-gold w-100 py-3 rounded-3 fw-bold mb-3 shadow-sm">
                                    Login
                                </button>
                                <div class="text-center">
                                    <p class="text-white-50 mb-0 small">
                                        Belum punya akun?
                                        <a href="{{ route('register') }}" class="text-gold fw-semibold text-decoration-none">Daftar Disini</a>
                                    </p>
                                </div>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Shape Divider -->
        <div class="custom-shape-divider-bottom-1682349832">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path
                d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z"
                opacity=".25" class="shape-fill"></path>
                <path
                d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z"
                opacity=".5" class="shape-fill"></path>
                <path
                d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z"
                class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Announcements Ticker -->
    <div id="pengumuman" class="announcement-bar bg-gold text-dark py-2">
        <div class="container">
        <div class="d-flex align-items-center">
            <div class="badge bg-dark text-gold me-3 py-2 px-3 fw-bold rounded-1 d-none d-md-block">
                <i class="fa-solid fa-bullhorn me-2"></i> PENGUMUMAN
            </div>
            <div class="marquee-wrapper flex-grow-1 overflow-hidden">
                <div class="marquee-content fw-medium">
                    @foreach($announcements as $announcement)
                    <span class="mx-3"><i class="fa-solid fa-circle text-danger fs-xs me-2"></i>{{ $announcement->content }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        </div>
    </div>

    <!-- Statistik Pendaftar -->
    <section id="statistik" class="stats-section py-5 bg-light position-relative">
        <div class="container">
            <div class="text-center mb-5 reveal-up">
                <span class="text-green fw-bold text-uppercase tracking-wider">Update Terbaru</span>
                <h2 class="h3 fw-bold text-dark mt-2 mb-0">
                JUMLAH PENDAFTAR YAYASAN PONDOK PESANTREN<br />MIFTAHUL ULUM
                JOGOLOYO DEMAK {{ $tahunAjaranName }}
                </h2>
                <div class="divider bg-gold mx-auto mt-3"></div>
            </div>

            <div class="row g-4 justify-content-center reveal-up">
                @foreach($pendaftaranData as $instansi)
                    @if($loop->last)
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="stat-card bg-white rounded-4 shadow-sm p-4 border-bottom border-4 border-gold h-100 transition position-relative overflow-hidden group">
                                <div class="icon-box bg-gold text-dark rounded-circle d-flex align-items-center justify-content-center mb-3 transition"
                                    style="width: 60px; height: 60px; font-size: 24px; position: relative; z-index: 1;">
                                    <i class="fa-solid fa-school"></i>
                                </div>
                                <span class="badge bg-gold text-dark rounded-pill mb-2 position-relative" style="z-index: 1;">
                                    {{ $instansi['title'] }}
                                </span>
                                <h4 class="fw-bold text-dark mb-1 position-relative fs-5" style="z-index: 1;">
                                    {{ $instansi['name'] }}
                                </h4>
                                <div class="mt-3 position-relative" style="z-index: 1;">
                                    <span class="fs-2 fw-bolder text-green counter d-inline-block" data-target="{{ $instansi['total_pendaftar'] }}">0</span>
                                    <span class="text-muted small ms-1 fw-medium">Pendaftar</span>
                                </div>
                                <div class="stat-bg-icon position-absolute opacity-05 text-green transition"
                                    style="bottom: -15px; right: -15px; font-size: 100px; z-index: 0;">
                                    <i class="fa-solid fa-school"></i>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="col-xl-3 col-lg-4 col-md-6">
                            <div class="stat-card bg-white rounded-4 shadow-sm p-4 border-bottom border-4 border-gold h-100 transition position-relative overflow-hidden group">
                                <div class="icon-box bg-green-light text-green rounded-circle d-flex align-items-center justify-content-center mb-3 transition"
                                    style="width: 60px; height: 60px; font-size: 24px; position: relative; z-index: 1;">
                                    <i class="fa-solid fa-school"></i>
                                </div>
                                <span class="badge bg-green-light text-green rounded-pill mb-2 position-relative" style="z-index: 1;">
                                    {{ $instansi['title'] }}
                                </span>
                                <h4 class="fw-bold text-dark mb-1 position-relative fs-5" style="z-index: 1;">
                                    {{ $instansi['name'] }}
                                </h4>
                                <div class="mt-3 position-relative" style="z-index: 1;">
                                    <span class="fs-2 fw-bolder text-green counter d-inline-block" data-target="{{ $instansi['total_pendaftar'] }}">
                                        {{ $instansi['total_pendaftar'] }}
                                    </span>
                                    <span class="text-muted small ms-1 fw-medium">Pendaftar</span>
                                </div>
                                <div class="stat-bg-icon position-absolute opacity-05 text-gold transition"
                                    style="bottom: -15px; right: -15px; font-size: 100px; z-index: 0;">
                                    <i class="fa-solid fa-school"></i>
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach

                <!-- Total Card -->
                <div class="col-12 mt-4">
                    <div class="card bg-green text-white border-0 shadow-lg rounded-4 overflow-hidden position-relative group stat-card">
                        <div class="position-absolute top-0 end-0 bg-white opacity-05 rounded-circle translate-middle" style="width: 300px; height: 300px;"></div>
                        <div class="card-body p-4 p-md-5 d-flex flex-column flex-md-row align-items-center justify-content-between position-relative" style="z-index: 1;">
                        <div class="d-flex align-items-center mb-4 mb-md-0">
                            <div class="bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-4 shadow-sm" style="width: 80px; height: 80px;">
                            <i class="fa-solid fa-users text-gold display-5"></i>
                            </div>
                            <div class="text-center text-md-start">
                            <h3 class="fw-bold mb-1">Total Pendaftar Keseluruhan</h3>
                            <p class="text-white-50 mb-0">Update terakhir: Hari ini</p>
                            </div>
                        </div>
                        <div class="text-center text-md-end bg-dark-green py-3 px-5 rounded-4 shadow-inner">
                            <span class="display-3 fw-bolder text-gold counter" data-target="{{ $jumlahPendaftar }}">{{ $jumlahPendaftar }}</span>
                            <span class="d-block text-white-50 mt-1 fw-medium text-uppercase tracking-wider fs-7">SANTRI</span>
                        </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Jadwal Pendaftaran -->
    <section id="jadwal" class="py-6 bg-white">
        <div class="container">
            @if($jadwalAktif)
                <div class="text-center mb-5 reveal-up">
                    <span class="text-green fw-bold text-uppercase tracking-wider">Timeline</span>
                    <h2 class="display-5 fw-bold text-dark mt-2 font-playfair">Jadwal Pendaftaran</h2>
                    <p class="lead text-muted mx-auto mt-3" style="max-width: 600px">
                        Perhatikan dengan seksama jadwal pendaftaran agar tidak tertinggal informasi penting.
                    </p>
                </div>
            
                <div class="row g-4 justify-content-center">
                    @foreach($jadwalPendaftaran as $index => $jadwal)
                        <div class="col-lg-4 col-md-6 reveal-up" style="transition-delay: {{ ($index+1) * 0.1 }}s">
                            <div class="schedule-card card border-0 shadow-sm h-100 rounded-4 overflow-hidden position-relative group 
                                @if($jadwal->status !== 'aktif') opacity-75 @endif">
                                
                                <!-- Header -->
                                <div class="card-header  
                                    @if($jadwal->status === 'aktif') bg-green
                                    @else bg-secondary @endif 
                                    text-white p-4 text-center border-0 position-relative z-index-1">

                                    <!-- Gelombang -->
                                    <h3 class="h4 fw-bold mb-1">{{ $jadwal->gelombang }}</h3>

                                    <!-- Mode -->
                                    <p class="text-gold mb-2 font-weight-normal">
                                        {{ $jadwal->mode }}
                                    </p>

                                    <!-- Status -->
                                    <span class="badge  
                                        @if($jadwal->status === 'aktif') bg-gold text-dark  
                                        @elseif($jadwal->status === 'selesai') bg-secondary text-white  
                                        @else bg-light text-dark @endif  
                                        rounded-pill px-3">
                                        {{ Str::of($jadwal->status)->replace('_', ' ')->title() }}
                                    </span>
                                </div>

                                <!-- Body -->
                                <div class="card-body p-4 p-xl-5 text-center bg-light position-relative z-index-1">
                                    <div class="date-box bg-white shadow-sm rounded-4 p-3 mb-4 mx-auto" style="width: fit-content">
                                        <i class="fa-regular fa-calendar-days 
                                        @if($jadwal->status === 'aktif') text-green 
                                        @else text-secondary @endif 
                                        fs-1 mb-2 d-block"></i>
                                        <span class="fw-bold text-dark d-block">
                                            {{ \Carbon\Carbon::parse($jadwal->tanggal_mulai)->translatedFormat('d F Y') }}
                                        </span>
                                        <span class="text-muted small">s/d</span>
                                        <span class="fw-bold text-dark d-block">
                                            {{ \Carbon\Carbon::parse($jadwal->tanggal_selesai)->translatedFormat('d F Y') }}
                                        </span>
                                    </div>

                                    @if($jadwal->catatan)
                                        <p class="text-muted small mb-4 fst-italic">{{ $jadwal->catatan }}</p>
                                    @endif

                                    <!-- Tombol sesuai status -->
                                    @if($jadwal->status === 'aktif')
                                    <ul class="list-unstyled text-start mb-4">
                                        <li class="mb-2">
                                        <i class="fa-solid fa-check text-green me-2"></i>
                                        Pendaftaran Akun
                                        </li>
                                        <li class="mb-2">
                                        <i class="fa-solid fa-check text-green me-2"></i> Pengisian Formulir
                                        </li>
                                        <li>
                                        <i class="fa-solid fa-check text-green me-2"></i> Tes
                                        Seleksi
                                        </li>
                                    </ul>
                                        <a href="{{ route('pendaftaran') }}" class="btn btn-outline-green w-100 rounded-pill fw-semibold">
                                        Daftar {{ $jadwal->gelombang }}
                                        </a>
                                    @elseif($jadwal->status === 'selesai')
                                        <a href="{{ route('status-pendaftaran') }}" class="btn btn-outline-success w-100 rounded-pill fw-semibold">
                                            Cek Status Pendaftaran
                                        </a>
                                    @else
                                        <button class="btn btn-secondary w-100 rounded-pill fw-semibold" disabled>
                                            Belum Dibuka
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center mb-5 reveal-up">
                    <span class="text-green fw-bold text-uppercase tracking-wider">Timeline</span>
                    <h2 class="display-5 fw-bold text-dark mt-2 font-playfair">Jadwal Pendaftaran</h2>
                    <p class="fs-5 fw-semibold text-gold mx-auto mt-4 px-3 py-2 rounded-3 bg-light border-start border-4 shadow-sm" style="max-width: 650px">
                        Saat ini belum ada jadwal pendaftaran yang aktif. 
                        Silakan cek kembali nanti untuk informasi terbaru.
                    </p>
                </div>
            @endif
        </div>
    </section>

    <!-- Video Tutorial -->
    {{-- <section id="tutorial" class="py-6 bg-light position-relative">
        <div class="pattern-bg position-absolute w-100 h-100 top-0 start-0 opacity-05"></div>
        <div class="container position-relative z-index-1">
            <div class="row align-items-center g-4">
                <div class="col-lg-6 reveal-right">
                    <span class="text-green fw-bold text-uppercase tracking-wider">Panduan Pendaftaran</span>
                    <h2 class="display-5 fw-bold text-dark mt-2 mb-4 font-playfair">
                        Video Tutorial Pendaftaran Online
                    </h2>
                    <p class="lead text-muted mb-4">
                        Masih bingung cara mendaftar? Tonton video panduan singkat ini
                        untuk mengetahui langkah-langkah mudah mendaftar sebagai santri
                        baru melalui portal online kami.
                    </p>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-circle bg-gold text-dark me-3 flex-shrink-0">
                            <i class="fa-solid fa-1"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Buat Akun</h5>
                            <p class="text-muted small mb-0">
                                Daftarkan diri dengan email dan nomor whatsaap aktif.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-circle bg-gold text-dark me-3 flex-shrink-0">
                            <i class="fa-solid fa-2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Isi Formulir</h5>
                            <p class="text-muted small mb-0">
                                Lengkapi data diri dan asal sekolah.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-gold text-dark me-3 flex-shrink-0">
                            <i class="fa-solid fa-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Upload Berkas</h5>
                            <p class="text-muted small mb-0">
                                Unggah dokumen persyaratan yang diminta.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 reveal-left">
                    @if($videos->isEmpty())
                        <!-- Tampilan alternatif jika tidak ada video -->
                        <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden">
                            <img src="{{ asset('portal/images/tutorial_thumbnail.png') }}" 
                                alt="Tutorial Thumbnail" 
                                class="w-100 h-100 object-fit-cover">
                        </div>
                    @else

                        @foreach($videos as $video)
                            <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden m-2">
                                {{ $video->title }}
                                <iframe src="{{ $video->embed_url }}"
                                    title="{{ $video->title }}"
                                    frameborder="0"
                                    width="100%" height="100%" loading="lazy"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    allowfullscreen
                                ></iframe>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section> --}}
    <section id="tutorial" class="py-6 bg-light position-relative">
        <div class="pattern-bg position-absolute w-100 h-100 top-0 start-0 opacity-05"></div>
        <div class="container position-relative z-index-1">
            <div class="row align-items-center g-4">
                <!-- Kolom Kiri -->
                <div class="col-lg-6 reveal-right">
                    <span class="text-green fw-bold text-uppercase tracking-wider">Panduan Pendaftaran</span>
                    <h2 class="display-5 fw-bold text-dark mt-2 mb-4 font-playfair">
                        Video Tutorial Pendaftaran Online
                    </h2>
                    <p class="lead text-muted mb-4">
                        Masih bingung cara mendaftar? Tonton video panduan singkat ini
                        untuk mengetahui langkah-langkah mudah mendaftar sebagai santri
                        baru melalui portal online kami.
                    </p>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-circle bg-gold text-dark me-3 flex-shrink-0">
                            <i class="fa-solid fa-1"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Buat Akun</h5>
                            <p class="text-muted small mb-0">Daftarkan diri dengan email dan nomor WhatsApp aktif.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center mb-4">
                        <div class="icon-circle bg-gold text-dark me-3 flex-shrink-0">
                            <i class="fa-solid fa-2"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Isi Formulir</h5>
                            <p class="text-muted small mb-0">Lengkapi data diri dan asal sekolah.</p>
                        </div>
                    </div>

                    <div class="d-flex align-items-center">
                        <div class="icon-circle bg-gold text-dark me-3 flex-shrink-0">
                            <i class="fa-solid fa-3"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">Upload Berkas</h5>
                            <p class="text-muted small mb-0">Unggah dokumen persyaratan yang diminta.</p>
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan -->
                <div class="col-lg-6">
                    @if($videos->isEmpty())
                        <!-- Fallback jika tidak ada video -->
                        <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden">
                            <img src="{{ asset('portal/images/tutorial_thumbnail.png') }}"
                                alt="Tutorial Thumbnail"
                                class="img-fluid object-fit-cover">
                        </div>
                    @else
                        @foreach($videos as $video)
                            <div class="ratio ratio-16x9 rounded-4 shadow-lg overflow-hidden mb-3">
                                <iframe src="{{ $video->embed_url }}"
                                        title="{{ $video->title }}"
                                        frameborder="0"
                                        width="100%" height="100%" loading="lazy"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allowfullscreen>
                                </iframe>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="py-6 bg-white position-relative reveal-up">
        <div class="container">
            <div class="text-center mb-5 reveal-up">
                <span class="text-green fw-bold text-uppercase tracking-wider">Pertanyaan Umum</span>
                <h2 class="display-5 fw-bold text-dark mt-2 font-playfair">
                Tanya Jawab (FAQ)
                </h2>
                <p class="lead text-muted mx-auto mt-3" style="max-width: 600px">
                Temukan jawaban untuk pertanyaan yang sering diajukan terkait pendaftaran santri baru.
                </p>
            </div>

            @if($faqs->isEmpty())
                <!-- Tampilan alternatif jika belum ada FAQ -->
                <p class="fs-5 fw-semibold text-gold mx-auto mt-4 px-3 py-2 rounded-3 bg-light border-start border-4 shadow-sm" style="max-width: 650px">
                        Saat ini belum tersedia
                </p>
            @else
                @php
                    $count = $faqs->count();
                    $half = ceil($count / 2);
                @endphp

                <div class="row justify-content-center reveal-up">
                    <div class="{{ $count <= 5 ? 'col-lg-8' : 'col-lg-10' }}">
                        <div class="accordion custom-accordion" id="faqAccordion">
                            <div class="row">
                                <!-- Kolom Kiri -->
                                <div class="{{ $count > 5 ? 'col-md-6' : 'col-12' }}">
                                    @foreach($faqs->slice(0, $count > 5 ? $half : $count) as $faq)
                                        <div class="accordion-item mb-3 rounded-4 shadow-sm overflow-hidden">
                                            <h2 class="accordion-header" id="heading{{ $loop->iteration }}">
                                                <button class="accordion-button collapsed px-4 py-3"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapse{{ $loop->iteration }}"
                                                        aria-expanded="false" aria-controls="collapse{{ $loop->iteration }}">
                                                    {{ $loop->iteration }}. {{ $faq->question }}
                                                </button>
                                            </h2>
                                            <div id="collapse{{ $loop->iteration }}" class="accordion-collapse collapse"
                                                aria-labelledby="heading{{ $loop->iteration }}" data-bs-parent="#faqAccordion">
                                                <div class="accordion-body px-4 py-3 text-muted">
                                                    {{ $faq->answer }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Kolom Kanan -->
                                @if($count > 5)
                                <div class="col-md-6">
                                    @foreach($faqs->slice($half) as $faq)
                                        <div class="accordion-item mb-3 rounded-4 shadow-sm overflow-hidden">
                                            <h2 class="accordion-header" id="heading{{ $loop->iteration + $half }}">
                                                <button class="accordion-button collapsed px-4 py-3"
                                                        type="button" data-bs-toggle="collapse"
                                                        data-bs-target="#collapse{{ $loop->iteration + $half }}"
                                                        aria-expanded="false" aria-controls="collapse{{ $loop->iteration + $half }}">
                                                    {{ $loop->iteration + $half }}. {{ $faq->question }}
                                                </button>
                                            </h2>
                                            <div id="collapse{{ $loop->iteration + $half }}" class="accordion-collapse collapse"
                                                aria-labelledby="heading{{ $loop->iteration + $half }}" data-bs-parent="#faqAccordion">
                                                <div class="accordion-body px-4 py-3 text-muted">
                                                    {{ $faq->answer }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Brosur Digital Section -->
    <section id="brosur" class="py-6 bg-green text-white position-relative overflow-hidden">
        <!-- Decor elements -->
        <div class="position-absolute top-0 end-0 bg-white opacity-05 rounded-circle translate-middle" style="width: 400px; height: 400px"></div>
        <div class="position-absolute bottom-0 start-0 bg-gold opacity-10 rounded-circle translate-middle" style="width: 300px; height: 300px"></div>

        <div class="container position-relative z-index-1">
            <div class="text-center mb-5 reveal-up">
                <span class="text-gold fw-bold text-uppercase tracking-wider">Informasi Lengkap</span>
                <h2 class="display-5 fw-bold text-white mt-2 font-playfair">
                    Brosur Digital
                </h2>
                <p class="lead text-white-50 mx-auto mt-3" style="max-width: 600px">
                    Unduh brosur resmi kami untuk mendapatkan informasi lengkap mengenai
                    program pendidikan, fasilitas, dan rincian biaya.
                </p>
            </div>

            <div class="row justify-content-center reveal-up" wire:ignore>
                <div class="col-lg-8">
                    @if($brosurs->isEmpty())
                        <div class="brochure-container p-3 p-md-4 rounded-4 shadow-lg text-center position-relative m-4">
                            <p class="fs-5 fw-semibold text-gold mx-auto mt-4 px-3 py-2 rounded-3 shadow-sm" style="max-width: 650px">
                            Saat ini belum tersedia brosur untuk ditampilkan
                            </p>
                        </div>
                    @else
                        @foreach($brosurs as $brosur)
                        <div class="brochure-container bg-white p-3 p-md-4 rounded-4 shadow-lg text-center position-relative m-4">
                            @php
                                $extension = pathinfo($brosur->file_path, PATHINFO_EXTENSION);
                            @endphp

                            @if(strtolower($extension) === 'pdf')
                                <!-- Preview PDF -->
                                <embed src="{{ asset('storage/' . $brosur->file_path) }}" 
                                    type="application/pdf" 
                                    class="w-100 rounded-3 shadow-sm mb-4" 
                                    style="height: 600px;" />
                            @else
                                <!-- Preview Image -->
                                <img src="{{ asset('storage/' . $brosur->file_path) }}" 
                                    alt="{{ $brosur->title }}" 
                                    class="img-fluid rounded-3 shadow-sm mb-4" 
                                    style="max-height: 900px; object-fit: contain" />
                            @endif
                            <div>
                                <button wire:click="downloadBrosur({{ $brosur->id }})"
                                    wire:target="downloadBrosur({{ $brosur->id }})"
                                    class="btn btn-green btn-lg rounded-pill px-5 fw-bold shadow-sm d-inline-flex align-items-center">

                                    <!-- Normal state -->
                                    <span wire:loading.remove wire:target="downloadBrosur({{ $brosur->id }})">
                                        <i class="fa-solid fa-download me-2"></i> Unduh
                                    </span>

                                    <!-- Loading state -->
                                    <span wire:loading wire:target="downloadBrosur({{ $brosur->id }})">
                                        <span class="spinner-border spinner-border-sm text-light me-2"></span> Mengunduh...
                                    </span>
                                </button>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="cta-section py-5 position-relative bg-white border-top border-light">
        <div class="container text-center reveal-up">
        <h2 class="h3 fw-bold mb-3 text-dark">Butuh Bantuan Pendaftaran?</h2>
        <p class="text-muted mb-4">
            Tim Panitia PSB kami siap membantu Anda setiap hari kerja.
        </p>
        <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank"
            class="btn btn-success btn-lg rounded-pill px-5 py-3 fw-bold shadow-sm d-inline-flex align-items-center">
            <i class="fa-brands fa-whatsapp fs-4 me-2"></i> Hubungi Kami
            (+{{ $whatsappNumber }})
        </a>
        </div>
    </section>
</div>