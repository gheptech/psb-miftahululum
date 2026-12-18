<?php

namespace App\Livewire\Dashboard;

use App\Models\Jurusan;
use Livewire\Component;
use App\Models\Instansi;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\Auth;

class DashboardAdminPsb extends Component
{
    public $pendaftaranData;
    public $pendaftaranJurusan;
    public $tahunAjaranId;

    public function mount()
    {
        $user = Auth::user();
        $instansiId = $user->instansi_id;

        $this->tahunAjaranId = TahunAjaran::where('status', true)->value('id');

        // Mengambil data pendaftaran instansi berdasarkan tahun ajaran
        $this->pendaftaranData = Instansi::with(['pendaftarans' => function ($query) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId);
        }])->where('id', $instansiId)
        ->get()
        ->map(function ($instansi) {
            return [
                'id' => $instansi->id,
                'judul' => $instansi->judul,
                'name' => $instansi->name,
                'status' => $instansi->status,
                'total_pendaftar' => $instansi->pendaftarans->count(),
                'total_pending' => $instansi->pendaftarans->where('status', 'Pending')->count(),
                'total_diterima' => $instansi->pendaftarans->where('status', 'Diterima')->count(),
            ];
        });

        // Mengambil data pendaftaran jurusan berdasarkan tahun ajaran
        $this->pendaftaranJurusan = Jurusan::with(['pendaftarans' => function ($query) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId)->with('biodata');
        }])->where('instansi_id', $instansiId)
        ->get()
        ->map(function ($jurusan) {
            return [
                'judul' => $jurusan->judul,
                'name' => $jurusan->name,
                'pspt_pi' => $jurusan->pendaftarans->filter(function ($pendaftaran) {
                    return $pendaftaran->biodata?->jenis_kelamin == 'Perempuan';
                })->count(),
                'pspt_pa' => $jurusan->pendaftarans->filter(function ($pendaftaran) {
                    return $pendaftaran->biodata?->jenis_kelamin == 'Laki-laki';
                })->count(),
                'total' => $jurusan->pendaftarans->count(),
            ];
        });
    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-admin-psb', [
            'pendaftaranData' => $this->pendaftaranData,
            'pendaftaranJurusan' => $this->pendaftaranJurusan,
        ]);
    }
}

