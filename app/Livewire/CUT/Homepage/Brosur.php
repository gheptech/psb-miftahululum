<?php

namespace App\Livewire\Homepage;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\HomepageBrosur as BrosurModel;
use Illuminate\Support\Facades\Storage;

class Brosur extends Component
{
    use WithFileUploads;

    public $brosurs, $judul, $image, $brosurId;
    public $isOpen = false;
    public $imagePath;

    public function render()
    {
        $this->brosurs = BrosurModel::all();
        return view('livewire.homepage.brosur');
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
        $this->image = null;
        $this->imagePath = '';
        $this->brosurId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'image' => 'required|image|max:1024', // 1MB Max
        ]);

        if ($this->brosurId) {
            $brosur = BrosurModel::find($this->brosurId);
            if ($this->image) {
                $imagePath = $this->image->store('brosurs', 'public');
            } else {
                $imagePath = $brosur->image_path;
            }

            $brosur->update([
                'judul' => $this->judul,
                'image_path' => $imagePath,
            ]);
        } else {
            $imagePath = $this->image->store('brosurs', 'public');
            BrosurModel::create([
                'judul' => $this->judul,
                'image_path' => $imagePath,
            ]);
        }

        // session()->flash('message', $this->brosurId ? 'Brosur updated successfully.' : 'Brosur created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->brosurId ? 'Update brosur berhasil!.' : 'Brosur berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $brosur = BrosurModel::findOrFail($id);
        $this->brosurId = $id;
        $this->judul = $brosur->judul;
        $this->imagePath = $brosur->image_path;

        $this->openModal();
    }

    public function delete($id)
    {
        $brosur = BrosurModel::find($id);
        if ($brosur->image_path && Storage::exists('public/' . $brosur->image_path)) {
            Storage::delete('public/' . $brosur->image_path);
        }

        $brosur->delete();
        // session()->flash('message', 'Brosur deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Brosur berhasil dihapus!']);
    }
}
