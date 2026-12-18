<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Services\WhatsAppServiceTwilio;

#[Layout('layouts.auth')]
class RegisterTwilio extends Component
{
    public $name;
    public $email;
    public $phone;
    public $password;
    public $password_confirmation;

    protected $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'phone' => ['required', 'string', 'regex:/^(?:\+62)?(?:\d{10,12})$/', 'max:16', 'unique:'.User::class],
        'password' => 'required|string|min:8|confirmed',
    ];

    public function register(WhatsAppServiceTwilio $whatsappService)
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
        ]);

        $phoneNumber = $this->phone; 
        $message = "Selamat datang, {$this->name}! Terima kasih telah mendaftar di PSB Ponpes Miftahul Ulum. Akun Anda telah berhasil dibuat."; 
        $whatsappService->sendWhatsAppMessage($phoneNumber, $message);

        Auth::login($user);

        return redirect()->to('/dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
