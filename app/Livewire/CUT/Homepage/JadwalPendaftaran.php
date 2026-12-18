<?php

namespace App\Livewire\Homepage;

use Livewire\Component;
use App\Models\HomepageJadwal as JadwalPendaftaranModel;

class JadwalPendaftaran extends Component
{
    public $jadwals, $judul, $konten, $keterangan, $jadwalId;
    public $isOpen = false;
    public $status = false;
    public $jadwalAktif = false;

    public function mount()
    {
        $this->jadwals = JadwalPendaftaranModel::all();
        $this->jadwalAktif = JadwalPendaftaranModel::where('status', true)->first();
    }

    public function render()
    {
        $this->jadwals = JadwalPendaftaranModel::all();
        return view('livewire.homepage.jadwal-pendaftaran');
    }

    public function activate($id)
    {
        // Set all tahun ajarans to nonaktif
        JadwalPendaftaranModel::query()->update(['status' => null]);

        // Set the selected tahun ajaran to aktif
        $jadwal = JadwalPendaftaranModel::find($id);
        $jadwal->update(['status' => 'Aktif']);

        $this->jadwals = JadwalPendaftaranModel::all();
        $this->jadwalAktif = JadwalPendaftaranModel::where('status', 'Aktif')->first();

        // Emit event for notification
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Gelombang berhasil diaktifkan!']);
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
        $this->keterangan = '';
        $this->jadwalId = '';
    }

    public function store()
    {
        $this->validate([
            'judul' => 'required|string|max:255',
            'konten' => 'required',
            'keterangan' => 'nullable',
        ]);

        JadwalPendaftaranModel::updateOrCreate(['id' => $this->jadwalId], [
            'judul' => $this->judul,
            'konten' => $this->konten,
            'keterangan' => $this->keterangan,
        ]);

        // session()->flash('message', $this->jadwalId ? 'Jadwal updated successfully.' : 'Jadwal created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->jadwalId ? 'Update jadwal berhasil!.' : 'Jadwal berhasil disimpan']);

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $jadwal = JadwalPendaftaranModel::findOrFail($id);
        $this->jadwalId = $id;
        $this->judul = $jadwal->judul;
        $this->konten = $jadwal->konten;
        $this->keterangan = $jadwal->keterangan;

        $this->openModal();
    }

    public function delete($id)
    {
        JadwalPendaftaranModel::find($id)->delete();
        // session()->flash('message', 'Jadwal deleted successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Jadwal berhasil dihapus!']);
    }
}
