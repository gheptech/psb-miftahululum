<!-- Status Check Section -->
<section class="status-page-section min-vh-100 d-flex align-items-center position-relative py-6 mt-5">
    <!-- Decor elements -->
    <div class="position-absolute top-0 end-0 bg-green opacity-05 rounded-circle translate-middle" style="width: 500px; height: 500px; z-index: 0;"></div>
    <div class="position-absolute bottom-0 start-0 bg-gold opacity-10 rounded-circle translate-middle" style="width: 400px; height: 400px; z-index: 0;"></div>

    <div class="container position-relative z-index-1">
        <div class="text-center mb-5">
            <span class="text-green fw-bold text-uppercase tracking-wider">Lacak Pendaftaran</span>
            <h2 class="display-5 fw-bold text-dark mt-2 font-playfair">Cek Status Registrasi</h2>
            <p class="lead text-muted mx-auto mt-3" style="max-width: 600px;">Masukkan Nomor Pendaftaran atau NIK
                Anda untuk melihat progres pendaftaran santri baru.</p>
        </div>
        
        <div class="row justify-content-center" style="transition-delay: 0.1s;">
            <div class="col-lg-6 col-md-8">
                <!-- Search Card -->
                <div class="card border-0 shadow-lg rounded-4 overflow-hidden mb-4 bg-white">
                    <div class="card-body p-4 p-md-5">
                        <form wire:submit.prevent="cekStatus">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-dark mb-2">Nomor Pendaftaran / NIK</label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text bg-light border-end-0 text-muted">
                                        <i class="fa-solid fa-id-card"></i>
                                    </span>
                                    <input type="text" wire:model="search" class="form-control bg-light border-start-0 ps-0"
                                        placeholder="Contoh: 332101234567890" required>
                                </div>
                                <div class="form-text mt-2">
                                    <i class="fa-solid fa-circle-info me-1"></i>
                                    Gunakan 16 digit NIK atau Nomor Pendaftaran yang Anda dapatkan saat registrasi.
                                </div>
                            </div>
                            <button type="submit"
                                    class="btn btn-green btn-lg w-100 rounded-pill fw-bold shadow-sm d-flex justify-content-center align-items-center">
                                <!-- Teks normal -->
                                <span wire:loading.remove>
                                    <i class="fa-solid fa-magnifying-glass me-2"></i> Cek Status Sekarang
                                </span>
                                <!-- Spinner otomatis muncul saat loading -->
                                <div wire:loading class="spinner-border spinner-border-sm text-light ms-2" role="status">
                                    <span class="visually-hidden">Loading...</span>
                                </div>
                            </button>
                        </form>
                        <!-- Alert Error -->
                        @if (session()->has('error'))
                            <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center mt-3" role="alert">
                                <i class="fa-solid fa-triangle-exclamation me-2"></i>
                                <span class="flex-grow-1">{{ session('error') }}</span>
                                <button type="button" class="btn-close btn-sm ms-2" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Card -->
        @if ($pendaftarans && $pendaftarans->isNotEmpty())
            <div class="row justify-content-center mt-2" id="resultContainer">
                <div class="col-lg-10">
                    <div class="alert alert-success border-0 bg-green text-white shadow-lg rounded-4 p-4 mb-4 d-flex align-items-center">
                        <i class="fa-solid fa-circle-check fs-2 me-3"></i>
                        <div>
                            <h4 class="fw-bold mb-1">Pencarian Berhasil</h4>
                            <p class="mb-0 text-white-50">
                                Ditemukan {{ $pendaftarans->count() }} data pendaftaran terkait dengan NIK/Nomor
                                <strong class="text-white">{{ $search }}</strong>.
                            </p>
                        </div>
                    </div>

                    <!-- Result -->
                    @foreach ($pendaftarans as $pendaftaran)
                        <div class="card shadow-sm rounded-4 overflow-hidden bg-white border-top border-gold border-4 mb-4">
                            <div class="card-header bg-white border-0 p-4 pb-0 d-flex justify-content-between align-items-center">
                                <h4 class="fw-bold text-dark mb-0">
                                    <i class="fa-solid fa-laptop-code text-gold me-2"></i>
                                    {{ $pendaftaran->instansi->name }}
                                </h4>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-semibold d-flex align-items-center"
                                            wire:click="downloadFormulirPdf({{ $pendaftaran->id }})">

                                        <!-- Teks normal -->
                                        <span wire:loading.remove wire:target="downloadFormulirPdf({{ $pendaftaran->id }})">
                                            <i class="fa-solid fa-download me-1"></i> Download Formulir
                                        </span>

                                        <!-- Spinner saat loading -->
                                        <div wire:loading wire:target="downloadFormulirPdf({{ $pendaftaran->id }})"
                                            class="spinner-border spinner-border-sm text-secondary ms-2" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    </button>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <!-- Applicant Info -->
                                <div class="row g-4 mb-4 p-3 bg-light rounded-4 mx-0">
                                    <div class="col-md-4">
                                        <p class="text-muted small mb-1">Nama Lengkap</p>
                                        <p class="fw-bold text-dark mb-0">{{ $pendaftaran->biodata->name }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="text-muted small mb-1">Nomor Pendaftaran</p>
                                        <p class="fw-bold text-dark mb-0 font-monospace text-green">{{ $pendaftaran->no_daftar }}</p>
                                    </div>
                                    <div class="col-md-4">
                                        <p class="text-muted small mb-1">Status Saat Ini</p>
                                        @if ($pendaftaran->status == 'Pending')
                                            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold shadow-sm">
                                                <i class="fa-solid fa-clock me-1"></i>{{ $pendaftaran->status }}
                                            </span>
                                        @elseif ($pendaftaran->status == 'Diterima')
                                            <span class="badge bg-success rounded-pill px-3 py-1 fw-bold shadow-sm">
                                                <i class="fa-solid fa-check-circle me-1"></i>{{ $pendaftaran->status }}
                                            </span>
                                        @else
                                            {{ $pendaftaran->status }}
                                        @endif
                                    </div>
                                </div>
                                <!-- Timeline Tracker -->
                                <div class="timeline-tracker position-relative py-2">
                                    <div class="progress position-absolute top-50 start-50 translate-middle"
                                        style="width: 80%; height: 4px; z-index: 1;">
                                        <div class="progress-bar bg-green" role="progressbar" style="width: 100%;"
                                            aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <div class="d-flex justify-content-between position-relative z-index-2">
                                        <div class="timeline-step text-center active">
                                            <div class="step-icon bg-green text-white rounded-circle mx-auto d-flex align-items-center justify-content-center shadow border border-3 border-white mb-2"
                                                style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-user-plus fs-7"></i>
                                            </div>
                                            <p class="fw-bold text-dark mb-0 fs-xs">Daftar Akun</p>
                                        </div>
                                        <div class="timeline-step text-center active">
                                            <div class="step-icon bg-green text-white rounded-circle mx-auto d-flex align-items-center justify-content-center shadow border border-3 border-white mb-2"
                                                style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-file-signature fs-7"></i>
                                            </div>
                                            <p class="fw-bold text-dark mb-0 fs-xs">Berkas</p>
                                        </div>
                                        <div class="timeline-step text-center active">
                                            <div class="step-icon bg-green text-white rounded-circle mx-auto d-flex align-items-center justify-content-center shadow border border-3 border-white mb-2"
                                                style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-clipboard-question fs-7"></i>
                                            </div>
                                            <p class="fw-bold text-dark mb-0 fs-xs">Tes</p>
                                        </div>
                                        <div class="timeline-step text-center active">
                                            <div class="step-icon bg-gold text-dark rounded-circle mx-auto d-flex align-items-center justify-content-center shadow border border-3 border-white mb-2"
                                                style="width: 40px; height: 40px;">
                                                <i class="fa-solid fa-trophy fs-7"></i>
                                            </div>
                                            <p class="fw-bold text-dark mb-0 fs-xs">Pengumuman</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</section>