<?php

namespace App\Livewire\JadwalPendaftaran;

use Livewire\Component;
use App\Models\JadwalPendaftaran as JadwalModel;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class JadwalPendaftaran extends Component
{
    public $jadwals;
    public $gelombang, $tanggal_mulai, $tanggal_selesai, $mode, $status, $catatan;
    public $editId = null;

    protected $rules = [
        'gelombang' => 'required|string|max:50',
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
        'mode' => 'required|string',
        'status' => 'required|in:aktif,selesai,belum_dibuka',
        'catatan' => 'nullable|string|max:255',
    ];

    protected $messages = [
        'gelombang.required' => 'Gelombang wajib diisi.',
        'gelombang.string'   => 'Gelombang harus berupa teks.',
        'gelombang.max'      => 'Gelombang maksimal 50 karakter.',

        'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
        'tanggal_mulai.date'     => 'Tanggal mulai harus berupa tanggal yang valid.',

        'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
        'tanggal_selesai.date'     => 'Tanggal selesai harus berupa tanggal yang valid.',
        'tanggal_selesai.after_or_equal' => 'Tanggal selesai harus sama atau setelah tanggal mulai.',

        'mode.required' => 'Mode wajib diisi.',
        'mode.string'   => 'Mode harus berupa teks.',

        'status.required' => 'Status wajib diisi.',
        'status.in'       => 'Status hanya boleh: Aktif, Selesai, atau Belum Dibuka.',

        'catatan.string' => 'Catatan harus berupa teks.',
        'catatan.max'    => 'Catatan maksimal 255 karakter.',
    ];

    public function mount()
    {
        $this->jadwals = JadwalModel::orderBy('tanggal_mulai')->get();
    }

    public function save()
    {
        $this->validate();

        // Pastikan hanya satu jadwal aktif
        if ($this->status === 'aktif') {
            JadwalModel::where('status', 'aktif')->update(['status' => 'selesai']);
        }

        JadwalModel::updateOrCreate(
            ['id' => $this->editId],
            [
                'gelombang' => $this->gelombang,
                'tanggal_mulai' => $this->tanggal_mulai,
                'tanggal_selesai' => $this->tanggal_selesai,
                'mode' => $this->mode,
                'status' => $this->status,
                'catatan' => $this->catatan,
            ]
        );

        $this->resetForm();
        $this->jadwals = JadwalModel::orderBy('tanggal_mulai')->get();

        // Tutup modal form
        $this->dispatch('hide-modal', modal: 'jadwalModal');

        // Dispatch notif sukses
        $this->dispatch('notification', [
            'type' => 'success',
            'message' => $this->editId ? 'Jadwal berhasil diperbarui!' : 'Jadwal berhasil ditambahkan!'
        ]);
    }

    public function edit($id)
    {
        $jadwal = JadwalModel::findOrFail($id);
        $this->editId = $jadwal->id;
        $this->gelombang = $jadwal->gelombang;
        $this->tanggal_mulai = $jadwal->tanggal_mulai->format('Y-m-d');
        $this->tanggal_selesai = $jadwal->tanggal_selesai->format('Y-m-d');
        $this->mode = $jadwal->mode;
        $this->status = $jadwal->status;
        $this->catatan = $jadwal->catatan;
    }

    public function confirmDelete()
    {
        JadwalModel::findOrFail($this->editId)->delete();
        $this->jadwals = JadwalModel::orderBy('tanggal_mulai')->get();

        $this->dispatch('hide-modal', modal: 'confirmDeleteModal');

        $this->dispatch('notification', [
            'type' => 'success',
            'message' => 'Jadwal berhasil dihapus!'
        ]);

        $this->resetForm();
    }

    public function resetForm()
    {
        $this->editId = null;
        $this->gelombang = '';
        $this->tanggal_mulai = '';
        $this->tanggal_selesai = '';
        $this->mode = 'online/offline';
        $this->status = 'belum_dibuka';
        $this->catatan = '';
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.jadwal-pendaftaran.jadwal-pendaftaran');
    }
}
