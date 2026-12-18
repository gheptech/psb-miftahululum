<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.authentication')] class extends Component
{
    public string $email = '';

    /**
     * Send a password reset link to the provided email address.
     */
    public function sendPasswordResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'string', 'email'],
        ]);

        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $this->only('email')
        );

        if ($status != Password::RESET_LINK_SENT) {
            $this->addError('email', __($status));

            return;
        }

        $this->reset('email');

        session()->flash('status', __($status));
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
                <h3 class="fw-bold text-dark mb-1">Lupa Kata Sandi?</h3>
                <p class="text-muted small">Masukkan alamat email yang terdaftar, kami akan mengirimkan tautan untuk mereset kata sandi Anda.</p>
            </div>

            @if (session()->has('status'))
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm py-2" role="alert">
                    <i class="fa-solid fa-circle-check me-2"></i>
                    {{ session('status') }}
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @error('email')
                <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm py-2" role="alert">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    {{ $message }}
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @enderror
            
            <form wire:submit="sendPasswordResetLink">
                <div class="mb-4">
                    <label class="form-label text-dark small fw-bold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" wire:model="email" class="form-control bg-light border-start-0 ps-0" placeholder="Masukkan Email" required>
                    </div>
                </div>
                <style>
                    .animate-fade {
                        animation: fadeIn 0.3s ease-in-out;
                    }
                    @keyframes fadeIn {
                        from { opacity: 0; }
                        to { opacity: 1; }
                    }
                </style>
                
                <button type="submit" 
                    wire:loading.attr="disabled" 
                    class="btn btn-gold w-100 py-3 rounded-pill fw-bold mb-4 shadow-sm text-dark d-flex justify-content-center align-items-center">
                    <span wire:loading.remove>
                        Kirim Tautan Reset <i class="fa-solid fa-paper-plane ms-2"></i>
                    </span>
                    <span wire:loading>
                        <span class="spinner-border spinner-border-sm me-2"></span> Mengirim...
                    </span>
                </button>
                
                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-green fw-bold text-decoration-none hover-text-gold transition small"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke halaman Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
