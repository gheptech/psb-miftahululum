<?php

namespace App\Livewire\Homepage;

use Livewire\Component;
use App\Models\HomepageInfo as InfoPendaftaranModel;

class InfoPendaftaran extends Component
{
    public $infos, $judul, $konten, $infoId;
    public $isOpen = false;

    public function render()
    {
        $this->infos = InfoPendaftaranModel::all();
        return view('livewire.homepage.info-pendaftaran');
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
        $this->infoId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
        ]);

        InfoPendaftaranModel::updateOrCreate(['id' => $this->infoId], [
            'judul' => $this->judul,
            'konten' => $this->konten,
        ]);

        // session()->flash('message', $this->infoId ? 'Informasi updated successfully.' : 'Informasi created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->infoId ? 'Update informasi berhasil!.' : 'Informasi berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $info = InfoPendaftaranModel::findOrFail($id);
        $this->infoId = $id;
        $this->judul = $info->judul;
        $this->konten = $info->konten;

        $this->openModal();
    }

    public function delete($id)
    {
        InfoPendaftaranModel::find($id)->delete();
        // session()->flash('message', 'Informasi deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Informasi berhasil dihapus!']);
    }
}
