<?php

namespace App\Livewire\Pendaftaran;

use Livewire\Component;
use App\Models\Instansi;
use App\Models\TahunAjaran;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Pendaftaran extends Component
{
    public $pendaftaranData;
    public $tahunAjaranId;
    public $tahunAjaranName;

    public function mount()
    {
        $tahunAjaran = TahunAjaran::where('status', true)->first();
        $this->tahunAjaranId = $tahunAjaran ? $tahunAjaran->id : null;
        $this->tahunAjaranName = $tahunAjaran ? $tahunAjaran->name : null;
        
        $this->pendaftaranData = Instansi::with(['pendaftarans' => function ($query) { 
            $query->where('tahun_ajaran_id', $this->tahunAjaranId); }])->get()->map(function ($instansi) {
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
        return view('livewire.pendaftaran.pendaftaran', [ 
            'pendaftaranData' => $this->pendaftaranData,
            'tahunAjaranName' => $this->tahunAjaranName,
        ]);
    }
}
