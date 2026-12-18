<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title .' - '. config('app.name') ?? config('app.name') }}</title>

    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png/jpg/jpeg/ico"/>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="{{ asset('plugins/fontawesome-free/css/all.min.css') }}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{ asset('plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('plugins/datatables-buttons/css/buttons.bootstrap4.min.css') }}">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="{{ asset('plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('dist/css/adminlte.min.css') }}">
    <style>
        .badge-hover {
            cursor: pointer;
        }

        .badge-hover:hover {
            background-color: #0056b3 !important; /* Warna latar belakang saat di-hover */
            color: white !important; /* Warna teks saat di-hover */
        }
        .small-box .inner p {
            margin: 5px 0;  /* Mengurangi jarak antar paragraf */
        }

        .small-box .inner h5 {
            margin: 10px 0;  /* Mengurangi jarak atas dan bawah untuk heading */
        }
    </style>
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
    <style>
        .alert-info-modern {
            background-color: #e8f4fd; /* biru pastel */
            color: #0c5460;
            border: 1px solid #b6e0fe;
        }
        .alert-success-modern {
            background-color: #e6f9ed; /* hijau pastel */
            color: #155724;
            border: 1px solid #b8e6c1;
        }
        .alert-warning-modern {
            background-color: #fff8e5; /* kuning pastel */
            color: #856404;
            border: 1px solid #ffe8a1;
        }
        .alert-danger-modern {
            background-color: #fdeaea; /* merah pastel */
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
    <style>
        .btn-icon {
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .btn-icon:hover {
            background-color: #e2e6ea; /* biru muda transparan */
            transform: scale(1.1);     /* sedikit membesar saat hover */
        }
    </style>
    <style>
        .header-icon-text {
            display: inline-flex;
            align-items: center;
            transition: color 0.3s ease, transform 0.3s ease;
            cursor: pointer;
        }

        .header-icon-text img {
            transition: transform 0.3s ease, filter 0.3s ease;
        }

        .header-icon-text:hover {
            color: #17a2b8; /* warna info Bootstrap */
            transform: translateY(-2px); /* sedikit naik */
        }

        .header-icon-text:hover img {
            transform: scale(1.2); /* membesar saat hover */
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3)); /* efek bayangan */
        }
    </style>
    <style>
        .card-modern {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: transform 0.2s ease;
        }
        .card-modern:hover {
            transform: translateY(-3px);
        }
        .card-modern .card-header {
            border-radius: 12px 12px 0 0;
            color: #fff;
        }

        /* Variasi warna header */
        .header-biodata {
            background: linear-gradient(90deg, #cce5ff, #e6f0ff);
            color: #004085;
        }
        .header-akademik {
            background: linear-gradient(90deg, #d4edda, #e9f7ef);
            color: #155724;
        }
        .header-orangtua {
            background: linear-gradient(90deg, #ffe5b4, #fff3cd);
            color: #8a6d3b;
        }
        .header-dokumen {
            background: linear-gradient(90deg, #f8d7da, #fde2e4);
            color: #721c24;
        }
        .header-pembayaran {
            background: linear-gradient(90deg, #e0d7f8, #f1e6ff);
            color: #4b0082;
        }

        .badge-modern {
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            transition: transform 0.2s ease;
        }
        .badge-modern:hover {
            transform: scale(1.1);
        }
    </style>
    <style>
        .box-profile {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            padding: 20px;
            background: #fff;
        }
        .profile-user-img {
            border: 3px solid #17a2b8; /* warna info */
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .profile-user-img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,0,0,0.25);
        }
        .profile-username {
            font-weight: 600;
            color: #343a40;
            margin-top: 12px;
        }
        .profile-register {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
    <style>
        .profile-username {
            font-weight: 700;
            color: #343a40;
            margin-top: 12px;
        }
        .profile-register {
            font-size: 0.9rem;
            color: #6c757d;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 6px;
        }
        .profile-register i {
            color: #17a2b8;
        }
        .badge-role {
            background-color: #b2f5ea;
            color: #0c5460;
            border-radius: 50px;
            padding: 3px 10px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 6px;
            display: inline-block;
        }
    </style>
    <style>
            .profile-username {
            font-weight: 700;
            font-size: 1.2rem;
            background: linear-gradient(90deg, #17a2b8, #6f42c1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
    <style>
        .list-group-modern .list-group-item {
            border: none;
            padding: 12px 16px;
            transition: background 0.2s ease;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        /* Background sesuai status */
        .list-group-modern .list-group-item.status-diterima {
            background: #e6ffed; /* hijau pastel */
        }
        .list-group-modern .list-group-item.status-pending {
            background: #fffbe6; /* kuning pastel */
        }
        .list-group-modern .list-group-item.status-ditolak {
            background: #f8f9fa; /* abu-abu lembut */
        }

        .list-group-modern .list-group-item:hover {
            background: #f1f1f1; /* hover tetap aktif */
        }
        .badge-modern {
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .btn-modern {
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 4px 10px;
            transition: all 0.2s ease;
        }
        .btn-modern:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 6px rgba(0,0,0,0.15);
        }
    </style>
    <style>
        .table-resume td.text-muted {
            width: 25%;       /* atur sesuai kebutuhan, misalnya 20–30% */
            white-space: nowrap; /* biar label tidak pecah ke bawah */
        }
        .table-resume td + td {
            width: 75%;       /* sisanya untuk value */
        }
    </style>
    <style>
        .preview-img {
        max-width: 200px;
        height: auto;
        }

        @media (max-width: 576px) {
        .preview-img {
            max-width: 100% !important;
        }
        }

        .skeleton-loader {
        width: 200px;
        height: 120px;
        background: #e0e0e0;
        border-radius: 4px;
        animation: pulse 1.5s infinite;
        }

        @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.4; }
        100% { opacity: 1; }
        }

        /* Fade-in effect */
        .fade-in {
        opacity: 0;
        animation: fadeIn 0.8s ease-in forwards;
        }

        @keyframes fadeIn {
        to { opacity: 1; }
        }
    </style>
    <style>
        @media (max-width: 767.98px) {
            .instansi-col {
                border-top: 1px solid #dee2e6; /* warna abu tipis */
                padding-top: 1rem;
                margin-top: 1rem;
            }
        }
    </style>
    @livewireStyles
</head>
<body class="hold-transition sidebar-mini layout-fixed text-sm">
    <div class="wrapper">
        <!-- Navbar -->
        <livewire:layout.navbar />

        <!-- Sidebar -->
        <livewire:layout.sidebar />

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <div class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <style>
                            .page-header {
                                margin-bottom: 1rem;
                            }
                            .page-title {
                                display: inline-block;
                                font-size: 1.6rem;
                                font-weight: 700;
                                text-transform: uppercase;
                                color: #fff;
                                background: linear-gradient(90deg, #667eea, #764ba2);
                                padding: .3rem .8rem;
                                border-radius: 6px;
                                box-shadow: 0 3px 8px rgba(0,0,0,0.2);
                                position: relative;
                                animation: slideIn 0.6s ease-out;
                                transition: transform 0.3s ease, box-shadow 0.3s ease;
                            }
                            .page-title:hover {
                                transform: translateY(-3px) scale(1.05);
                                box-shadow: 0 6px 15px rgba(0,0,0,0.25);
                            }
                            .page-title::after {
                                content: "";
                                position: absolute;
                                bottom: -6px;
                                left: 0;
                                width: 100%;
                                height: 3px;
                                background: linear-gradient(90deg, #667eea, #764ba2);
                                border-radius: 3px;
                                opacity: 0;
                                transition: opacity 0.3s ease;
                            }
                            .page-title:hover::after {
                                opacity: 1;
                            }
                            .page-info {
                                display: block;
                                margin-top: .4rem;
                                font-size: .95rem;
                                color: #6c757d;
                                animation: fadeUp 0.8s ease-out;
                            }

                            @keyframes slideIn {
                                from { transform: translateX(-20px); opacity: 0; }
                                to { transform: translateX(0); opacity: 1; }
                            }
                            @keyframes fadeUp {
                                from { transform: translateY(10px); opacity: 0; }
                                to { transform: translateY(0); opacity: 1; }
                            }
                        </style>

                        <div class="col-sm-6 page-header">
                            <h1 class="page-title">{{ $title ?? '' }}</h1>
                            <span class="page-info">{{ $infoPage ?? '' }}</span>
                        </div>
                        @isset($breadcrumb)
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                                    <li class="breadcrumb-item active">{{ $breadcrumb }}</li>
                                </ol>
                            </div>
                        @endisset
                    </div>
                </div>
            </div>
            <!-- /.content-header -->
            {{ $slot }}
            <a href="https://wa.me/{{ $whatsappNumber }}" target="_blank" class="btn btn-success btn-xs whatsapp-button" role="button" aria-label="Chat with us on WhatsApp"> 
                <i class="fab fa-whatsapp"></i> Hubungi Kami
            </a>
        </div>
        <!-- Footer -->
        <livewire:layout.footer />
    </div>

    <!-- jQuery -->
    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- SweetAlert2 -->
    <script src="{{ asset('plugins/sweetalert2/sweetalert2.min.js') }}"></script>
    <!-- DataTables  & Plugins -->
    <script src="{{ asset('plugins/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/dataTables.buttons.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.html5.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.print.min.js') }}"></script>
    <script src="{{ asset('plugins/datatables-buttons/js/buttons.colVis.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('dist/js/adminlte.min.js') }}"></script>

    {{-- datatable --}}
    {{-- <script>
        $(function () {
            $("#pendaftaran").DataTable({
                "responsive": false,
                "lengthChange": true,
                "autoWidth": false,
            });
        });
    </script> --}}
    
    {{-- tabs --}}
    <script>
        $(document).ready(function() {
            // Mengaktifkan tab berdasarkan hash di URL saat halaman dimuat
            var hash = window.location.hash;
            if (hash) {
                $('.nav-tabs a[href="' + hash + '"]').tab('show');
            } else {
                // Jika hash tidak ada di URL, aktifkan tab default
                $('.nav-tabs a[href="#resume-santri"]').tab('show');
            }
        
            // Mengaktifkan tab saat hash di URL berubah
            $(window).on('hashchange', function() {
                var newHash = window.location.hash;
                if (newHash) {
                    $('.nav-tabs a[href="' + newHash + '"]').tab('show');
                }
            });
        });
    </script>
    
    {{-- notification --}}
    <script>
        document.addEventListener('notification', event => {
            if (Array.isArray(event.detail) && event.detail.length > 0) {
                const { type, message } = event.detail[0];
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: type || 'info',
                    title: message || 'No message provided',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                console.error('Event detail is not an array or is empty:', event.detail);
            }
        });
    </script>

    {{-- welcome modal --}}
    <script>
        $(document).ready(function(){
            // Show modal on page load
            $('#welcomeModal').modal('show');
        });
    </script>

    {{-- jadwal --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Livewire.on('show-jadwal-modal', function() {
                $('#jadwalSantriModal').modal('show');
            });
        
            Livewire.on('hide-jadwal-modal', function() {
                $('#jadwalSantriModal').modal('hide');
            });
        });
    </script>

    {{-- document show --}}
    <script>
        $('#documentModal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget);
            var filepath = button.data('filepath');
            var filename = button.data('filename');
            var filetype = button.data('filetype').toLowerCase();

            var modal = $(this);
            modal.find('.modal-title').text(filename);

            // Reset semua konten
            modal.find('#documentImage').hide();
            modal.find('#documentPdf').hide();
            modal.find('#noPreviewMessage').hide();
            modal.find('#openNewTabButton').hide();

            if (['jpg','jpeg','png','gif','jfif'].includes(filetype)) {
                modal.find('#documentImage').attr('src', filepath).show();
            } else if (filetype === 'pdf') {
                modal.find('#documentPdf').attr('src', filepath).show();
                modal.find('#openNewTabButton').attr('href', filepath).show();
            } else {
                modal.find('#noPreviewMessage').show();
            }

            // Atur tombol download
            modal.find('#downloadButton').attr('href', filepath).attr('download', filename);
        });
    </script>

    @livewireScripts
</body>
</html>
