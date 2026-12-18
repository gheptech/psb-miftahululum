<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use App\Models\Instansi;
use App\Models\TahunAjaran;

class DashboardAdminSystem extends Component
{
    public $pendaftaranData;
    public $tahunAjaranId;

    public function mount()
    {
        $this->tahunAjaranId = TahunAjaran::where('status', true)->value('id');

        $this->pendaftaranData = Instansi::with(['pendaftarans' => function ($query) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId);
        }])->get()->map(function ($instansi) {
            return [
                'id' => $instansi->id,
                'name' => $instansi->name,
                'status' => $instansi->status,
                'total_pendaftar' => $instansi->pendaftarans->count(),
                'total_pending' => $instansi->pendaftarans->where('status', 'Pending')->count(),
                'total_diterima' => $instansi->pendaftarans->where('status', 'Diterima')->count(),
            ];
        });
    }


    public function render()
    {
        return view('livewire.dashboard.dashboard-admin-system', [ 
            'pendaftaranData' => $this->pendaftaranData,
        ]);
    }
}
