<?php

namespace App\Livewire\Pendaftaran;

use Livewire\Component;
use App\Models\Instansi;
use App\Models\TahunAjaran;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class PendaftaranSantri extends Component
{
    public $pendaftaranData;
    public $status = [];
    public $tahunAjaranId;
    public $tahunAjaranName;

    public function mount()
    {
        $tahunAjaran = TahunAjaran::where('status', true)->first();
        $this->tahunAjaranId = $tahunAjaran ? $tahunAjaran->id : null;
        $this->tahunAjaranName = $tahunAjaran ? $tahunAjaran->name : null;
        
        $this->status = Instansi::pluck('status', 'id')->toArray();
        $this->pendaftaranData = Instansi::with(['pendaftarans' => function ($query) { 
            $query->where('tahun_ajaran_id', $this->tahunAjaranId); }])->get()->map(function ($instansi) {
            return [ 
                'id' => $instansi->id, 
                'name' => $instansi->name, 
                'judul' => $instansi->judul, 
                'status' => $this->status, 
                'total_pendaftar' => $instansi->pendaftarans->count(), 
                'total_pending' => $instansi->pendaftarans->where('status', 'Pending')->count(), 
                'total_diterima' => $instansi->pendaftarans->where('status', 'Diterima')->count(), 
            ]; 
        }); 
    }

    public function updatedStatus($value, $instansiId) 
    {
        $instansi = Instansi::find($instansiId); 
        if ($instansi) { 
            $instansi->status = $value; 
            $instansi->save(); 

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Status instansi berhasil diperbarui.']);
        } else { 
            session()->flash('error', 'Instansi tidak ditemukan.'); 
        } 
    }

    public function render()
    {
        return view('livewire.pendaftaran.pendaftaran-santri', [ 
            'pendaftaranData' => $this->pendaftaranData,
            'tahunAjaranName' => $this->tahunAjaranName,
        ]);
    }
}
