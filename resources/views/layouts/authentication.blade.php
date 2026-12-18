<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSB | Miftahul Ulum Jogoloyo</title>
        <!-- SEO Meta Tags & Favicon -->
    <meta name="description" content="Penerimaan Santri Baru (PSB) Yayasan Pondok Pesantren Miftahul Ulum Jogoloyo Demak. Daftarkan diri Anda sekarang untuk bergabung bersama kami.">
    <meta name="keywords" content="Miftahul Ulum, Jogoloyo Demak, Pondok Pesantren, Pendaftaran Santri Baru, PSB 2026, Sekolah Islam">
    <link rel="icon" type="image/png" href="{{ asset('portal/images/logo.png') }}">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('portal/style.css') }}">
    <style>
      .auth-card img {
        transition: transform 0.3s ease; /* animasi halus */
      }

      .auth-card a:hover img {
        transform: scale(1.05); /* membesar sedikit */
      }
      .alert {
        display: flex;
        align-items: center;        /* vertikal rata tengah */
        justify-content: space-between;
      }

      .alert .btn-close {
        width: 0.75rem;             /* ukuran kecil */
        height: 0.75rem;
        font-size: 0.75rem;
        padding: 0;
        margin-left: auto;          /* dorong ke kanan */
        /* position: relative; */
        top: 1px;                   /* geser tipis ke bawah */
      }
    </style>
</head>
<body>

    <div class="auth-page">
        <div class="auth-bg"></div>
        
        <div class="container position-relative z-index-1">
            {{ $slot }}
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom Script -->
    <script src="{{ asset('portal/script.js') }}"></script>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="floating-wa">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="wa-tooltip">Butuh bantuan? Chat kami</span>
    </a>
</body>
</html>


