<div class="row justify-content-center">
    <div class="col-md-10 col-lg-8 col-xl-7">

        <!-- Auth Card -->
        <div class="auth-card p-2 p-md-4">
          <!-- Logo Header -->
            <div class="text-center mb-4">
                <a href="/" class="text-decoration-none d-inline-block">
                  <img src="{{ asset('portal/images/brand.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </a>
            </div>
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark mb-1">Registrasi Akun Baru</h3>
                <p class="text-muted small">Lengkapi data di bawah ini untuk memulai pendaftaran santri baru.</p>
            </div>
            
            <form wire:submit.prevent="register">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="form-label text-dark small fw-bold">Nama Lengkap Siswa</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-user-pen"></i></span>
                            <input type="text" wire:model="name" class="form-control bg-light border-start-0 ps-0 @error('name') is-invalid @enderror" placeholder="Sesuai Akta Kelahiran" required>
                        </div>
                        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    
                    {{-- <div class="col-md-6">
                        <label class="form-label text-dark small fw-bold">NIK (Nomor Induk Kependudukan)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-id-card"></i></span>
                            <input type="text" class="form-control bg-light border-start-0 ps-0" placeholder="16 Digit NIK" required>
                        </div>
                    </div> --}}

                    <div class="col-md-12">
                        <label class="form-label text-dark small fw-bold">Nomor WhatsApp Aktif</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-brands fa-whatsapp"></i></span>
                            <input type="tel" wire:model="phone" class="form-control bg-light border-start-0 ps-0 @error('phone') is-invalid @enderror" placeholder="08..." required>
                        </div>
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label text-dark small fw-bold">Alamat Email Aktif</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-envelope"></i></span>
                            <input type="email" wire:model="email" class="form-control bg-light border-start-0 ps-0 @error('email') is-invalid @enderror" placeholder="email@contoh.com" required>
                        </div>
                        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-dark small fw-bold">Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" wire:model="password" class="form-control bg-light border-start-0 border-end-0 ps-0 password-field @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            <span class="input-group-text bg-light border-start-0 text-muted toggle-password" style="cursor: pointer;"><i class="fa-regular fa-eye-slash"></i></span>
                        </div>
                        @error('password') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label text-dark small fw-bold">Konfirmasi Kata Sandi</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" wire:model="password_confirmation" class="form-control bg-light border-start-0 border-end-0 ps-0 password-field @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi kata sandi" required>
                            <span class="input-group-text bg-light border-start-0 text-muted toggle-password" style="cursor: pointer;"><i class="fa-regular fa-eye-slash"></i></span>
                        </div>
                        @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>
                
                <div class="mt-4 mb-4 form-check">
                    <input type="checkbox" class="form-check-input" id="termsCheck" required>
                    <label class="form-check-label small text-muted" for="termsCheck">Saya menyatakan bahwa data yang saya masukkan adalah benar dan saya menyetujui <a href="#" class="text-green text-decoration-none">Syarat & Ketentuan</a>.</label>
                </div>
                
                <button type="submit" class="btn btn-green w-100 py-3 rounded-pill fw-bold mb-4 shadow-sm text-white d-flex justify-content-center align-items-center">
                    Daftar Sekarang <i class="fa-solid fa-user-plus ms-2"></i>
                </button>
                
                <div class="text-center">
                    <p class="text-muted mb-0 small">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-gold fw-bold text-decoration-none hover-text-green transition ms-1">Masuk di sini</a></p>
                </div>
            </form>
        </div>
        
        <div class="text-center mt-4">
            <a href="/" class="text-white small text-decoration-none hover-text-gold transition"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
        </div>
    </div>
</div>