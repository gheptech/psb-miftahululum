<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png/jpg/jpeg/ico"/>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">

    <style>
        .whatsapp-button {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
            background-color: #25D366;
            color: white;
            padding: 10px 20px;
            border-radius: 30px;
            text-align: center;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
        }
    
        .whatsapp-button:hover {
            background-color: #22C35E;
        }
    
        .whatsapp-button i {
            font-size: 18px;
            margin-right: 5px;
        }
    </style>

    @livewireStyles
</head>
<body class="hold-transition login-page">
    {{ $slot }}

    <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="btn btn-success btn-xs whatsapp-button" role="button" aria-label="Chat with us on WhatsApp"> 
        <i class="fab fa-whatsapp"></i> Hubungi Kami
    </a>

    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

    @livewireScripts
</body>
</html>
