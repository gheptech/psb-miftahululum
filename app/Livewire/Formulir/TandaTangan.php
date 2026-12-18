<?php

namespace App\Livewire\Formulir;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\FormulirTandaTangan as TandaTanganModel;

class TandaTangan extends Component
{
    use WithFileUploads;

    public $tandaTangans, $judul, $image, $tandaTanganId;
    public $isOpen = false;
    public $imagePath;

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
        $this->image = null;
        $this->imagePath = '';
        $this->tandaTanganId = '';
    }

    public function edit($id)
    {
        $tandaTangan = TandaTanganModel::findOrFail($id);
        $this->tandaTanganId = $id;
        $this->judul = $tandaTangan->judul;
        $this->imagePath = $tandaTangan->image_path;

        $this->openModal();
    }

    public function store()
{
    $this->validate([
        'judul' => 'required|string|max:255',
        'image' => 'required|image|max:1024', // 1MB Max
    ]);

    if ($this->tandaTanganId) {
        $tandaTangan = TandaTanganModel::find($this->tandaTanganId);
        if ($this->image) {
            // Hapus gambar lama jika ada
            if ($tandaTangan->image_path && Storage::exists('public/' . $tandaTangan->image_path)) {
                Storage::delete('public/' . $tandaTangan->image_path);
            }
            $imagePath = $this->image->store('tandaTangans', 'public');
        } else {
            $imagePath = $tandaTangan->image_path;
        }

        $tandaTangan->update([
            'judul' => $this->judul,
            'image_path' => $imagePath,
        ]);
    } else {
        $imagePath = $this->image->store('tandaTangans', 'public');
        TandaTanganModel::create([
            'judul' => $this->judul,
            'image_path' => $imagePath,
        ]);
    }

    $this->dispatch('notification', ['type' => 'success', 'message' => $this->tandaTanganId ? 'Update tandaTangan berhasil!' : 'tandaTangan berhasil disimpan']);

    $this->closeModal();
    $this->resetInputFields();
}


public function delete($id)
{
    $tandaTangan = TandaTanganModel::find($id);
    if ($tandaTangan->image_path && Storage::exists('public/' . $tandaTangan->image_path)) {
        Storage::delete('public/' . $tandaTangan->image_path);
    }

    $tandaTangan->delete();
    $this->dispatch('notification', ['type' => 'success', 'message' => 'tandaTangan berhasil dihapus!']);
}


    public function render()
    {
        $this->tandaTangans = TandaTanganModel::all();
        return view('livewire.formulir.tanda-tangan');
    }
}