<?php

use App\Http\Controllers\MemberController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Middleware\CheckAdminAccess;
use App\Http\Middleware\CheckAdminSystem;
use App\Http\Middleware\CheckUser;
use App\Http\Middleware\CheckUserType;
use App\Livewire\Akademik\AkademikForm;
use App\Livewire\Biodata\BiodataForm;
use App\Livewire\DataPendaftaran\DataPendaftaran;
use App\Livewire\DataPendaftaran\DataPendaftaranSantri;
use App\Livewire\Document\Document;
use App\Livewire\DocumentUpload\DocumentUploadForm;
use App\Livewire\Instansi\Instansi;
use App\Livewire\JadwalPendaftaran\JadwalPendaftaran;
use App\Livewire\Jurusan\Jurusan;
use App\Livewire\OrangTua\OrangTuaForm;
use App\Livewire\Payment\Payment;
use App\Livewire\PaymentUpload\PaymentUploadForm;
use App\Livewire\Pendaftaran\Pendaftaran;
use App\Livewire\Pendaftaran\PendaftaranForm;
use App\Livewire\Portal\Portal;
use App\Livewire\Resume\Resume;
use App\Livewire\Status\Status;
use App\Livewire\TahunAjaran\TahunAjaran;
use App\Livewire\User\User;
use App\Livewire\Welcome\Welcome;
use App\Livewire\Whatsapp\Whatsapp;
use Illuminate\Support\Facades\Route;

Route::get('/storage-link', function () {
    $targetFolder = base_path().'/storage/app/public';
    $linkFolder = $_SERVER['DOCUMENT_ROOT'].'/storage';
    symlink($targetFolder, $linkFolder);
});

Route::get('/', Welcome::class)->name('welcome');
Route::get('status-pendaftaran', Status::class)->name('status-pendaftaran');
Route::view('table', 'table')->name('table');
Route::get('/download-formulir/{pendaftaranId}', [PendaftaranController::class, 'downloadFormulirPdf'])
    ->name('download.formulir');

Route::middleware(['auth', 'verified'])->group(function () {
    // Route yang dapat diakses oleh semua pengguna yang terautentikasi
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('form-biodata/{userId}', BiodataForm::class)->name('form.biodata-edit');
    Route::get('form-akademik/{userId}', AkademikForm::class)->name('form.akademik-edit');
    Route::get('form-orang-tua/{userId}', OrangTuaForm::class)->name('form.orang-tua-edit');
    Route::get('form-document-upload/{userId}', DocumentUploadForm::class)->name('form.document-upload-edit');
    Route::get('form-payment-upload/{userId}', PaymentUploadForm::class)->name('form.payment-upload-edit');
    Route::view('pendaftaran', 'pendaftaran')->name('pendaftaran');
    Route::get('pendaftaran/{instansi_id}', Pendaftaran::class)->name('pendaftaran.instansi');
    Route::get('form-pendaftaran/{instansi_id}', PendaftaranForm::class)->name('form.pendaftaran');
    Route::get('resume/{userId}', Resume::class)->name('resume.santri');
    Route::view('profile', 'profile')->name('profile');

    Route::middleware([CheckUser::class])->group(function () { // middleware untuk user atau santri
        Route::get('form-biodata', BiodataForm::class)->name('form.biodata');
        Route::get('form-akademik', AkademikForm::class)->name('form.akademik');
        Route::get('form-orang-tua', OrangTuaForm::class)->name('form.orang-tua');
        Route::get('form-document-upload', DocumentUploadForm::class)->name('form.document-upload');
        Route::get('form-payment-upload', PaymentUploadForm::class)->name('form.payment-upload');
        Route::get('data-pendaftaran-santri', DataPendaftaranSantri::class)->name('data.pendaftaran-santri');
    });

    // Route yang dilindungi oleh middleware CheckUserType
    Route::middleware([CheckUserType::class])->group(function () {
        // Route yang hanya dapat diakses oleh adminSystem dan adminPsb
        Route::middleware([CheckAdminAccess::class])->group(function () {
            Route::get('jurusan', Jurusan::class)->name('jurusan');
            Route::get('document', Document::class)->name('document');
            Route::get('payment', Payment::class)->name('payment');
            Route::resource('member', MemberController::class);
            Route::get('data-pendaftaran', DataPendaftaran::class)->name('data.pendaftaran');
            Route::get('/download-documents/{pendaftaranId}', [DataPendaftaran::class, 'downloadAllDocuments'])->name('download.documents');
            Route::get('/download-payments/{pendaftaranId}', [DataPendaftaran::class, 'downloadAllPayments'])->name('download.payments');
            Route::get('user', User::class)->name('user');
        });

        // Route yang hanya dapat diakses oleh adminSystem
        Route::middleware([CheckAdminSystem::class])->group(function () {
            Route::get('instansi', Instansi::class)->name('instansi');
            Route::get('tahun-ajaran', TahunAjaran::class)->name('tahun-ajaran');
            Route::view('formulir', 'formulir')->name('formulir');
            Route::view('informasi', 'informasi')->name('informasi');
            Route::get('whatsapp', Whatsapp::class)->name('whatsapp');
            Route::get('portal', Portal::class)->name('portal-menu');
            Route::get('/test-modal', \App\Livewire\TestModal::class);
            Route::get('/jadwal-pendaftaran', JadwalPendaftaran::class)->name('jadwal.pendaftaran');
        });
    });
});

require __DIR__.'/auth.php';