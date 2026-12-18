<x-slot name="title">
    {{ __('Pendaftaran Santri') }} {{ $tahunAjaranName }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-danger text-xs text-bold text-uppercase">"Pilih Lembaga yang akan didaftar"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Pendaftaran Santri') }}
</x-slot>



<section class="content">
    <style>
        .small-box-modern {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            color: #fff;
            position: relative;
            overflow: hidden;
        }
        .small-box-modern:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 18px rgba(0,0,0,0.25);
        }
        .small-box-modern .inner h5 {
            font-weight: 700;
            font-size: 1.2rem;
        }
        .small-box-modern .progress {
            height: 6px;
            border-radius: 4px;
            background: rgba(255,255,255,0.3);
            margin-top: 6px;
        }
        .small-box-modern .progress-bar {
            background: #fff;
        }
        .small-box-modern .icon {
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 2rem;
            opacity: 0.3;
        }
    </style>
    <div class="container-fluid">
        <div class="row">
            @foreach($pendaftaranData as $index => $instansi)
                <div class="col-12 col-sm-6 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm border-0 rounded-lg 
                                hover-card text-white" 
                        style="background: linear-gradient(135deg,#667eea,#764ba2);">
                        <div class="card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="fw-bold mb-2">{{ $instansi['name'] }}</h5>
                                <p class="mb-1">Total: {{ $instansi['total_pendaftar'] }}</p>
                                <span class="badge bg-warning text-dark">Pending: {{ $instansi['total_pending'] }}</span>
                                <span class="badge bg-success">Diterima: {{ $instansi['total_diterima'] }}</span>
                                <p class="mt-2 mb-0">Status: <b>{{ $instansi['status'] }}</b></p>
                            </div>
                            <a href="{{ route('form.pendaftaran', ['instansi_id' => $instansi['id'], 'redirectUrl' => route('pendaftaran')]) }}" 
                            class="btn btn-light btn-sm mt-3 fw-bold">
                                Daftar <i class="fas fa-arrow-circle-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <style>
            .hover-card {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }
            .hover-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 18px rgba(0,0,0,0.25);
            }
        </style>
    </div>
</section>