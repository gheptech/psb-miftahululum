<?php

namespace App\Livewire\Akademik;

use App\Models\Akademik;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class AkademikForm extends Component
{
    public $nisn; 
    public $user_id; 
    public $sekolah_asal; public $nama_sekolah_asal; 
    public $alamat_sekolah_asal; public $skhun;
    public $tahun_lulus; 
    public $cabang_lomba; public $peringkat_lomba; public $tahun_lomba; 
    public $isUpdate = false;
    public $userId = null;
    public $redirectUrl;

    protected $rules = [
        'nisn' => 'required|string|max:255', 
        'sekolah_asal' => 'required|string|max:255', 
        'nama_sekolah_asal' => 'required|string|max:255', 
        'skhun' => 'nullable|string|max:50', 
        'tahun_lulus' => 'nullable|integer', 
        'alamat_sekolah_asal' => 'nullable|string|max:255', 
        'cabang_lomba' => 'nullable|string|max:255', 
        'peringkat_lomba' => 'nullable|string|in:Kecamatan,Kabupaten,Provinsi,Nasional,Tidak Ada', 
        'tahun_lomba' => 'nullable|integer', 
    ];

    public function mount($userId = null)
    {
        // Jika yang mengakses adalah adminSystem atau adminPsb 
        if (Auth::user()->type == 'adminSystem' || Auth::user()->type == 'adminPsb') { 
            if ($userId) { 
                $akademikUserId = Akademik::where('user_id', $userId)->first(); 
                $this->user_id = $akademikUserId ? $akademikUserId->user_id : null; 
            } 
        } else { 
            // Jika yang mengakses adalah pengguna biasa 
            $this->user_id = Auth::id(); 
            $akademikUserId = Akademik::where('user_id', $this->user_id)->first();
        }

        if ($akademikUserId) {
            $this->nisn = $akademikUserId->nisn;
            $this->userId = $akademikUserId->user_id;
            $this->sekolah_asal = $akademikUserId->sekolah_asal;
            $this->nama_sekolah_asal = $akademikUserId->nama_sekolah_asal;
            $this->alamat_sekolah_asal = $akademikUserId->alamat_sekolah_asal;
            $this->skhun = $akademikUserId->skhun;
            $this->tahun_lulus = $akademikUserId->tahun_lulus;
            $this->cabang_lomba = $akademikUserId->cabang_lomba;
            $this->peringkat_lomba = $akademikUserId->peringkat_lomba;
            $this->tahun_lomba = $akademikUserId->tahun_lomba;
            $this->isUpdate = true;
        }
        $this->redirectUrl = request()->query('redirectUrl') ?? route('dashboard');
    }

    public function updatedSekolahAsal($value) 
    { 
        if ($value === 'Tak sekolah') { 
            $this->nama_sekolah_asal = null; 
            $this->alamat_sekolah_asal = null; 
            $this->skhun = null; 
            $this->tahun_lulus = null; 
        } 
    }

    public function updatedCabangLomba($value) 
    { 
        if (empty($value)) { 
            $this->peringkat_lomba = null; 
            $this->tahun_lomba = null; 
        } 
    }

    public function resetForm()
    {
        $this->nisn = '';
        $this->sekolah_asal = '';
        $this->nama_sekolah_asal = '';
        $this->alamat_sekolah_asal = '';
        $this->skhun = '';
        $this->tahun_lulus = '';
        $this->cabang_lomba = '';
        $this->peringkat_lomba = '';
        $this->tahun_lomba = '';
    }

    public function save()
    {
        $this->validate();

        if ($this->userId) {
            $user = Akademik::where('user_id', $this->userId)->first();
            if ($user != null) {
                $user->update([
                    'nisn' => $this->nisn,
                    'user_id' => $user->user_id,
                    'sekolah_asal' => $this->sekolah_asal,
                    'nama_sekolah_asal' => $this->nama_sekolah_asal,
                    'alamat_sekolah_asal' => $this->alamat_sekolah_asal,
                    'skhun' => $this->skhun,
                    'tahun_lulus' => $this->tahun_lulus,
                    'cabang_lomba' => $this->cabang_lomba,
                    'peringkat_lomba' => $this->peringkat_lomba,
                    'tahun_lomba' => $this->tahun_lomba,
                ]);
            } else {
                $user = Akademik::create([
                    'nisn' => $this->nisn,
                    'user_id' => $this->userId,
                    'sekolah_asal' => $this->sekolah_asal,
                    'nama_sekolah_asal' => $this->nama_sekolah_asal,
                    'alamat_sekolah_asal' => $this->alamat_sekolah_asal,
                    'skhun' => $this->skhun,
                    'tahun_lulus' => $this->tahun_lulus,
                    'cabang_lomba' => $this->cabang_lomba,
                    'peringkat_lomba' => $this->peringkat_lomba,
                    'tahun_lomba' => $this->tahun_lomba,
                ]);
            }

        } else {
            $user = Akademik::create([
                'nisn' => $this->nisn,
                'user_id' => $this->user_id,
                'sekolah_asal' => $this->sekolah_asal,
                'nama_sekolah_asal' => $this->nama_sekolah_asal,
                'alamat_sekolah_asal' => $this->alamat_sekolah_asal,
                'skhun' => $this->skhun,
                'tahun_lulus' => $this->tahun_lulus,
                'cabang_lomba' => $this->cabang_lomba,
                'peringkat_lomba' => $this->peringkat_lomba,
                'tahun_lomba' => $this->tahun_lomba,
            ]);
        }

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Data Santri berhasil disimpan!']);
        if ($this->redirectUrl) {
            return redirect()->to($this->redirectUrl);
        }

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.akademik.akademik-form');
    }
}
