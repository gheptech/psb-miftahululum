<?php

namespace App\Livewire\TahunAjaran;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\TahunAjaran as TahunAjaranModel;

#[Layout('layouts.app')]
class TahunAjaran extends Component
{
    public $name;
    public $status = false;
    public $tahunAjarans;
    public $editId = null;
    public $tahunAjaranAktif;

    protected $rules = [
        'name' => 'required|string|max:255',
        'status' => 'boolean'
    ];

    public function mount()
    {
        $this->tahunAjarans = TahunAjaranModel::all();
        $this->tahunAjaranAktif = TahunAjaranModel::where('status', true)->first();
    }

    public function save()
    {
        $this->validate();

        // Set all tahun ajarans to nonaktif if status is true
        if ($this->status) {
            TahunAjaranModel::query()->update(['status' => false]);
        }

        if ($this->editId) {
            $tahunAjaran = TahunAjaranModel::find($this->editId);
            $tahunAjaran->update([
                'name' => $this->name,
                'status' => $this->status,
            ]);
        } else {
            TahunAjaranModel::create([
                'name' => $this->name,
                'status' => $this->status,
            ]);
        }

        $this->resetInputFields();
        $this->tahunAjarans = TahunAjaranModel::all();
        $this->tahunAjaranAktif = TahunAjaranModel::where('status', true)->first();

        // Emit event for notification
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Tahun ajaran berhasil disimpan!']);
    }

    public function edit($id)
    {
        $tahunAjaran = TahunAjaranModel::find($id);
        $this->name = $tahunAjaran->name;
        $this->status = $tahunAjaran->status;
        $this->editId = $id;
    }

    public function delete($id)
    {
        TahunAjaranModel::destroy($id);
        $this->tahunAjarans = TahunAjaranModel::all();
        $this->tahunAjaranAktif = TahunAjaranModel::where('status', true)->first();

        // Emit event for notification
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Tahun ajaran berhasil dihapus!']);
    }

    public function activate($id)
    {
        // Set all tahun ajarans to nonaktif
        TahunAjaranModel::query()->update(['status' => false]);

        // Set the selected tahun ajaran to aktif
        $tahunAjaran = TahunAjaranModel::find($id);
        $tahunAjaran->update(['status' => true]);

        $this->tahunAjarans = TahunAjaranModel::all();
        $this->tahunAjaranAktif = TahunAjaranModel::where('status', true)->first();

        // Emit event for notification
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Tahun ajaran berhasil diaktifkan!']);
    }

    public function resetInputFields()
    {
        $this->name = '';
        $this->status = false;
        $this->editId = null;
    }

    public function render()
    {
        return view('livewire.tahun-ajaran.tahun-ajaran');
    }
}
