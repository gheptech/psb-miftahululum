<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>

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
            background-color: #0056b3 !important;
            color: white !important;
        }

        .small-box .inner p {
            margin: 4px 0;
        }

        .small-box .inner h5 {
            margin: 8px 0;
        }

        /* Ruang aman di bawah konten agar tombol WA floating tidak menutupi tombol/pagination */
        .content-wrapper {
            padding-bottom: 72px;
        }

        .whatsapp-button {
            position: fixed;
            bottom: 16px;
            right: 16px;
            z-index: 1030;
            background-color: #25D366;
            color: #fff !important;
            padding: 9px 16px;
            border-radius: 999px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.18);
            transition: background-color 0.2s ease, transform 0.2s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
        }

        .whatsapp-button:hover {
            background-color: #1ebe5b;
            transform: translateY(-2px);
        }

        .whatsapp-button i {
            font-size: 1.05rem;
        }

        @media (max-width: 575.98px) {
            .whatsapp-button {
                bottom: 12px;
                right: 12px;
                padding: 8px 13px;
                font-size: 0.78rem;
            }
        }

        .alert-info-modern {
            background-color: #e8f4fd;
            color: #0c5460;
            border: 1px solid #b6e0fe;
        }
        .alert-success-modern {
            background-color: #e6f9ed;
            color: #155724;
            border: 1px solid #b8e6c1;
        }
        .alert-warning-modern {
            background-color: #fff8e5;
            color: #856404;
            border: 1px solid #ffe8a1;
        }
        .alert-danger-modern {
            background-color: #fdeaea;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .btn-icon {
            transition: background-color 0.2s ease, transform 0.2s ease;
        }
        .btn-icon:hover {
            background-color: #e9ecef;
            transform: translateY(-1px);
        }

        .header-icon-text {
            display: inline-flex;
            align-items: center;
            transition: color 0.2s ease;
            cursor: pointer;
        }
        .header-icon-text img {
            transition: transform 0.2s ease;
        }
        .header-icon-text:hover {
            color: #17a2b8;
        }
        .header-icon-text:hover img {
            transform: scale(1.1);
        }

        .card-modern {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.06);
            transition: box-shadow 0.2s ease;
        }
        .card-modern:hover {
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.1);
        }
        .card-modern .card-header {
            border-radius: 12px 12px 0 0;
        }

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

        .box-profile {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
            padding: 20px;
            background: #fff;
        }
        .profile-user-img {
            border: 3px solid #17a2b8;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
            transition: transform 0.25s ease;
        }
        .profile-user-img:hover {
            transform: scale(1.04);
        }
        .profile-username {
            font-weight: 700;
            font-size: 1.15rem;
            margin-top: 12px;
            color: #2c3e50;
            word-break: break-word;
        }
        .profile-register {
            font-size: 0.875rem;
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

        .list-group-modern .list-group-item {
            border: none;
            padding: 12px 14px;
            transition: background 0.2s ease;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .list-group-modern .list-group-item.status-diterima {
            background: #e6ffed;
        }
        .list-group-modern .list-group-item.status-pending {
            background: #fffbe6;
        }
        .list-group-modern .list-group-item.status-ditolak {
            background: #f8f9fa;
        }
        .list-group-modern .list-group-item:hover {
            background: #f1f3f5;
        }

        .badge-modern {
            border-radius: 50px;
            padding: 4px 12px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            display: inline-flex;
            align-items: center;
            gap: 5px;
            white-space: nowrap;
        }

        .btn-modern {
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 8px;
            padding: 4px 10px;
            transition: all 0.2s ease;
        }
        .btn-modern:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.12);
        }

        .table-resume td.text-muted {
            width: 30%;
            white-space: nowrap;
        }
        .table-resume td + td {
            width: 70%;
            word-break: break-word;
        }
        @media (max-width: 575.98px) {
            .table-resume td.text-muted {
                width: 40%;
                white-space: normal;
            }
            .table-resume td + td {
                width: 60%;
            }
        }

        .resume-item-link {
            display: inline-flex;
            align-items: flex-start;
            gap: 6px;
            text-align: left;
            white-space: normal;
            line-height: 1.4;
            padding: 2px 0;
            font-weight: 500;
        }
        .resume-item-link:hover {
            text-decoration: underline;
        }

        .upload-item-card {
            border: 1px solid #e9ecef;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 14px;
            background-color: #fcfcfd;
        }

        .preview-img {
            max-width: 200px;
            max-height: 220px;
            object-fit: contain;
            height: auto;
            border: 1px solid #dee2e6;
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
            border-radius: 6px;
            animation: pulse 1.5s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.4; }
            100% { opacity: 1; }
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.5s ease-in forwards;
        }
        @keyframes fadeIn {
            to { opacity: 1; }
        }

        @media (max-width: 767.98px) {
            .instansi-col {
                border-top: 1px solid #dee2e6;
                padding-top: 1rem;
                margin-top: 1rem;
            }
        }

        .page-header {
            margin-bottom: 0.5rem;
        }
        .page-title {
            display: inline-block;
            font-size: clamp(1.05rem, 2.2vw, 1.4rem);
            font-weight: 700;
            text-transform: uppercase;
            color: #fff;
            background: linear-gradient(90deg, #667eea, #764ba2);
            padding: .35rem .85rem;
            border-radius: 8px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.14);
            margin-bottom: 0;
        }
        .page-info {
            display: block;
            margin-top: .35rem;
            font-size: .85rem;
            color: #6c757d;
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
                    <div class="row mb-2 align-items-center">
                        <div class="col-sm-6 page-header">
                            <h1 class="page-title">{{ $title ?? '' }}</h1>
                            @if(isset($infoPage) && trim((string) $infoPage) !== '')
                                <span class="page-info">{{ $infoPage }}</span>
                            @endif
                        </div>
                        @isset($breadcrumb)
                            <div class="col-sm-6">
                                <ol class="breadcrumb float-sm-right mb-0">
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
            var filename = button.data('filename') || 'Dokumen';
            var filetype = (button.data('filetype') || '').toString().toLowerCase();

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
