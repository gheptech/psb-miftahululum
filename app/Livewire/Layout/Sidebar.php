<?php

namespace App\Livewire\Layout;

use Livewire\Component;
use App\Models\Instansi;
use App\Models\Biodata; 
use App\Models\Akademik; 
use App\Models\OrangTua; 
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    public $instansis; 
    public $showLink = false;

    public function mount() 
    { 
        $userId = Auth::id();
        $this->instansis = Instansi::all(); 
        $hasBiodata = Biodata::where('user_id', $userId)->exists(); 
        $hasAkademik = Akademik::where('user_id', $userId)->exists(); 
        $hasOrangtua = OrangTua::where('user_id', $userId)->exists();

        if ($hasBiodata && $hasAkademik && $hasOrangtua) { 
            $this->showLink = true; 
        }
    }

    public function render()
    {
        return view('livewire.layout.sidebar');
    }
}
