<?php

namespace App\Livewire\Jadwal;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use App\Models\Tanggal;
use App\Models\Jam;
use App\Models\Instansi;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

#[Layout('layouts.app')]
class Jadwal extends Component
{
    use WithPagination;

    public $tanggalId, $tanggal, $jamId, $jam;
    public $instansiIdTanggal, $instansiIdJam;
    public $filterInstansiTanggal, $filterInstansiJam;
    public $userType;
    public $filter_tahun_ajaran_id;
    public $tahun_ajarans;
    public $instansis = [];
    protected $paginationTheme = 'bootstrap';

    protected $rules = [
        'tanggal' => 'required|string|max:255',
        'jam' => 'required|string|max:255',
        'instansiIdTanggal' => 'required|exists:instansis,id',
        'instansiIdJam' => 'required|exists:instansis,id',
    ];

    public function mount()
    {
        $user = Auth::user();
        $this->userType = $user->type;

        // Mengambil semua tahun ajaran untuk dropdown
        $this->tahun_ajarans = TahunAjaran::all();

        // Ambil tahun ajaran yang aktif
        $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
        $this->filter_tahun_ajaran_id = $tahunAjaranAktif ? $tahunAjaranAktif->id : null;

        // Jika pengguna adalah adminSystem, tampilkan semua instansi
        if ($user->type == 'adminSystem') {
            $this->instansis = Instansi::all();
        } elseif ($user->type == 'adminPsb') {
            $this->instansiIdTanggal = $user->instansi_id;
            $this->instansiIdJam = $user->instansi_id;
        }
    }

    public function updatedFilterTahunAjaranId()
    {
        $this->resetPage();
    }

    public function saveTanggal()
    {
        $this->validate([
            'tanggal' => 'required|string|max:255',
            'instansiIdTanggal' => 'required',
        ]);

        $tahunAjaranId = $this->filter_tahun_ajaran_id;

        $instansiId = $this->instansiIdTanggal === 'Semua Instansi' ? 'Semua Instansi' : $this->instansiIdTanggal;

        Tanggal::updateOrCreate(
            ['id' => $this->tanggalId],
            [
                'instansi_id' => $instansiId,
                'tanggal' => $this->tanggal,
                'tahun_ajaran_id' => $tahunAjaranId,
            ]
        );

        session()->flash('message', $this->tanggalId ? 'Tanggal updated successfully.' : 'Tanggal created successfully.');
        $this->dispatch('notification', ['type' => 'success', 'message' => $this->tanggalId ? 'Tanggal berhasil diperbaharui.' : 'Tanggal berhasil disimpan.']);

        $this->resetTanggalForm();
    }

    public function saveJam()
    {
        $this->validate([
            'jam' => 'required|string|max:255',
            'instansiIdJam' => 'required',
        ]);

        $instansiId = $this->instansiIdJam === 'Semua Instansi' ? 'Semua Instansi' : $this->instansiIdJam;

        Jam::updateOrCreate(
            ['id' => $this->jamId],
            [
                'instansi_id' => $instansiId,
                'jam' => $this->jam,
                'tahun_ajaran_id' => $this->filter_tahun_ajaran_id,
            ]
        );

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Jam berhasil disimpan!']);

        $this->resetJamForm();
    }

    public function editTanggal($id)
    {
        $tanggal = Tanggal::findOrFail($id);
        $this->tanggalId = $tanggal->id;
        $this->tanggal = $tanggal->tanggal;
        $this->instansiIdTanggal = $tanggal->instansi_id;
        $this->filter_tahun_ajaran_id = $tanggal->tahun_ajaran_id;
    }

    public function editJam($id)
    {
        $jam = Jam::findOrFail($id);
        $this->jamId = $jam->id;
        $this->jam = $jam->jam;
        $this->instansiIdJam = $jam->instansi_id;
        $this->filter_tahun_ajaran_id = $jam->tahun_ajaran_id;
    }

    public function deleteTanggal($id)
    {
        Tanggal::findOrFail($id)->delete();
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Tanggal berhasil dihapus!']);
    }

    public function deleteJam($id)
    {
        Jam::findOrFail($id)->delete();
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Jam berhasil dihapus!']);
    }

    public function resetTanggalForm()
    {
        $user = Auth::user();
        $this->tanggalId = null;
        $this->tanggal = '';
        $this->instansiIdTanggal = $user->type === 'adminPsb' ? $user->instansi_id : ''; // Reset sesuai tipe pengguna
    }

    public function resetJamForm()
    {
        $user = Auth::user();
        $this->jamId = null;
        $this->jam = '';
        $this->instansiIdJam = $user->type === 'adminPsb' ? $user->instansi_id : ''; // Reset sesuai tipe pengguna
    }

    public function render()
    {
        $user = Auth::user();

        $tanggalQuery = Tanggal::query();
        $jamQuery = Jam::query();

        // Filter berdasarkan tahun ajaran yang aktif atau terpilih
        if ($this->filter_tahun_ajaran_id) {
            $tanggalQuery->where('tahun_ajaran_id', $this->filter_tahun_ajaran_id);
            $jamQuery->where('tahun_ajaran_id', $this->filter_tahun_ajaran_id);
        }

        // Filter berdasarkan instansi yang dipilih
        if ($user->type === 'adminSystem' && $this->filterInstansiTanggal) {
            $tanggalQuery->where('instansi_id', $this->filterInstansiTanggal);
        } elseif ($user->type === 'adminPsb') {
            $tanggalQuery->where('instansi_id', $user->instansi_id);
        }

        if ($user->type === 'adminSystem' && $this->filterInstansiJam) {
            $jamQuery->where('instansi_id', $this->filterInstansiJam);
        } elseif ($user->type === 'adminPsb') {
            $jamQuery->where('instansi_id', $user->instansi_id);
        }

        return view('livewire.jadwal.jadwal', [
            'tanggals' => $tanggalQuery->paginate(10, ['*'], 'paginationPageTanggal'),
            'jams' => $jamQuery->paginate(10, ['*'], 'paginationPageJam'),
            'instansis' => $this->instansis,
            'tahun_ajarans' => $this->tahun_ajarans,
        ]);
    }
}
