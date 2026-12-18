<?php

namespace App\Livewire\Formulir;

use Livewire\Component;
use App\Models\FormulirCatatan;

class Catatan extends Component
{
    public $catatans, $judul, $konten, $sub_konten, $catatanId;
    public $isOpen = false;

    public function render()
    {
        $this->catatans = FormulirCatatan::all();
        return view('livewire.formulir.catatan');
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
        $this->sub_konten = '';
        $this->catatanId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'sub_konten' => 'nullable',
        ]);

        FormulirCatatan::updateOrCreate(['id' => $this->catatanId], [
            'judul' => $this->judul,
            'konten' => $this->konten,
            'sub_konten' => $this->sub_konten,
        ]);

        $this->dispatch('notification', ['type' => 'success', 'message' => $this->catatanId ? 'Update catatan berhasil!.' : 'Catatan berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $catatan = FormulirCatatan::findOrFail($id);
        $this->catatanId = $id;
        $this->judul = $catatan->judul;
        $this->konten = $catatan->konten;
        $this->sub_konten = $catatan->sub_konten;

        $this->openModal();
    }

    public function delete($id)
    {
        FormulirCatatan::find($id)->delete();
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Catatan berhasil dihapus!']);
    }
}
