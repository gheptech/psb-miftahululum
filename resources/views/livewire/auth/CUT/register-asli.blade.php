<div class="login-box">
  <div class="card shadow-sm border-0">
    <div class="card-header text-center bg-white border-0">
      <!-- Logo + Nama -->
      <a href="/" class="text-decoration-none">
        <img src="horizontal.png" alt="Logo PSB Miftahul Ulum" class="img-fluid" style="max-height:80px;">
      </a>
    </div>

    <div class="card-body">
      <h5 class="text-center mb-4" 
          style="font-weight:bold; background:linear-gradient(90deg,#0d6efd,#6610f2); 
                -webkit-background-clip:text; -webkit-text-fill-color:transparent; 
                text-shadow:1px 1px 2px rgba(0,0,0,0.2);">
        Daftar Akun Baru
      </h5>

      <form wire:submit.prevent="register">
        <!-- Nama Lengkap -->
        <div class="input-group mb-3">
          <input type="text" wire:model="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Lengkap">
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
          </div>
        </div>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror

        <!-- Email -->
        <div class="input-group mb-3">
          <input type="email" wire:model="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email">
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
          </div>
        </div>
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror

        <!-- Telepon -->
        <div class="input-group mb-3">
          <input type="text" wire:model="phone" class="form-control @error('phone') is-invalid @enderror" placeholder="Nomor Telepon">
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-phone"></i></span>
          </div>
        </div>
        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror

        <!-- Password -->
        <div class="input-group mb-3">
          <input type="password" wire:model="password" class="form-control @error('password') is-invalid @enderror" placeholder="Kata Sandi">
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
          </div>
        </div>
        @error('password') <small class="text-danger">{{ $message }}</small> @enderror

        <!-- Konfirmasi Password -->
        <div class="input-group mb-3">
          <input type="password" wire:model="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror" placeholder="Konfirmasi Kata Sandi">
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
          </div>
        </div>
        @error('password_confirmation') <small class="text-danger">{{ $message }}</small> @enderror

        <!-- Terms & Register -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input type="checkbox" id="agreeTerms" name="terms" value="agree" class="form-check-input" required>
            <label for="agreeTerms" class="form-check-label">
              Saya setuju dengan <a href="#">syarat & ketentuan</a>
            </label>
          </div>
          <button type="submit" class="btn btn-primary">Daftar</button>
        </div>
      </form>

      <div class="text-center mt-3">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
      </div>
    </div>
  </div>
</div>