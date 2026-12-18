<?php

namespace App\Livewire\Instansi;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Instansi as InstansiModel;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Instansi extends Component
{
    use WithPagination;

    public $judul; 
    public $name; 
    public $status = [];
    public $instansiId; 
    public $updateMode = false;

    protected $rules = [ 
        'judul' => 'required|string|max:255', 
        'name' => 'required|string|max:255', 
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->status = InstansiModel::pluck('status', 'id')->toArray();
    }

    public function resetInputFields() 
    { 
        $this->judul = ''; 
        $this->name = ''; 
        $this->instansiId = ''; 
        $this->updateMode = false; 
    }

    public function store() 
    { 
        $this->validate(); 
        InstansiModel::create([ 
            'judul' => $this->judul, 
            'name' => $this->name, 
        ]); 

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Lembaga berhasil disimpan!']);
        $this->resetInputFields(); 
    }

    public function edit($id) 
    { 
        $instansi = InstansiModel::findOrFail($id); 
        $this->instansiId = $id; 
        $this->judul = $instansi->judul; 
        $this->name = $instansi->name;
        $this->updateMode = true; 
    }

    public function updatedStatus($value, $instansiId) 
    {
        $instansi = InstansiModel::find($instansiId); 
        if ($instansi) { 
            $instansi->status = $value; 
            $instansi->save(); 

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Status lembaga berhasil diperbarui.']);
        } else { 
            session()->flash('error', 'Lembaga tidak ditemukan.'); 
        } 
    }

    public function update() 
    { 
        $this->validate(); 
        if ($this->instansiId) { 
            $instansi = InstansiModel::find($this->instansiId); 
            $instansi->update([ 
                'judul' => $this->judul, 
                'name' => $this->name, 
            ]); 

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Lembaga berhasil disimpan!']);
            $this->resetInputFields(); 
        } 
    }

    public function delete($id) 
    { 
        InstansiModel::find($id)->delete(); 
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Lembaga berhasil dihapus!']);
    }

    public function render()
    {
        $query = InstansiModel::query();
        $instansis = $query->paginate(10);

        return view('livewire.instansi.instansi', [ 
            'instansis' => $instansis, 
        ]);
    }
}
