<?php
namespace App\Livewire\Status;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Pendaftaran; 
use App\Models\Biodata;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\FormulirHeader;
use App\Models\FormulirTandaTangan;
use App\Models\FormulirCatatan;
use App\Models\Regency;
use App\Models\Village;
use App\Models\District;
use App\Models\Instansi;
use App\Models\Jurusan;
use App\Models\OrangTua;
use App\Models\Province;
use App\Models\Document;
use App\Models\DocumentUpload; 
use App\Models\Akademik;

#[Layout('layouts.portal')]
class Status extends Component
{
    public $search;
    public $pendaftarans;

    public $header; public $tandaTangan; public $user; public $biodata;
    public $province; public $regency; public $district; public $village;
    public $orangTua; public $tanggalFormat; public $tanggalLahir; public $no_daftar;
    public $instansi; public $jurusan; public $pendaftaran; public $catatans;
    public $akademik; public $nama_sekolah_asal; public $alamat_sekolah_asal; public $documentsComplete;

    public function cekStatus() 
    {
        $this->pendaftarans = collect(); 

        // Regex untuk memeriksa no_daftar yang lebih fleksibel
        // $noDaftarPattern = '/^[0-9]+\/PSB\.[A-Z0-9\-]+\/[0-9]{4}(\-[0-9]{4})?$/';
        // $noDaftarPattern = '/^[0-9]+\/PSB\.[A-Za-z0-9\-]+\/[0-9]{4}(\-[0-9]{4})?$/';
        $noDaftarPattern = '/^[0-9]+\/PSB\.[A-Za-z0-9\-]+\/[0-9]{4}(\/[0-9]{4}|\-[0-9]{4})?$/';

        if (preg_match($noDaftarPattern, $this->search)) {
            // Cek berdasarkan no_daftar dan ambil relasi biodata
            $pendaftaran = Pendaftaran::with('biodata')->where('no_daftar', $this->search)->first();
            if ($pendaftaran) {
                $this->pendaftarans = collect([$pendaftaran]);
            } else {
                session()->flash('error', 'Pendaftaran dengan nomor pendaftaran: ' . $this->search . ' tidak ditemukan.');
            }
        } elseif (ctype_digit($this->search) && strlen($this->search) == 16) {
            // Cek berdasarkan NIK di model Biodata
            $biodata = Biodata::where('nik', $this->search)->first();
            if ($biodata) {
                $this->pendaftarans = Pendaftaran::with('biodata')->where('user_id', $biodata->user_id)->get();
                if ($this->pendaftarans->isEmpty()) {
                    session()->flash('error', 'Pendaftaran dengan NIK: ' . $this->search . ' tidak ditemukan.');
                }
            } else {
                session()->flash('error', 'Biodata dengan NIK: ' . $this->search . ' tidak ditemukan.');
            }
        } else {
            if (ctype_digit($this->search)) {
                session()->flash('error', 'NIK harus terdiri dari 16 digit.');
            } else {
                session()->flash('error', 'Format input tidak valid.');
            }
            return;
        }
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

        $pdf = PDF::loadView('livewire.download.formulir', [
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

    public function render()
    {
        return view('livewire.status.status', ['pendaftarans' => $this->pendaftarans]);
    }
}
