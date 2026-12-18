<?php

namespace App\Livewire\Informasi;

use Livewire\Component;
use App\Models\InformasiDashboard as InformasiDashboardModel;

class InformasiDashboard extends Component
{
    public $informasis, $judul, $konten, $informasiId;
    public $isOpen = false;

    public function render()
    {
        $this->informasis = InformasiDashboardModel::all();
        return view('livewire.informasi.informasi-dashboard');
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
    }

    private function resetInputFields()
    {
        $this->judul = '';
        $this->konten = '';
        $this->informasiId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
        ]);

        InformasiDashboardModel::updateOrCreate(['id' => $this->informasiId], [
            'judul' => $this->judul,
            'konten' => $this->konten,
        ]);

        // session()->flash('message', $this->informasiId ? 'informasi updated successfully.' : 'informasi created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->informasiId ? 'Update Informasi berhasil!.' : 'Informasi berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $informasi = InformasiDashboardModel::findOrFail($id);
        $this->informasiId = $id;
        $this->judul = $informasi->judul;
        $this->konten = $informasi->konten;

        $this->openModal();
    }

    public function delete($id)
    {
        InformasiDashboardModel::find($id)->delete();
        // session()->flash('message', 'informasi deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Informasi berhasil dihapus!']);
    }
}
