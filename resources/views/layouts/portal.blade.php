<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PSB | Miftahul Ulum Jogoloyo</title>
  <!-- SEO Meta Tags & Favicon -->
  <meta name="description"
    content="Penerimaan Santri Baru (PSB) Yayasan Pondok Pesantren Miftahul Ulum Jogoloyo Demak. Daftarkan diri Anda sekarang untuk bergabung bersama kami." />
  <meta name="keywords"
    content="Miftahul Ulum, Jogoloyo Demak, Pondok Pesantren, Pendaftaran Santri Baru, PSB 2026, Sekolah Islam" />
  <link rel="icon" type="image/png" href="{{ asset('portal/images/logo.png') }}" />
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap"
    rel="stylesheet" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="{{ asset('portal/style.css') }}" />
  <style>
    html {
      scroll-behavior: smooth;
    }
      /* Tombol accordion clean */
      .accordion-button {
          background: #fff;        /* putih bersih */
          color: #006400;          /* teks hijau brand */
          font-weight: 600;
          box-shadow: none;        /* hilangkan shadow default */
      }
      /* Saat terbuka */
      .accordion-button:not(.collapsed) {
          color: #228B22;          /* hijau lebih terang */
          background: #fff;        /* tetap putih */
          border-bottom: 2px solid #cfa858; /* aksen gold tipis di bawah */
      }
      /* Ikon panah */
      .accordion-button::after {
          color: #006400;          /* panah hijau */
      }
      /* Isi jawaban */
      .accordion-body {
          border-left: 3px solid #cfa858; /* aksen gold tipis */
          background: #fff;               /* putih bersih */
      }
  </style>
</head>

<body>
  <!-- Navigation -->
  <nav class="navbar navbar-expand-lg fixed-top py-3 {{ request()->routeIs('status-pendaftaran') ? 'bg-dark-green shadow-sm' : '' }}" id="mainNav">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('welcome') }}">
        <div class="logo-icon d-flex align-items-center me-2">
          <img src="{{ asset('portal/images/logo.png') }}" alt="Logo" class="logo-img" />
        </div>
        <div class="logo-text d-flex flex-column justify-content-center text-center">
          <img src="{{ asset('portal/images/gambar.png') }}" alt="logo-arabic" class="logo-arabic" />
          <small class="yayasan-text text-gold fw-bold text-uppercase">YAYASAN PONDOK PESANTREN</small>
          <small class="yayasan-text text-gold fw-bold text-uppercase">MIFTAHUL ULUM JOGOLOYO DEMAK</small>
        </div>
      </a>
      <button class="navbar-toggler text-white border-0" type="button" data-bs-toggle="collapse"
        data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <i class="fa-solid fa-bars fs-3"></i>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link" href="{{ request()->routeIs('welcome') ? '#hero' : route('welcome').'#hero' }}">
              Beranda
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ request()->routeIs('welcome') ? '#jadwal' : route('welcome').'#jadwal' }}">
              Jadwal
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ request()->routeIs('welcome') ? '#tutorial' : route('welcome').'#tutorial' }}">
              Panduan
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ request()->routeIs('welcome') ? '#brosur' : route('welcome').'#brosur' }}">
              Brosur
            </a>
          </li>
          <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
            <a class="btn btn-outline-gold rounded-pill px-4 py-2 fw-semibold me-2" href="{{ route('status-pendaftaran') }}">
              Cek Status
            </a>
          </li>
          <li class="nav-item mt-2 mt-lg-0">
            @auth
                <a class="btn btn-gold rounded-pill px-4 py-2 fw-semibold" href="{{ url('/dashboard') }}">
                  {{ Str::limit(Auth::user()->name, 12) }}
                </a>
            @else
                <a class="btn btn-gold rounded-pill px-4 py-2 fw-semibold" href="{{ route('login') }}">
                  <i class="fa-solid fa-user-lock me-2"></i>Login
                </a>
            @endauth
          </li>
        </ul>
      </div>
    </div>
  </nav>

  {{$slot}}

  <!-- Footer -->
  <footer class="footer bg-dark-green text-white pt-6 pb-4">
    <div class="container mt-4">
      <div class="row g-4 mb-5">
        <div class="col-lg-5 pe-lg-5">
          <a class="navbar-brand fw-bold d-flex align-items-center mb-4" href="index.html#hero">
            <div class="logo-icon me-2 rounded-circle d-flex align-items-center justify-content-center"
              style="width: 45px; height: 45px">
              <img src="{{ asset('portal/images/logo.png') }}" alt="Logo" class="logo-img" />
            </div>
            <div class="logo-text d-flex flex-column justify-content-center text-center">
              <img src="{{ asset('portal/images/gambar.png') }}" alt="logo-arabic" class="logo-arabic" />
              <small class="yayasan-text text-gold fw-bold text-uppercase">YAYASAN PONDOK PESANTREN</small>
              <small class="yayasan-text text-gold fw-bold text-uppercase">MIFTAHUL ULUM JOGOLOYO DEMAK</small>
            </div>
          </a>
          @if($footer?->slogan)
          <p class="text-white-50 mb-4 pe-lg-4 lh-lg">
            {{ $footer->slogan }}
          </p>
          @endif
          <div class="social-links d-flex gap-3">
              @if($footer?->facebook)
              <a href="{{ $footer->facebook }}" target="_blank"
                class="social-icon bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-white transition">
                  <i class="fa-brands fa-facebook-f"></i>
              </a>
              @endif

              @if($footer?->youtube)
              <a href="{{ $footer->youtube }}" target="_blank"
                class="social-icon bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-white transition">
                  <i class="fa-brands fa-youtube"></i>
              </a>
              @endif

              @if($footer?->instagram)
              <a href="{{ $footer->instagram }}" target="_blank"
                class="social-icon bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-white transition">
                  <i class="fa-brands fa-instagram"></i>
              </a>
              @endif

              @if($footer?->website)
              <a href="{{ $footer->website }}" target="_blank"
                class="social-icon bg-white bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-white transition">
                  <i class="fa-solid fa-globe"></i>
              </a>
              @endif
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <h5 class="fw-bold mb-4 text-gold text-uppercase tracking-wider fs-6">
            Tautan Cepat
          </h5>
          <ul class="list-unstyled footer-links">
            <li class="mb-3">
              <a href="/"
                class="text-white-50 text-decoration-none transition hover-text-gold d-inline-flex align-items-center"><i
                  class="fa-solid fa-chevron-right fs-xs me-2 text-gold"></i>
                Beranda</a>
            </li>
            <li class="mb-3">
              <a href="{{ route('status-pendaftaran') }}"
                class="text-white-50 text-decoration-none transition hover-text-gold d-inline-flex align-items-center"><i
                  class="fa-solid fa-chevron-right fs-xs me-2 text-gold"></i>
                Cek Status Pendaftaran</a>
            </li>
            <li class="mb-3">
              <a href="{{ route('register') }}"
                class="text-white-50 text-decoration-none transition hover-text-gold d-inline-flex align-items-center"><i
                  class="fa-solid fa-chevron-right fs-xs me-2 text-gold"></i>
                Daftar Sekarang</a>
            </li>
            <li class="mb-3">
              <a href="{{ route('login') }}"
                class="text-white-50 text-decoration-none transition hover-text-gold d-inline-flex align-items-center"><i
                  class="fa-solid fa-chevron-right fs-xs me-2 text-gold"></i>
                Login Akun</a>
            </li>
          </ul>
        </div>
        <div class="col-lg-4 col-md-6">
          <h5 class="fw-bold mb-4 text-gold text-uppercase tracking-wider fs-6">
            Tempat Pendaftaran & Kontak
          </h5>
          @if($footer?->alamat)
            <div class="d-flex align-items-start mb-3">
              <i class="fa-solid fa-location-dot text-gold mt-1 me-3 fs-5"></i>
              <p class="text-white-50 mb-0">
                  <strong>SEKRETARIAT</strong><br />
                  {{ $footer->alamat }}
              </p>
            </div>
          @endif
          <div class="d-flex align-items-start mb-3">
            <i class="fa-solid fa-phone text-gold mt-1 me-3 fs-5"></i>
            <p class="text-white-50 mb-0">
              <strong>PANITIA PSB</strong><br />+{{ $whatsappNumber }}
            </p>
          </div>
          @if($footer?->email)
            <div class="d-flex align-items-start">
              <i class="fa-solid fa-envelope text-gold mt-1 me-3 fs-5"></i>
              <p class="text-white-50 mb-0">{{ $footer->email }}</p>
            </div>
          @endif
        </div>
      </div>
      <hr class="border-secondary opacity-25 my-4" />
      <div class="row align-items-center text-center text-md-start">
        <div class="col-md-6 mb-3 mb-md-0">
          <p class="text-white-50 mb-0 small">
            &copy; {{ date('Y') }} IT MIFTAHUL ULUM JOGOLOYO. All rights reserved.
          </p>
        </div>
        <div class="col-md-6 text-md-end">
          <p class="text-white-50 mb-0 small">
            Powered by Miftahul Ulum Tech
          </p>
        </div>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <!-- Custom Script -->
  <script src="{{ asset('portal/script.js') }}"></script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {
      const sections = document.querySelectorAll("section[id]");
      const navLinks = document.querySelectorAll("#mainNav .nav-link");

      const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          navLinks.forEach(link => {
            link.classList.remove("active");
            if (link.getAttribute("href") === "#" + entry.target.id) {
              link.classList.add("active");
            }
          });
        }
      });
    }, { threshold: 0.2 }); // 20% terlihat sudah aktif

      sections.forEach(section => observer.observe(section));
    });
  </script>

  <!-- Floating WhatsApp Button -->
  <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="floating-wa">
    <i class="fa-brands fa-whatsapp"></i>
    <span class="wa-tooltip">Butuh bantuan? Chat kami</span>
  </a>
  <!-- Back to Top Button -->
  <a href="#" class="back-to-top" id="backToTop">
    <i class="fa-solid fa-chevron-up"></i>
  </a>
</body>

</html>