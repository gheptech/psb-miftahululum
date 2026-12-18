<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component
{
    #[Locked]
    public string $token = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Mount the component.
     */
    public function mount(string $token): void
    {
        $this->token = $token;

        $this->email = request()->string('email');
    }

    /**
     * Reset the password for the given user.
     */
    public function resetPassword(): void
    {
        $this->validate([
            'token' => ['required'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
        ]);

        // Here we will attempt to reset the user's password. If it is successful we
        // will update the password on an actual user model and persist it to the
        // database. Otherwise we will parse the error and return the response.
        $status = Password::reset(
            $this->only('email', 'password', 'password_confirmation', 'token'),
            function ($user) {
                $user->forceFill([
                    'password' => Hash::make($this->password),
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        // If the password was successfully reset, we will redirect the user back to
        // the application's home authenticated view. If there is an error we can
        // redirect them back to where they came from with their error message.
        if ($status != Password::PASSWORD_RESET) {
            $this->addError('email', __($status));

            return;
        }

        Session::flash('status', __($status));

        $this->redirectRoute('login', navigate: true);
    }
}; ?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-5 col-xl-4">
        <!-- Auth Card -->
        <div class="auth-card p-2 p-md-4">
            <div class="text-center mb-4">
                <a href="/" class="text-decoration-none d-inline-block">
                    <img src="{{ asset('portal/images/brand.png') }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                </a>
            </div>
            <div class="text-center mb-4">
                <h3 class="fw-bold text-dark mb-1">Buat Sandi Baru</h3>
                <p class="text-muted small">Silakan masukkan kata sandi baru untuk mengamankan akun Anda.</p>
            </div>
                        
            <form wire:submit="resetPassword">
                <div class="mb-3">
                    <label class="form-label text-dark small fw-bold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" wire:model="email" 
                            class="form-control bg-light border-start-0 ps-0" 
                            placeholder="Masukkan Email" required>
                    </div>
                    @error('email')
                        <small class="text-danger d-block mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label text-dark small fw-bold">Kata Sandi Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" wire:model="password" 
                            class="form-control bg-light border-start-0 border-end-0 ps-0 password-field" 
                            placeholder="Minimal 8 karakter" required>
                        <span class="input-group-text bg-light border-start-0 text-muted toggle-password" style="cursor: pointer;">
                            <i class="fa-regular fa-eye-slash"></i>
                        </span>
                    </div>
                    @error('password')
                        <small class="text-danger d-block mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label text-dark small fw-bold">Konfirmasi Kata Sandi Baru</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" wire:model="password_confirmation" 
                            class="form-control bg-light border-start-0 border-end-0 ps-0 password-field" 
                            placeholder="Ulangi kata sandi" required>
                        <span class="input-group-text bg-light border-start-0 text-muted toggle-password" style="cursor: pointer;">
                            <i class="fa-regular fa-eye-slash"></i>
                        </span>
                    </div>
                    @error('password_confirmation')
                        <small class="text-danger d-block mt-1">
                            <i class="fa-solid fa-circle-exclamation me-1"></i> {{ $message }}
                        </small>
                    @enderror
                </div>

                <button type="submit" wire:loading.attr="disabled" 
                        class="btn btn-green w-100 py-3 rounded-pill fw-bold mb-4 shadow-sm text-white d-flex justify-content-center align-items-center">
                    <span wire:loading.remove>
                        Simpan Sandi Baru <i class="fa-solid fa-check ms-2"></i>
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-2"></span> Mengirim...
                    </span>
                </button>
            </form>
        </div>
    </div>
</div>
