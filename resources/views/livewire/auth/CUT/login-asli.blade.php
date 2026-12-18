<div class="login-box">
  <div class="card shadow-sm border-0">
    <div class="card-header text-center bg-white border-0">
      <!-- Logo + Nama -->
      <a href="/" class="text-decoration-none">
        <img src="horizontal.png" alt="Logo PSB Miftahul Ulum" class="img-fluid" style="max-height:80px;">
      </a>
    </div>

    <div class="card-body">
      <!-- Subjudul opsional -->
      <h5 class="text-center mb-4" 
          style="font-weight:bold; background:linear-gradient(90deg,#0d6efd,#6610f2); 
                -webkit-background-clip:text; -webkit-text-fill-color:transparent; 
                text-shadow:1px 1px 2px rgba(0,0,0,0.2);">
                Silakan masuk ke akun Anda
      </h5>
      <!-- Notifikasi -->
      @if (session('status'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
              {{ session('status') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
      @endif

      @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
              {{ session('error') }}
              <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
      @endif

      <form wire:submit.prevent="login">
        <!-- Email / Telepon -->
        <div class="input-group mb-3">
          <input type="text" wire:model="email_or_phone" class="form-control" placeholder="Email atau Telepon" required>
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
          </div>
        </div>

        <!-- Password -->
        <div class="input-group mb-3">
          <input type="password" wire:model="password" class="form-control" placeholder="Kata Sandi" required>
          <div class="input-group-append">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
          </div>
        </div>

        <!-- Ingat Saya + Lupa Kata Sandi -->
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input type="checkbox" id="remember" class="form-check-input">
            <label for="remember" class="form-check-label">Ingat Saya</label>
          </div>
          <a href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
        </div>

        <!-- Tombol Masuk -->
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
      </form>

      <!-- Link Daftar -->
      <div class="text-center mt-3">
        <p class="mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
      </div>
    </div>
  </div>
</div>