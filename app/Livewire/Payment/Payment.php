<?php

namespace App\Livewire\Payment;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment as PaymentModel;
use App\Models\TahunAjaran;

#[Layout('layouts.app')]
class Payment extends Component
{
    use WithPagination;

    public $instansi_id;
    public $name;
    public $paymentId = null;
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

        if ($this->instansi_id == 'Semua Instansi') {
            $instansiId = 'Semua Instansi';
        } else {
            $instansiId = $this->instansi_id;
        }

        if ($this->paymentId) {
            $payment = PaymentModel::findOrFail($this->paymentId);
            if ($user->type === 'adminPsb' && (string) $payment->instansi_id !== (string) $user->instansi_id) {
                abort(403);
            }
            $payment->update([
                'instansi_id' => $instansiId,
                'name' => $this->name,
                'tahun_ajaran_id' => $payment->tahun_ajaran_id ?: $tahunAjaranId,
            ]);
            $this->dispatch('notification', ['type' => 'success', 'message' => 'Pembayaran berhasil diperbarui!']);
        } else {
            PaymentModel::create([
                'instansi_id' => $instansiId,
                'name' => $this->name,
                'tahun_ajaran_id' => $tahunAjaranId, // Tambahkan tahun_ajaran_id
            ]);
            $this->dispatch('notification', ['type' => 'success', 'message' => 'Pembayaran berhasil disimpan!']);
        }

        $this->resetForm();
    }

    public function edit($id)
    {
        $user = Auth::user();
        $payment = PaymentModel::findOrFail($id);
        if ($user->type === 'adminPsb' && (string) $payment->instansi_id !== (string) $user->instansi_id) {
            abort(403);
        }
        $this->paymentId = $payment->id;
        $this->instansi_id = $payment->instansi_id;
        $this->name = $payment->name;
    }

    public function delete($id)
    {
        $user = Auth::user();
        $payment = PaymentModel::findOrFail($id);
        if ($user->type === 'adminPsb' && (string) $payment->instansi_id !== (string) $user->instansi_id) {
            abort(403);
        }
        $payment->delete();
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Pembayaran berhasil dihapus!']);
    }

    public function resetForm()
    {
        $this->instansi_id = Auth::user()->type === 'adminPsb' ? Auth::user()->instansi_id : '';
        $this->name = null;
        $this->paymentId = null;
    }


    public function render()
    {
        $user = Auth::user();
        
        // Ambil tahun ajaran yang aktif atau terpilih
        $tahunAjaranId = $this->filter_tahun_ajaran_id;
        $payments = PaymentModel::with(['instansi', 'tahunAjaran'])
            ->when($tahunAjaranId, function ($query) use ($tahunAjaranId) {
                $query->where('tahun_ajaran_id', $tahunAjaranId);
            });

        if ($user->type === 'adminSystem' && $this->filterInstansi) {
            $payments->where('instansi_id', $this->filterInstansi);
        } elseif ($user->type === 'adminPsb') {
            $payments->where(function ($query) use ($user) {
                $query->where('instansi_id', $user->instansi_id)
                    ->orWhere('instansi_id', 'Semua Instansi');
            });
        }

        return view('livewire.payment.payment', [
            'payments' => $payments->paginate(10),
            'instansis' => $this->instansis,
            'tahun_ajarans' => $this->tahun_ajarans,
        ]);
    }
}
