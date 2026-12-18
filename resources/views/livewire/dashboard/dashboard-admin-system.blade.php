<style>
    .dashboard-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }
    .icon-circle {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display:flex;
        align-items:center;
        justify-content:center;
    }
</style>
<div class="row">
    @php 
        $colors = [
            'linear-gradient(135deg, #667eea 0%, #764ba2 100%)',
            'linear-gradient(135deg, #42e695 0%, #3bb2b8 100%)',
            'linear-gradient(135deg, #ff6a00 0%, #ee0979 100%)',
            'linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%)',
        ];
    @endphp

    @foreach($pendaftaranData as $index => $instansi)
        <div class="col-lg-3 col-6 mb-4">
            <div class="card dashboard-card shadow-sm rounded h-100" style="background: {{ $colors[$index % count($colors)] }};">
                <div class="card-body text-white d-flex flex-column justify-content-between">
                    <div>
                        <h4 class="font-weight-bold mb-1">{{ $instansi['total_pendaftar'] }}</h4>
                        <p class="mb-1">Pendaftar</p>
                        <small>Pending: {{ $instansi['total_pending'] }} | Diterima: {{ $instansi['total_diterima'] }}</small>
                        <div class="progress mt-2" style="height: 6px;">
                            @php
                                $total = max(1, $instansi['total_pendaftar']);
                                $acceptedPercent = ($instansi['total_diterima'] / $total) * 100;
                            @endphp
                            <div class="progress-bar bg-light" role="progressbar" style="width: {{ $acceptedPercent }}%"></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="icon-circle bg-white text-dark">
                            <i class="fas fa-user-check fa-lg"></i>
                        </div>
                        <a href="{{ route('data.pendaftaran') }}" class="stretched-link text-white font-weight-bold">
                            {{ $instansi['name'] }} <i class="fas fa-arrow-circle-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>