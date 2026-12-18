<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5 col-xl-4">
        <!-- Auth Card -->
        <div class="auth-card p-2 p-md-4">
            <!-- Logo Header -->
            <div class="text-center mb-4">
                <a href="/" class="text-decoration-none d-inline-block">
                  <img src="{{ asset('portal/images/brand.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </a>
            </div>

            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark mb-1">Selamat Datang</h3>
                <p class="text-muted small">Silakan masuk ke akun pendaftaran Anda</p>
            </div>
            @if (session()->has('status'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm py-2" role="alert">
                      <i class="fa-solid fa-circle-exclamation me-2"></i>
                      {{ session('status') }}
                      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
            @endif
            @if (session()->has('error'))
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm py-2" role="alert">
                      <i class="fa-solid fa-circle-exclamation me-2"></i>
                      {{ session('error') }}
                      <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                  </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-warning alert-dismissible fade show rounded-3 shadow-sm py-2" role="alert">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Data yang dimasukkan tidak valid.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            <form wire:submit.prevent="login">
                <div class="mb-3">
                    <label class="form-label text-dark small fw-bold">Email / Nomor Telepon</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-user"></i></span>
                        <input type="text" wire:model="email_or_phone" class="form-control bg-light border-start-0 ps-0" placeholder="Masukkan Email" required>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label text-dark small fw-bold mb-0">Kata Sandi</label>
                        <a href="{{ route('password.request') }}" class="text-green small text-decoration-none fw-semibold hover-text-gold transition">Lupa Sandi?</a>
                    </div>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" wire:model="password" class="form-control bg-light border-start-0 border-end-0 ps-0 password-field" placeholder="Masukkan kata sandi" required>
                        <span class="input-group-text bg-light border-start-0 text-muted toggle-password" style="cursor: pointer;"><i class="fa-regular fa-eye-slash"></i></span>
                    </div>
                </div>
                
                <div class="mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe">
                    <label class="form-check-label small text-muted" for="rememberMe">Ingat saya di perangkat ini</label>
                </div>
                
                <button type="submit" class="btn btn-gold w-100 py-3 rounded-pill fw-bold mb-4 shadow-sm text-dark d-flex justify-content-center align-items-center">
                    Masuk Akun <i class="fa-solid fa-arrow-right ms-2"></i>
                </button>
                
                <div class="text-center">
                    <p class="text-muted mb-0 small">Belum punya akun? <br> <a href="{{ route('register') }}" class="text-green fw-bold text-decoration-none hover-text-gold transition mt-1 d-inline-block">Daftar Akun Baru</a></p>
                </div>
            </form>
        </div>
        
        <div class="text-center mt-4">
            <a href="/" class="text-white small text-decoration-none hover-text-gold transition"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>