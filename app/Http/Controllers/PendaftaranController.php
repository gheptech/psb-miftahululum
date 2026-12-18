<?php

namespace App\Http\Controllers;

// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
// use App\Models\TahunAjaran;
use App\Models\Pendaftaran;
use App\Models\Instansi;
use App\Models\DocumentUpload; 
// use App\Models\PaymentUpload; 
// use App\Exports\PendaftaranExport;
// use Maatwebsite\Excel\Facades\Excel;

use Carbon\Carbon;
use App\Models\FormulirHeader;
use App\Models\FormulirTandaTangan;
use App\Models\FormulirCatatan;
// use App\Models\User;
use App\Models\Biodata;
use App\Models\Regency;
use App\Models\Village;
use App\Models\District;
use App\Models\Jurusan;
use App\Models\OrangTua;
use App\Models\Province;
use App\Models\Document; 
use App\Models\Akademik;

class PendaftaranController extends Controller
{
    public $document = [];
    public $payment = [];
    public $daftarUlang = [];
    public $status = [];
    public $catatan, $pendaftaranId;
    public $pendaftaranIdToDelete;

    public $header; public $tandaTangan; public $user; public $biodata;
    public $province; public $regency; public $district; public $village;
    public $orangTua; public $tanggalFormat; public $tanggalLahir; public $no_daftar; public $nisn;
    public $instansi; public $jurusan; public $pendaftaran; public $catatans;
    public $akademik; public $nama_sekolah_asal; public $alamat_sekolah_asal; public $documentsComplete;

    public function checkDocumentsComplete($userId, $instansiId, $tahunAjaranId = null) 
    { 
        // Mengambil semua dokumen yang terkait dengan instansi tertentu dan "Semua Instansi" 
        $documents = Document::where(function ($query) use ($instansiId) {
                $query->where('instansi_id', $instansiId)
                    ->orWhere('instansi_id', 'Semua Instansi');
            })
            ->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
            ->get(); 

        // Mengambil semua upload dokumen yang sudah diunggah oleh user 
        $uploadedDocuments = DocumentUpload::where('user_id', $userId)
            ->when($tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $tahunAjaranId))
            ->whereIn('document_id', $documents->pluck('id'))
            ->get(); 

        // Memeriksa apakah semua dokumen sudah diunggah 
        foreach ($documents as $document) { 
            $uploaded = $uploadedDocuments->firstWhere('document_id', $document->id); 
            if (!$uploaded) { 
                return 'Belum Lengkap'; // Jika ada dokumen yang belum diunggah 
            } 
        } 
        return 'Lengkap'; // Semua dokumen sudah lengkap diunggah 
    }

    public function downloadFormulirPdf($pendaftaranId)
    {
        $this->header = FormulirHeader::first();
        $this->tandaTangan = FormulirTandaTangan::first();

        $this->pendaftaran = Pendaftaran::where('id', $pendaftaranId)->first();
        $status = $this->pendaftaran->status;
        $this->catatans = FormulirCatatan::where('judul', $status)->get();

        $this->instansi = Instansi::where('id', $this->pendaftaran->instansi_id)->first();
        $this->jurusan = Jurusan::where('id', $this->pendaftaran->jurusan_id)->first();

        $akademik = Akademik::where('user_id', $this->pendaftaran->user_id)->first();
        $this->nisn = $akademik->nisn;
        $this->nama_sekolah_asal = $akademik->nama_sekolah_asal;
        $this->alamat_sekolah_asal = $akademik->alamat_sekolah_asal;

        $this->biodata = Biodata::where('user_id', $this->pendaftaran->user_id)->first();
        $this->province = Province::where('id',  $this->biodata->province_id)->first();
        $this->regency = Regency::where('id',  $this->biodata->regency_id)->first();
        $this->district = District::where('id',  $this->biodata->district_id)->first();
        $this->village = Village::where('id',  $this->biodata->village_id)->first();

        $lokasi = $this->biodata->tempat_lahir; 
        $tanggal = Carbon::parse($this->biodata->tanggal_lahir); 
        $this->tanggalLahir = $lokasi . ', ' . $tanggal->locale('id')->translatedFormat('d F Y'); 

        $this->orangTua = OrangTua::where('user_id', $this->pendaftaran->user_id)->first();
        $this->tanggalFormat = 'Demak, ' . Carbon::now()->locale('id')->translatedFormat('d F Y');

        $this->documentsComplete = $this->checkDocumentsComplete($this->pendaftaran->user_id, $this->pendaftaran->instansi_id, $this->pendaftaran->tahun_ajaran_id);

        $pdf = Pdf::loadView('livewire.download.formulir', [
            'no_daftar' => $this->pendaftaran->no_daftar,
            'header' => $this->header,
            'tandaTangan' => $this->tandaTangan,
            'catatans' => $this->catatans,
            'pendaftaran' => $this->pendaftaran,
            'biodata' => $this->biodata,
            'orangTua' => $this->orangTua,
            'province' => $this->province,
            'regency' => $this->regency,
            'district' => $this->district,
            'village' => $this->village,
            'tanggalLahir' => $this->tanggalLahir,
            'tanggalFormat' => $this->tanggalFormat,
            'instansi' => $this->instansi,
            'jurusan' => $this->jurusan,
            'nisn' => $this->nisn,
            'nama_sekolah_asal' => $this->nama_sekolah_asal,
            'alamat_sekolah_asal' => $this->alamat_sekolah_asal,
            'documentsComplete' => $this->documentsComplete,
        ]);

        $namaUser = $this->biodata->name;
        $instansi_judul = $this->instansi->judul;
        $fileName = "FORMULIR-PENDAFTARAN-{$instansi_judul}-{$namaUser}.pdf";

        return response()->streamDownload(
            fn () => print($pdf->output()), $fileName
        );
    }
}
