<?php

namespace App\Livewire\Homepage;

use Livewire\Component;
use App\Models\HomepageTempat as TempatPendaftaranModel;

class TempatPendaftaran extends Component
{
    public $tempats, $judul, $konten, $tempatId;
    public $isOpen = false;

    public function render()
    {
        $this->tempats = TempatPendaftaranModel::all();
        return view('livewire.homepage.tempat-pendaftaran');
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
        $this->tempatId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
        ]);

        TempatPendaftaranModel::updateOrCreate(['id' => $this->tempatId], [
            'judul' => $this->judul,
            'konten' => $this->konten,
        ]);

        // session()->flash('message', $this->tempatId ? 'Tempat updated successfully.' : 'Tempat created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->tempatId ? 'Update tempat berhasil!.' : 'Tempat berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $tempat = TempatPendaftaranModel::findOrFail($id);
        $this->tempatId = $id;
        $this->judul = $tempat->judul;
        $this->konten = $tempat->konten;

        $this->openModal();
    }

    public function delete($id)
    {
        TempatPendaftaranModel::find($id)->delete();
        // session()->flash('message', 'Tempat deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Tempat berhasil dihapus!']);
    }
}
