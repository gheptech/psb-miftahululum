<?php

namespace App\Livewire\Formulir;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use App\Models\FormulirHeader as HeaderModel;

class Header extends Component
{
    use WithFileUploads;

    public $headers, $judul, $image, $headerId;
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
        $this->headerId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'image' => 'required|image|max:1024', // 1MB Max
        ]);

        if ($this->headerId) {
            $header = HeaderModel::find($this->headerId);
            if ($this->image) {
                $imagePath = $this->image->store('headers', 'public');
            } else {
                $imagePath = $header->image_path;
            }

            $header->update([
                'judul' => $this->judul,
                'image_path' => $imagePath,
            ]);
        } else {
            $imagePath = $this->image->store('headers', 'public');
            HeaderModel::create([
                'judul' => $this->judul,
                'image_path' => $imagePath,
            ]);
        }

        // session()->flash('message', $this->headerId ? 'header updated successfully.' : 'header created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->headerId ? 'Update header berhasil!.' : 'header berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $header = HeaderModel::findOrFail($id);
        $this->headerId = $id;
        $this->judul = $header->judul;
        $this->imagePath = $header->image_path;

        $this->openModal();
    }

    public function delete($id)
    {
        $header = HeaderModel::find($id);
        if ($header->image_path && Storage::exists('public/' . $header->image_path)) {
            Storage::delete('public/' . $header->image_path);
        }

        $header->delete();
        // session()->flash('message', 'header deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'header berhasil dihapus!']);
    }

    public function render()
    {
        $this->headers = HeaderModel::all();
        return view('livewire.formulir.header');
    }
}
