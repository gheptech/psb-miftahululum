<?php

namespace App\Livewire\Auth;

use App\Models\TahunAjaran;
use App\Models\User;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.authentication')]
class Register extends Component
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

    public function register(WhatsAppService $whatsAppService)
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user);

        // Kirim pesan WhatsApp menggunakan Fonnte
        $phoneNumber = $this->phone;
        $tahunAjaran = TahunAjaran::where('status', true)->first();
        $tahunAjaranName = $tahunAjaran ? $tahunAjaran->name : '';
        $loginUrl = rtrim(config('app.url'), '/') . '/login';
        // $message = "Selamat datang, *{$this->name}*! Pendaftaran akun Anda berhasil. Anda sekarang dapat Login dan mengakses dashboard di aplikasi kami untuk melengkapi biodata siswa dan orangtua, data akademik, upload Dokumen dan memilih lembaga yang dipilih. ";
        $message = "Selamat datang, *{$this->name}*!!\n\n" .
            "Pendaftaran akun Anda di Sistem Penerimaan Santri/Siswa Baru Pondok Pesantren Miftahul Ulum Jogoloyo Demak Tahun Pelajaran {$tahunAjaranName} BERHASIL.\n\n" .
            "Anda sekarang dapat Login : {$loginUrl} dan mengakses dashboard di aplikasi kami untuk melengkapi biodata siswa dan orangtua, akademik, Upload Dokumen dan memilih lembaga yang dipilih.";
        $whatsAppService->sendWhatsAppNotification($phoneNumber, $message);

        return redirect()->to('/dashboard');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
