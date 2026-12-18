<?php

namespace App\Livewire\Resume;

use App\Models\User;
use Livewire\Component;
use App\Models\Instansi;
use App\Models\Akademik;
use App\Models\Biodata;
use App\Models\OrangTua;
use App\Models\Document;
use App\Models\Payment;
use App\Models\DocumentUpload;
use App\Models\PaymentUpload;
use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Resume extends Component
{
    public $userId = null;
    public $tahunAjaranId = null;
    public $documents, $payments;
    public $documentsInstansi, $paymentsInstansi;

    public function mount($userId = null)
    {
        $this->userId = $userId;
        $pendaftarans = Pendaftaran::where('user_id', $this->userId)->get();
        $instansi = $pendaftarans->pluck('instansi_id')->toArray();

        $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
        $activeTaId = $tahunAjaranAktif ? $tahunAjaranAktif->id : null;
        $requestedTaId = request()->query('tahun_ajaran_id');

        if ($requestedTaId) {
            $this->tahunAjaranId = (int) $requestedTaId;
        } elseif ($activeTaId && $pendaftarans->contains('tahun_ajaran_id', $activeTaId)) {
            $this->tahunAjaranId = $activeTaId;
        } else {
            $this->tahunAjaranId = $pendaftarans->sortByDesc('tahun_ajaran_id')->first()?->tahun_ajaran_id ?? $activeTaId;
        }

        $this->documents = Document::where('instansi_id', 'Semua Instansi')
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();
        $this->payments = Payment::where('instansi_id', 'Semua Instansi')
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();
        $this->documentsInstansi = Document::whereIn('instansi_id', $instansi)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();
        $this->paymentsInstansi = Payment::whereIn('instansi_id', $instansi)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();
    }

    private function getDocumentStatuses() 
    { 
        $documentStatuses = []; 
        foreach ($this->documents as $document) { 
            $documentUpload = DocumentUpload::where('document_id', $document->id) 
                ->where('user_id', $this->userId)
                ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
                ->first(); 
            $status = $documentUpload ? 'Lengkap' : 'Belum Lengkap'; 
            $documentStatuses[] = [ 
                'document' => $document, 
                'status' => $status, 
                'file_path' => $documentUpload ? $documentUpload->file_path : '', 
            ]; 
        } 
        return $documentStatuses; 
    }

    public function getDocumentStatusesByInstansi($instansiId, $tahunAjaranId = null) 
    { 
        $taId = $tahunAjaranId ?? $this->tahunAjaranId;
        $documentStatuses = []; 
        $documents = Document::where('instansi_id', $instansiId)
            ->when($taId, fn ($q) => $q->where('tahun_ajaran_id', $taId))
            ->get();
        
        foreach ($documents as $document) { 
            $documentUpload = DocumentUpload::where('document_id', $document->id)
                ->where('user_id', $this->userId)
                ->when($taId, fn ($q) => $q->where('tahun_ajaran_id', $taId))
                ->first(); 
            
            $status = $documentUpload ? 'Lengkap' : 'Belum Lengkap';
            
            $documentStatuses[] = [ 
                'document' => $document, 
                'status' => $status, 
                'file_path' => $documentUpload ? $documentUpload->file_path : '',
            ]; 
        }
        
        return $documentStatuses; 
    }

    private function getPaymentStatuses() 
    { 
        $paymentStatuses = []; 
        foreach ($this->payments as $payment) { 
            $paymentUpload = PaymentUpload::where('payment_id', $payment->id) 
                ->where('user_id', $this->userId)
                ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
                ->first(); 
            $status = $paymentUpload ? 'Lengkap' : 'Belum Lengkap'; 
            $paymentStatuses[] = [ 
                'payment' => $payment, 
                'status' => $status, 
                'file_path' => $paymentUpload ? $paymentUpload->file_path : '', 
            ]; 
        } 
        return $paymentStatuses; 
    }

    public function getPaymentStatusesByInstansi($instansiId, $tahunAjaranId = null) 
    { 
        $taId = $tahunAjaranId ?? $this->tahunAjaranId;
        $paymentStatuses = []; 
        $payments = Payment::where('instansi_id', $instansiId)
            ->when($taId, fn ($q) => $q->where('tahun_ajaran_id', $taId))
            ->get();
        
        foreach ($payments as $payment) { 
            $paymentUpload = PaymentUpload::where('payment_id', $payment->id)
                ->where('user_id', $this->userId)
                ->when($taId, fn ($q) => $q->where('tahun_ajaran_id', $taId))
                ->first(); 
            
            $status = $paymentUpload ? 'Lengkap' : 'Belum Lengkap';
            
            $paymentStatuses[] = [ 
                'payment' => $payment, 
                'status' => $status, 
                'file_path' => $paymentUpload ? $paymentUpload->file_path : '',
            ]; 
        }
        
        return $paymentStatuses; 
    }

    public function render()
    {
        $query = Pendaftaran::query();
        
        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        $resumes = $query->with([
            'biodata', 
            'user.province', 
            'user.regency', 
            'user.district', 
            'user.village',
            'instansi',
            'jurusan',
            'orangTua'
        ])->get();

        $resumeUser = $resumes->unique('user_id')->first();
        $user = User::where('id', $this->userId)->first();
        $userName = $user->name ?? 'Nama tidak tersedia';
        $userType = $user->type ?? 'Type tidak tersedia';
        $instansiName = Instansi::where('id', $user->instansi_id ?? null)->value('name') ?? 'Lembaga tidak tersedia';
        $biodata = Biodata::where('user_id', $this->userId)->first();
        $akademik = Akademik::where('user_id', $this->userId)->first();
        $orangTua = OrangTua::where('user_id', $this->userId)->first();

        $instansiIds = $resumes->pluck('instansi_id')->unique()->toArray(); 
        $documentsInstansi = Document::whereIn('instansi_id', $instansiIds)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->with('instansi')->get();
        $paymentsInstansi = Payment::whereIn('instansi_id', $instansiIds)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->with('instansi')->get();

        $documentStatusesByInstansi = [];
        $paymentStatusesByInstansi = [];
        foreach ($resumes as $pendaftaranItem) {
            $instansiId = $pendaftaranItem->instansi_id;
            $taId = $pendaftaranItem->tahun_ajaran_id ?? $this->tahunAjaranId;
            $documentStatusesByInstansi[$instansiId] = $this->getDocumentStatusesByInstansi($instansiId, $taId);
            $paymentStatusesByInstansi[$instansiId] = $this->getPaymentStatusesByInstansi($instansiId, $taId);
        }

        return view('livewire.resume.resume', [
            'resumeUser' => $resumeUser,
            'resumes' => $resumes,
            'userName' => $userName,
            'userType' => $userType,
            'instansiName' => $instansiName,
            'biodata' => $biodata,
            'akademik' => $akademik,
            'orangTua' => $orangTua,
            'documentsInstansi' => $documentsInstansi,
            'paymentsInstansi' => $paymentsInstansi,
            'documentStatuses' => $this->getDocumentStatuses(),
            'paymentStatuses' => $this->getPaymentStatuses(),
            'documentStatusesByInstansi' => $documentStatusesByInstansi,
            'paymentStatusesByInstansi' => $paymentStatusesByInstansi,
            'userId' => $this->userId,
        ]);
    }
}
