<style>
    .small-box {
        border-radius: 12px;
        overflow: hidden;
        position: relative;
        color: #fff;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .small-box:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.25);
    }
    .small-box .inner h4 {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: .25rem;
    }
    .small-box .inner p {
        margin: 0;
        font-size: .9rem;
        opacity: .9;
    }
    .small-box .icon {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 3rem;
        opacity: 0.15;
    }
    .small-box-footer {
        display: block;
        padding: .5rem;
        text-align: center;
        font-weight: 600;
        background: rgba(0,0,0,0.15);
        color: #fff;
        text-decoration: none;
        transition: background 0.2s ease;
    }
    .small-box-footer:hover {
        background: rgba(0,0,0,0.3);
    }

    /* contoh gradient background */
    .bg-maroon { background: linear-gradient(135deg, #6a0572, #ab3c74); }
    .bg-info   { background: linear-gradient(135deg, #36d1dc, #5b86e5); }
    .bg-success{ background: linear-gradient(135deg, #11998e, #38ef7d); }
    .bg-primary{ background: linear-gradient(135deg, #667eea, #764ba2); }
</style>
<div class="row">
    @foreach($pendaftaranData as $index => $instansi)
    <div class="col-12 col-sm-6 col-lg-3 mb-3">
        <div class="small-box bg-maroon h-100 mb-0 d-flex flex-column justify-content-between">
            <div class="inner">
                <h4 class="mt-1 text-bold">PENDAFTAR: {{ $instansi['total_pendaftar'] }}</h4>
                <p class="m-0 text-sm">Pending: {{ $instansi['total_pending'] }}</p>
                <p class="m-0 text-sm">Diterima: {{ $instansi['total_diterima'] }}</p>
                <p class="m-0 text-sm">Status Pendaftaran: <b>{{ $instansi['status'] }}</b></p>
            </div>
            <div class="icon">
                <i class="ion ion-person-add"></i>
            </div>
            <a href="{{ route('data.pendaftaran') }}" class="small-box-footer"> 
                {{ Auth::user()->instansi?->name ?? $instansi['name'] }} 
                <i class="fas fa-arrow-circle-right"></i> 
            </a>
        </div>
    </div>
    @endforeach

    @foreach($pendaftaranJurusan as $data)
        <div class="col-12 col-sm-6 col-lg-3 mb-3">
            <div class="small-box bg-info h-100 mb-0 d-flex flex-column justify-content-between" style="min-height: 150px;">
                <div class="inner">
                    <h4 class="mt-1 text-bold">REKAP JURUSAN</h4>
                    <p class="m-0 text-sm text-bold">{{ $data['name'] }}</p>
                    <p class="m-0 text-sm">{{ $data['judul'] }} Pi : {{ $data['pspt_pi'] }}</p>
                    <p class="m-0 text-sm">{{ $data['judul'] }} Pa : {{ $data['pspt_pa'] }}</p>
                </div>
                <div class="icon">
                    <i class="ion ion-person-add"></i>
                </div>
                <a href="{{ route('data.pendaftaran') }}" class="small-box-footer"> 
                    TOTAL : {{ $data['total'] }}
                </a>
            </div>
        </div>
    @endforeach

    <div class="col-12 col-sm-6 col-lg-3 mb-3">
        <div class="small-box bg-success h-100 mb-0 d-flex flex-column justify-content-between" style="min-height: 150px;">
            <div class="inner">
                <h4 class="mt-1 text-bold">PENDAFTARAN SANTRI</h4>
                <p>Form Pendaftaran</p>
            </div>
            <div class="icon">
                <i class="far fa-file"></i>
            </div>
            <a href="{{ route('pendaftaran') }}" class="small-box-footer">
                Buka Form <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3 mb-3">
        <div class="small-box bg-primary h-100 mb-0 d-flex flex-column justify-content-between" style="min-height: 150px;">
            <div class="inner">
                <h4 class="mt-1 text-bold">JURUSAN</h4>
                <p>Pengaturan Jurusan</p>
            </div>
            <div class="icon">
                <i class="fas fa-code-branch"></i>
            </div>
            <a href="{{ route('jurusan') }}" class="small-box-footer">
                Kelola Jurusan <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3 mb-3">
        <div class="small-box bg-primary h-100 mb-0 d-flex flex-column justify-content-between" style="min-height: 150px;">
            <div class="inner">
                <h4 class="mt-1 text-bold">DOKUMEN</h4>
                <p>Pengaturan Dokumen</p>
            </div>
            <div class="icon">
                <i class="fas fa-file"></i>
            </div>
            <a href="{{ route('document') }}" class="small-box-footer">
                Kelola Dokumen <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-3 mb-3">
        <div class="small-box bg-primary h-100 mb-0 d-flex flex-column justify-content-between" style="min-height: 150px;">
            <div class="inner">
                <h4 class="mt-1 text-bold">PEMBAYARAN</h4>
                <p>Pengaturan Pembayaran</p>
            </div>
            <div class="icon">
                <i class="fas fa-wallet"></i>
            </div>
            <a href="{{ route('payment') }}" class="small-box-footer">
                Kelola Pembayaran <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>