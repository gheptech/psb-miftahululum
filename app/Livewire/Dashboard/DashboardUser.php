<?php

namespace App\Livewire\Dashboard;

use App\Models\Biodata;
use App\Models\Payment;
use Livewire\Component;
use App\Models\Akademik;
use App\Models\Document;
use App\Models\OrangTua;
use App\Models\Pendaftaran;
use App\Models\PaymentUpload;
use App\Models\DocumentUpload;
use App\Models\TahunAjaran;
use App\Models\InformasiDashboard;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\InformasiDashboardTambahan;

class DashboardUser extends Component
{
    public $informasis;
    public $informasisTambahan;
    public $showModal = false;
    public $hasBiodata;
    public $hasAkademik;
    public $hasOrangTua;
    public $user;
    public $statusDocument;
    public $statusPayment;
    public $hasInstansiPayments;
    public $hasRegistration = false;

    public function mount()
    {
        // Check if the modal should be shown
        if (Auth::check() && Auth::user()->type === 'user' && !Session::has('welcome_shown')) {
            $this->showModal = true;
            Session::put('welcome_shown', true);
        }

        $this->informasis = InformasiDashboard::all();
        $this->informasisTambahan = InformasiDashboardTambahan::all();
        $this->hasBiodata = Biodata::where('user_id', Auth::id())->exists();
        $this->hasAkademik = Akademik::where('user_id', Auth::id())->exists();
        $this->hasOrangTua = OrangTua::where('user_id', Auth::id())->exists();

        $tahunAjaranAktifId = TahunAjaran::where('status', true)->value('id');

        // Check document upload statusDocument for "Semua Instansi"
        $allInstansiDocuments = Document::where('instansi_id', 'Semua Instansi')
            ->when($tahunAjaranAktifId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktifId))
            ->get();
        $userUploadedDocumentsCount = DocumentUpload::where('user_id', Auth::id())
            ->when($tahunAjaranAktifId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktifId))
            ->whereIn('document_id', $allInstansiDocuments->pluck('id'))
            ->count();

        if ($userUploadedDocumentsCount == $allInstansiDocuments->count()) {
            $this->statusDocument = 'Lengkap';
        } else {
            $this->statusDocument = 'Belum Lengkap';
        }

        // Default status sebagai "Belum Lengkap"
        $this->statusPayment = 'Belum Lengkap';

        // Cek apakah user_id ada di Pendaftaran
        $userRegistrations = Pendaftaran::where('user_id', Auth::id())->get();
        $this->hasRegistration = $userRegistrations->count() > 0;

        if ($userRegistrations->count() > 0) {
            // Jika user memiliki lebih dari satu pendaftaran, cek kolom payment
            $statusPayments = $userRegistrations->pluck('payment');

            // Jika semua payment berstatus "Terverifikasi"
            if ($statusPayments->every(fn($status) => $status === 'Terverifikasi')) {
                $this->statusPayment = 'Lengkap';
            }
        }

        // Cek apakah ada Payment dengan instansi_id = 'Semua Instansi'
        $this->hasInstansiPayments = Payment::where('instansi_id', 'Semua Instansi')
            ->when($tahunAjaranAktifId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranAktifId))
            ->exists();

    }

    public function render()
    {
        return view('livewire.dashboard.dashboard-user', [
            'informasis' => $this->informasis,
            'informasisTambahan' => $this->informasisTambahan,
            'hasBiodata' => $this->hasBiodata,
            'hasAkademik' => $this->hasAkademik,
            'hasOrangTua' => $this->hasOrangTua,
            'showModal' => $this->showModal,
            'statusDocument' => $this->statusDocument,
            'statusPayment' => $this->statusPayment,
        ]);
    }
}
