<?php

namespace App\Livewire\Jurusan;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination; 
use Illuminate\Support\Facades\Auth;
use App\Models\Instansi; 
use App\Models\Jurusan as JurusanModel;

#[Layout('layouts.app')]
class Jurusan extends Component
{
    use WithPagination;

    public $judul; 
    public $name; 
    public $instansi_id; 
    public $jurusanId; 
    public $updateMode = false; 
    public $instansis = [];
    public $filterInstansi;

    protected $rules = [ 
        'judul' => 'required|string|max:255', 
        'name' => 'required|string|max:255', 
        'instansi_id' => 'required|exists:instansis,id', 
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount() 
    { 
        $user = Auth::user(); 
        if ($user->type == 'adminSystem') { 
            $this->instansis = Instansi::all(); 
        } elseif ($user->type == 'adminPsb') { 
            $this->instansi_id = $user->instansi->id; 
            $this->instansis = Instansi::where('id', $this->instansi_id)->get(); 
        }
    }

    public function updatedFilterInstansi($value) 
    { 
        $this->filterInstansi = $value; 
        $this->resetPage();
    }

    public function resetInputFields() 
    { 
        $this->judul = ''; 
        $this->name = ''; 
        $this->instansi_id = Auth::user()->type === 'adminPsb' ? Auth::user()->instansi_id : ''; // Reset sesuai tipe pengguna
        $this->jurusanId = ''; 
        $this->updateMode = false; 
    }

    public function store() 
    { 
        $this->validate(); 
        JurusanModel::create([ 
            'judul' => $this->judul, 
            'name' => $this->name, 
            'instansi_id' => $this->instansi_id, 
        ]); 

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Jurusan berhasil disimpan!']);
        $this->resetInputFields(); 
        $this->mount();
    }

    public function edit($id) 
    { 
        $jurusan = JurusanModel::findOrFail($id); 
        $this->jurusanId = $id; 
        $this->judul = $jurusan->judul; 
        $this->name = $jurusan->name; 
        $this->instansi_id = $jurusan->instansi_id; 
        $this->updateMode = true; 
    }

    public function update() 
    { 
        $this->validate(); 
        if ($this->jurusanId) { 
            $jurusan = JurusanModel::find($this->jurusanId); 
            $jurusan->update([ 
                'judul' => $this->judul, 
                'name' => $this->name, 
                'instansi_id' => $this->instansi_id, 
            ]); 

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Jurusan berhasil disimpan!']);
            $this->resetInputFields(); 
        } 
    }

    public function delete($id) 
    { 
        JurusanModel::find($id)->delete(); 
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Jurusan berhasil dihapus!']);
    }

    public function render()
    {
        $user = Auth::user();
        $query = JurusanModel::query(); 

        if ($user->type == 'adminSystem') { 
            // Jika adminSystem, gunakan filter instansi jika ada 
            if ($this->filterInstansi) { 
                $query->where('instansi_id', $this->filterInstansi); 
            } 
        } elseif ($user->type == 'adminPsb') { 
            // Jika adminPsb, hanya tampilkan jurusan dari instansi yang dimiliki 
            $query->where('instansi_id', $user->instansi_id);
        }

        $jurusans = $query->paginate(10);

        return view('livewire.jurusan.jurusan', [ 
            'jurusans' => $jurusans, 
        ]);
    }
}
