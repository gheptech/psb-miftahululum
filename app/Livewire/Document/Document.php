<?php

namespace App\Livewire\Document;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Document as DocumentModel;
use App\Models\TahunAjaran;

#[Layout('layouts.app')]
class Document extends Component
{
    use WithPagination;

    public $instansi_id;
    public $name;
    public $documentId = null;
    public $instansis;
    public $filterInstansi = null;
    public $filter_tahun_ajaran_id;
    public $tahun_ajarans;

    protected $rules = [
        'instansi_id' => 'required|string|max:255',
        'name' => 'required|string|max:255',
    ];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $user = Auth::user();

        $this->tahun_ajarans = TahunAjaran::all();

        // Ambil tahun ajaran yang aktif
        $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
        $this->filter_tahun_ajaran_id = $tahunAjaranAktif ? $tahunAjaranAktif->id : null;

        if ($user->type === 'adminSystem') {
            $this->instansis = Instansi::all();
        } elseif ($user->type === 'adminPsb') {
            $this->instansi_id = $user->instansi_id;
        }
    }

    public function updatingFilterInstansi()
    {
        $this->resetPage();
    }

    public function updatingFilterTahunAjaranId()
    {
        $this->resetPage();
    }

    public function save()
    {
        $user = Auth::user(); 
        // Tetapkan instansi_id berdasarkan tipe pengguna 
        if ($user->type === 'adminPsb') { 
            $this->instansi_id = $user->instansi_id; 
        } else { 
            $this->validate([ 'instansi_id' => 'required|string|max:255', ]); 
        } 
        // Validasi data lainnya 
        $this->validate([ 'name' => 'required|string|max:255', ]);

        // Gunakan tahun ajaran terpilih di filter, atau fallback ke tahun ajaran aktif
        $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
        $tahunAjaranId = $this->filter_tahun_ajaran_id ?: ($tahunAjaranAktif ? $tahunAjaranAktif->id : null);

        // Pastikan instansi_id diatur dengan benar
        if ($user->type === 'adminPsb') {
            $instansiId = $user->instansi_id;
        } else {
            $instansiId = $this->instansi_id;
        }

        if ($this->documentId) {
            $document = DocumentModel::findOrFail($this->documentId);
            if ($user->type === 'adminPsb' && (string) $document->instansi_id !== (string) $user->instansi_id) {
                abort(403);
            }
            $document->update([
                'instansi_id' => $instansiId,
                'name' => $this->name,
                'tahun_ajaran_id' => $document->tahun_ajaran_id ?: $tahunAjaranId,
            ]);
            $this->dispatch('notification', ['type' => 'success', 'message' => 'Dokumen berhasil diperbarui!']);
        } else {
            DocumentModel::create([
                'instansi_id' => $instansiId,
                'name' => $this->name,
                'tahun_ajaran_id' => $tahunAjaranId,
            ]);
            $this->dispatch('notification', ['type' => 'success', 'message' => 'Dokumen berhasil disimpan!']);
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $user = Auth::user();
        $document = DocumentModel::findOrFail($id);
        if ($user->type === 'adminPsb' && (string) $document->instansi_id !== (string) $user->instansi_id) {
            abort(403);
        }
        $this->documentId = $document->id;
        $this->instansi_id = $document->instansi_id;
        $this->name = $document->name;
    }

    public function delete($id)
    {
        $user = Auth::user();
        $document = DocumentModel::findOrFail($id);
        if ($user->type === 'adminPsb' && (string) $document->instansi_id !== (string) $user->instansi_id) {
            abort(403);
        }
        $document->delete();
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Dokumen berhasil dihapus!']);
    }

    public function resetForm()
    {
        $this->instansi_id = Auth::user()->type === 'adminPsb' ? Auth::user()->instansi_id : '';
        $this->name = null;
        $this->documentId = null;
    }

    public function render()
    {
        $user = Auth::user();
        
        // Ambil tahun ajaran yang aktif atau terpilih
        $tahunAjaranId = $this->filter_tahun_ajaran_id;
        $documents = DocumentModel::with(['instansi', 'tahunAjaran'])
            ->when($tahunAjaranId, function ($query) use ($tahunAjaranId) {
                $query->where('tahun_ajaran_id', $tahunAjaranId);
            });

        if ($user->type === 'adminSystem' && $this->filterInstansi) {
            $documents->where('instansi_id', $this->filterInstansi);
        } elseif ($user->type === 'adminPsb') {
            $documents->where(function ($query) use ($user) {
                $query->where('instansi_id', $user->instansi_id)
                    ->orWhere('instansi_id', 'Semua Instansi');
            });
        }

        return view('livewire.document.document', [
            'documents' => $documents->paginate(10),
            'instansis' => $this->instansis,
            'tahun_ajarans' => $this->tahun_ajarans,
        ]);
    }
}
