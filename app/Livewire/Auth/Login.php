<?php

namespace App\Livewire\Auth;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.authentication')]
class Login extends Component
{
    public $email_or_phone;
    public $password;

    protected $rules = [
        'email_or_phone' => 'required|string',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        $credentials = [
            filter_var($this->email_or_phone, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone' => $this->email_or_phone,
            'password' => $this->password,
        ];

        if (Auth::attempt($credentials)) {
            session()->flash('message', 'Anda berhasil masuk.');
            return redirect()->intended('dashboard');
        } else {
            session()->flash('error', 'Email atau kata sandi salah.');
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
