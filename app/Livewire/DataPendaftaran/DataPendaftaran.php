<?php

namespace App\Livewire\DataPendaftaran;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\TahunAjaran;
use App\Models\Pendaftaran;
use App\Models\Instansi;
use App\Models\DocumentUpload; 
use App\Models\PaymentUpload; 
use App\Exports\PendaftaranExport;
use Maatwebsite\Excel\Facades\Excel;

// use Carbon\Carbon;
use App\Models\FormulirHeader;
use App\Models\FormulirTandaTangan;
// use App\Models\FormulirCatatan;
// use App\Models\User;
// use App\Models\Biodata;
// use App\Models\Regency;
// use App\Models\Village;
// use App\Models\District;
use App\Models\Jurusan;
// use App\Models\OrangTua;
// use App\Models\Province;
// use App\Models\Document; 
// use App\Models\Akademik;

use App\Services\WhatsAppService;

#[Layout('layouts.app')]
class DataPendaftaran extends Component
{
    use WithPagination;
    public $perPage = 10;
    public $search = '';
    public $sortByColumn = 'created_at'; // Set ke kolom timestamp
    public $sortDirection = 'DESC'; // Default ke DESC untuk data terbaru

    protected $paginationTheme = 'bootstrap';
    public $tahunAjaranId, $instansiId;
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

    protected $listeners = ['statusUpdated'];

    public function mount($instansi_id = null)
    {
        $this->tahunAjaranId = TahunAjaran::where('status', true)->first()->id;
        $this->document = Pendaftaran::pluck('document', 'id')->toArray();
        $this->payment = Pendaftaran::pluck('payment', 'id')->toArray();
        $this->daftarUlang = Pendaftaran::pluck('daftar_ulang', 'id')->toArray();
        $this->status = Pendaftaran::pluck('status', 'id')->toArray();

        if ($instansi_id) {
            $this->instansiId = $instansi_id;
        } elseif (Auth::user()->type == 'adminSystem') {
            $this->instansiId = null;
        } else {
            $this->instansiId = Auth::user()->instansi_id;
        }
    }

    public function editCatatan($pendaftaranId)
    {
        $this->pendaftaranId = $pendaftaranId;
        $pendaftaran = Pendaftaran::findOrFail($pendaftaranId);
        $this->catatan = $pendaftaran->catatan;
        $this->dispatch('show-catatan-modal');
    }

    public function saveNote()
    {
        $pendaftaran = Pendaftaran::findOrFail($this->pendaftaranId);
        $pendaftaran->catatan = $this->catatan;
        $pendaftaran->save();

        session()->flash('message', 'Catatan berhasil disimpan.');
        $this->dispatch('notification', ['type' => 'success', 'message' => 'Catatan berhasil disimpan!']);

        $this->dispatch('hide-catatan-modal');
    }

    public function downloadAllDocuments($pendaftaranId) 
    { 
        $pendaftaran = Pendaftaran::with('biodata', 'instansi')->find($pendaftaranId);
        if (!$pendaftaran) { 
            session()->flash('error', 'Document tidak ditemukan.'); 
            return redirect()->back(); 
        }

        $userId = $pendaftaran->user_id;
        $documents = DocumentUpload::where('user_id', $userId) 
                                    ->where(function($query) use ($pendaftaran) { 
                                        $query->where('instansi_id', $pendaftaran->instansi_id) 
                                        ->orWhere('instansi_id', 'Semua Instansi'); 
                                    }) 
                                    ->get();
        if ($documents->isEmpty()) { 
            session()->flash('error', 'Dokumen tidak ditemukan untuk lembaga yang dipilih.'); 
            return redirect()->back(); 
        }

        $instansiJudul = $pendaftaran->instansi ? $pendaftaran->instansi->judul : 'LEMBAGA'; 
        $biodataName = $pendaftaran->biodata ? $pendaftaran->biodata->name : 'NAMA';

        $zipFileName = 'DOCUMENT-' . strtoupper(str_replace(' ', '-', $instansiJudul)) . '-' . strtoupper(str_replace(' ', '-', $biodataName)) . '.zip'; 
        $zipFilePath = storage_path('app/public/documents/' . $zipFileName);

        // Membuat objek ZipArchive 
        $zip = new \ZipArchive();
        // Membuka atau membuat file zip 
        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) { 
            foreach ($documents as $document) { 
                $filePath = storage_path('app/public/documents/' . $document->file_path); 
                if (file_exists($filePath)) { 
                    $zip->addFile($filePath, basename($filePath)); 
                } else { 
                    session()->flash('error', "File tidak ditemukan: $filePath"); 
                    return;
                }
            } 
            $zip->close(); 
            // session()->flash('success', 'File zip berhasil dibuat.');
        } else { 
            return response()->json(['message' => 'Gagal membuat file zip'], 500); 
        } 
        // Mengirimkan file zip sebagai respons unduhan 
        // $publicUrl = asset('public/storage/documents/' . $zipFileName); 
        $publicUrl = storage_path('app/public/documents/' .$zipFileName);
        return response()->download($publicUrl)->deleteFileAfterSend(true); 
    }

    public function downloadAllPayments($pendaftaranId) 
    { 
        $pendaftaran = Pendaftaran::with('biodata', 'instansi')->find($pendaftaranId);
        if (!$pendaftaran) { 
            session()->flash('error', 'Pembayaran tidak ditemukan.'); 
            return redirect()->back(); 
        }

        $userId = $pendaftaran->user_id; 
        $payments = PaymentUpload::where('user_id', $userId) 
                                    ->where(function($query) use ($pendaftaran) { 
                                        $query->where('instansi_id', $pendaftaran->instansi_id) 
                                        ->orWhere('instansi_id', 'Semua Instansi'); 
                                    }) 
                                    ->get();
        if ($payments->isEmpty()) { 
            session()->flash('error', 'Pembayaran tidak ditemukan untuk lembaga yang dipilih.'); 
            return redirect()->back(); 
        }

        $instansiJudul = $pendaftaran->instansi ? $pendaftaran->instansi->judul : 'INSTANSI'; 
        $biodataName = $pendaftaran->biodata ? $pendaftaran->biodata->name : 'NAMA';

        $zipFileName = 'PEMBAYARAN-' . strtoupper(str_replace(' ', '-', $instansiJudul)) . '-' . strtoupper(str_replace(' ', '-', $biodataName)) . '.zip'; 
        $zipFilePath = storage_path('app/public/payments/' . $zipFileName);

        // Membuat objek ZipArchive 
        $zip = new \ZipArchive();
        // Membuka atau membuat file zip 
        if ($zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) === TRUE) { 
            foreach ($payments as $payment) { 
                $filePath = storage_path('app/public/payments/' . $payment->file_path); 
                if (file_exists($filePath)) { 
                    $zip->addFile($filePath, basename($filePath)); 
                } else { 
                    session()->flash('error', "File tidak ditemukan: $filePath"); 
                    return;
                }
            } 
            $zip->close(); 
            // session()->flash('success', 'File zip berhasil dibuat.');
        } else { 
            return response()->json(['message' => 'Gagal membuat file zip'], 500); 
        } 
        // Mengirimkan file zip sebagai respons unduhan 
        // $publicUrl = asset('public/storage/documents/' . $zipFileName); 
        $publicUrl = storage_path('app/public/payments/' .$zipFileName);
        return response()->download($publicUrl)->deleteFileAfterSend(true); 
    }

    public function updatedDocument($value, $pendaftaranId) 
    { 
        $value = $value === '' ? null : $value; // ubah string kosong jadi null
        
        $pendaftaran = Pendaftaran::find($pendaftaranId); 
        if ($pendaftaran) { 
            $pendaftaran->document = $value; 
            $pendaftaran->save(); 

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Status dokumen berhasil diperbarui.']);
        } else { 
            session()->flash('error', 'Pendaftaran tidak ditemukan.'); 
        } 
    }

    public function updatedPayment($value, $pendaftaranId) 
    { 
        $value = $value === '' ? null : $value; // ubah string kosong jadi null

        $pendaftaran = Pendaftaran::find($pendaftaranId); 
        if ($pendaftaran) { 
            $pendaftaran->payment = $value; 
            $pendaftaran->save(); 

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Status pembayaran berhasil diperbarui.']);
        } else { 
            session()->flash('error', 'Pendaftaran tidak ditemukan.'); 
        } 
    }

    public function updatedDaftarUlang($value, $pendaftaranId)
    {
        $value = $value === '' ? null : $value; // ubah string kosong jadi null

        $pendaftaran = Pendaftaran::find($pendaftaranId);
        if ($pendaftaran) {
            $pendaftaran->daftar_ulang = $value;
            $pendaftaran->save();

            $this->dispatch('notification', [
                'type' => 'success',
                'message' => 'Status Berkas berhasil diperbarui.'
            ]);
        } else {
            session()->flash('error', 'Pendaftaran tidak ditemukan.');
        }
    }

    public function updatedStatus($value, $pendaftaranId, WhatsAppService $whatsAppService) 
    {
        $pendaftaran = Pendaftaran::find($pendaftaranId); 
        if ($pendaftaran) { 
            $pendaftaran->status = $value; 
            $pendaftaran->save(); 

            if ($value == 'Diterima') {
                $phoneNumber = $pendaftaran->biodata->phone; 
                $instansi = $pendaftaran->instansi->name;
                $message = "Selamat!\n\n" .
                            "Status pendaftaran Anda di *{$instansi}* dengan nomor pendaftaran:\n*{$pendaftaran->no_daftar}*\n\n" .
                            "telah *Diterima*.\n\n" .
                            "Terima kasih atas kepercayaan Anda\n" .
                            "Selamat bergabung bersama kami.";
                $whatsAppService->sendWhatsAppNotification($phoneNumber, $message);
            }

            $this->dispatch('notification', ['type' => 'success', 'message' => 'Status Pendaftaran berhasil diperbarui.']);
        } else { 
            session()->flash('error', 'Pendaftaran tidak ditemukan.'); 
        } 
    }

    public function confirmDelete($pendaftaranId) 
    { 
        $this->pendaftaranIdToDelete = $pendaftaranId; 
        $this->dispatch('show-confirm-modal'); 
    }

    public function deletePendaftaran() 
    { 
        $pendaftaran = Pendaftaran::find($this->pendaftaranIdToDelete); 
        if ($pendaftaran) { 
            $userId = $pendaftaran->user_id; 
            $instansiId = $pendaftaran->instansi_id; 
            // Hapus dokumen terkait 
            $documents = DocumentUpload::where('user_id', $userId)->where('instansi_id', $instansiId)->get(); 
            foreach ($documents as $document) { 
                Storage::disk('public')->delete('documents/' . $document->file_path);
                $document->delete(); // Hapus record dari database 
                } 
            // Hapus pembayaran terkait 
            $payments = PaymentUpload::where('user_id', $userId)->where('instansi_id', $instansiId)->get(); 
            foreach ($payments as $payment) { 
                Storage::disk('public')->delete('payments/' . $payment->file_path);
                $payment->delete();
            } 
            // Hapus pendaftaran 
            $pendaftaran->delete();
            $this->dispatch('notification', ['type' => 'success', 'message' => 'Pendaftaran berhasil dihapus!']);
        } else { 
            session()->flash('error', 'Pendaftaran tidak ditemukan.'); 
        } 
        $this->pendaftaranIdToDelete = null; 
        $this->dispatch('hide-confirm-modal');
    }

    // public function checkDocumentsComplete($userId, $instansiId) 
    // { 
    //     // Mengambil semua dokumen yang terkait dengan instansi tertentu dan "Semua Instansi" 
    //     $documents = Document::where('instansi_id', $instansiId)
    //                         ->orWhere('instansi_id', 'Semua Instansi')
    //                         ->get(); 

    //     // Mengambil semua upload dokumen yang sudah diunggah oleh user 
    //     $uploadedDocuments = DocumentUpload::where('user_id', $userId)
    //                                         ->whereIn('document_id', $documents->pluck('id'))
    //                                         ->get(); 

    //     // Memeriksa apakah semua dokumen sudah diunggah 
    //     foreach ($documents as $document) { 
    //         $uploaded = $uploadedDocuments->firstWhere('document_id', $document->id); 
    //         if (!$uploaded) { 
    //             return 'Belum Lengkap'; // Jika ada dokumen yang belum diunggah 
    //         } 
    //     } 
    //     return 'Lengkap'; // Semua dokumen sudah lengkap diunggah 
    // }

    // public function downloadFormulirPdf($pendaftaranId)
    // {
    //     $this->header = FormulirHeader::first();
    //     $this->tandaTangan = FormulirTandaTangan::first();

    //     $this->pendaftaran = Pendaftaran::where('id', $pendaftaranId)->first();
    //     $status = $this->pendaftaran->status;
    //     $this->catatans = FormulirCatatan::where('judul', $status)->get();

    //     $this->instansi = Instansi::where('id', $this->pendaftaran->instansi_id)->first();
    //     $this->jurusan = Jurusan::where('id', $this->pendaftaran->jurusan_id)->first();

    //     $akademik = Akademik::where('user_id', $this->pendaftaran->user_id)->first();
    //     $this->nisn = $akademik->nisn;
    //     $this->nama_sekolah_asal = $akademik->nama_sekolah_asal;
    //     $this->alamat_sekolah_asal = $akademik->alamat_sekolah_asal;

    //     $this->biodata = Biodata::where('user_id', $this->pendaftaran->user_id)->first();
    //     $this->province = Province::where('id',  $this->biodata->province_id)->first();
    //     $this->regency = Regency::where('id',  $this->biodata->regency_id)->first();
    //     $this->district = District::where('id',  $this->biodata->district_id)->first();
    //     $this->village = Village::where('id',  $this->biodata->village_id)->first();

    //     $lokasi = $this->biodata->tempat_lahir; 
    //     $tanggal = Carbon::parse($this->biodata->tanggal_lahir); 
    //     $this->tanggalLahir = $lokasi . ', ' . $tanggal->locale('id')->translatedFormat('d F Y'); 

    //     $this->orangTua = OrangTua::where('user_id', $this->pendaftaran->user_id)->first();
    //     $this->tanggalFormat = 'Demak, ' . Carbon::now()->locale('id')->translatedFormat('d F Y');

    //     $this->documentsComplete = $this->checkDocumentsComplete($this->pendaftaran->user_id, $this->pendaftaran->instansi_id);

    //     $pdf = PDF::loadView('livewire.download.formulir', [
    //         'no_daftar' => $this->pendaftaran->no_daftar,
    //         'header' => $this->header,
    //         'tandaTangan' => $this->tandaTangan,
    //         'catatans' => $this->catatans,
    //         'pendaftaran' => $this->pendaftaran,
    //         'biodata' => $this->biodata,
    //         'orangTua' => $this->orangTua,
    //         'province' => $this->province,
    //         'regency' => $this->regency,
    //         'district' => $this->district,
    //         'village' => $this->village,
    //         'tanggalLahir' => $this->tanggalLahir,
    //         'tanggalFormat' => $this->tanggalFormat,
    //         'instansi' => $this->instansi,
    //         'jurusan' => $this->jurusan,
    //         'nisn' => $this->nisn,
    //         'nama_sekolah_asal' => $this->nama_sekolah_asal,
    //         'alamat_sekolah_asal' => $this->alamat_sekolah_asal,
    //         'documentsComplete' => $this->documentsComplete,
    //     ]);

    //     $namaUser = $this->biodata->name;
    //     $instansi_judul = $this->instansi->judul;
    //     $fileName = "FORMULIR-PENDAFTARAN-{$instansi_judul}-{$namaUser}.pdf";

    //     return response()->streamDownload(
    //         fn () => print($pdf->output()), $fileName
    //     );
    // }

    public function pendaftaranPdf()
    {
        $query = Pendaftaran::query();
        $this->header = FormulirHeader::first();
        $this->tandaTangan = FormulirTandaTangan::first();

        if ($this->tahunAjaranId) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId);
        }

        $tahunAjaran = TahunAjaran::where('id', $this->tahunAjaranId)->first();
        if ($this->tahunAjaranId) {
            $tahunAjaranName = str_replace('/', '-', $tahunAjaran->name);
            $tahunAjaranPdfContent = $tahunAjaran->name;
        } else {
            $tahunAjaranName = 'Semua Tahun Ajaran';
            $tahunAjaranPdfContent = 'Semua Tahun Ajaran';
        }

        if ($this->instansiId) {
            $query->where('instansi_id', $this->instansiId);
        }

        // Eager load relasi dengan santri dan jurusan dan urutkan data
        $pendaftarans = $query->with([
            'biodata' => function ($query) {
                $query->orderBy('name', 'asc');
            },
            'instansi',
            'jurusan'
        ])
        ->orderBy('instansi_id', 'asc')
        ->get();  
        
        if ($this->instansiId) {
            $instansiQuery = Instansi::where('id', $this->instansiId)->first();
            $instansiName = $instansiQuery->name;

            $jurusanQuery = Jurusan::where('instansi_id', $this->instansiId)->first();
            if ($jurusanQuery) {
                $jurusanName = $jurusanQuery->name;
            } else {
                $jurusanName = null;
            }
        } else {
            $instansiName = null;
            $jurusanName = null;
        }

        // Hitung jumlah per jurusan dan per jenis kelamin
        $rekap = $pendaftarans->groupBy('jurusan.name')->map(function ($items) {
            return [
                'P' => $items->where('biodata.jenis_kelamin', 'Perempuan')->count(),
                'L' => $items->where('biodata.jenis_kelamin', 'Laki-laki')->count(),
                'total' => $items->count(),
                'pendingP' => $items->where('status', 'Pending')->where('biodata.jenis_kelamin', 'Perempuan')->count(),
                'pendingL' => $items->where('status', 'Pending')->where('biodata.jenis_kelamin', 'Laki-laki')->count(),
                'pendingTotal' => $items->where('status', 'Pending')->count(),
                'diterimaP' => $items->where('status', 'Diterima')->where('biodata.jenis_kelamin', 'Perempuan')->count(),
                'diterimaL' => $items->where('status', 'Diterima')->where('biodata.jenis_kelamin', 'Laki-laki')->count(),
                'diterimaTotal' => $items->where('status', 'Diterima')->count()
            ];
        });

        // Hitung total pendaftar per jenis kelamin dan keseluruhan dari semua jurusan
        $totalP = $rekap->sum('P');
        $totalL = $rekap->sum('L');
        $totalAll = $rekap->sum('total');

        // Hitung total pending pendaftar per jenis kelamin dan keseluruhan dari semua jurusan
        $totalPendingP = $rekap->sum('pendingP');
        $totalPendingL = $rekap->sum('pendingL');
        $totalPendingAll = $rekap->sum('pendingTotal');

        // Hitung total diterima pendaftar per jenis kelamin dan keseluruhan dari semua jurusan
        $totalDiterimaP = $rekap->sum('diterimaP');
        $totalDiterimaL = $rekap->sum('diterimaL');
        $totalDiterimaAll = $rekap->sum('diterimaTotal');

        $rekapInstansi = $pendaftarans->groupBy('instansi.name')->map(function ($items) {
            return [
                'P' => $items->where('biodata.jenis_kelamin', 'Perempuan')->count(),
                'L' => $items->where('biodata.jenis_kelamin', 'Laki-laki')->count(),
                'total' => $items->count(),
                'pendingP' => $items->where('status', 'Pending')->where('biodata.jenis_kelamin', 'Perempuan')->count(),
                'pendingL' => $items->where('status', 'Pending')->where('biodata.jenis_kelamin', 'Laki-laki')->count(),
                'pendingTotal' => $items->where('status', 'Pending')->count(),
                'diterimaP' => $items->where('status', 'Diterima')->where('biodata.jenis_kelamin', 'Perempuan')->count(),
                'diterimaL' => $items->where('status', 'Diterima')->where('biodata.jenis_kelamin', 'Laki-laki')->count(),
                'diterimaTotal' => $items->where('status', 'Diterima')->count()
            ];
        });

        // Hitung total pendaftar per jenis kelamin dan keseluruhan dari semua jurusan
        $totalInstansiP = $rekapInstansi->sum('P');
        $totalInstansiL = $rekapInstansi->sum('L');
        $totalInstansiAll = $rekapInstansi->sum('total');

        // Hitung total pending pendaftar per jenis kelamin dan keseluruhan dari semua jurusan
        $totalInstansiPendingP = $rekapInstansi->sum('pendingP');
        $totalInstansiPendingL = $rekapInstansi->sum('pendingL');
        $totalInstansiPendingAll = $rekapInstansi->sum('pendingTotal');

        // Hitung total diterima pendaftar per jenis kelamin dan keseluruhan dari semua jurusan
        $totalInstansiDiterimaP = $rekapInstansi->sum('diterimaP');
        $totalInstansiDiterimaL = $rekapInstansi->sum('diterimaL');
        $totalInstansiDiterimaAll = $rekapInstansi->sum('diterimaTotal');

        $pdf = Pdf::loadView('livewire.download.pendaftaran', [
            'pendaftarans' => $pendaftarans,
            'tahunAjaran' => $tahunAjaranPdfContent,
            'header' => $this->header,
            'tandaTangan' => $this->tandaTangan,
            'instansiName' => $instansiName,
            'jurusanName' => $jurusanName,
            'rekap' => $rekap, // Kirimkan data rekap ke view
            'totalP' => $totalP, // Kirimkan total P ke view
            'totalL' => $totalL, // Kirimkan total L ke view
            'totalAll' => $totalAll, // Kirimkan total keseluruhan ke view
            'totalPendingP' => $totalPendingP, // Kirimkan total pending P ke view
            'totalPendingL' => $totalPendingL, // Kirimkan total pending L ke view
            'totalPendingAll' => $totalPendingAll, // Kirimkan total pending keseluruhan ke view
            'totalDiterimaP' => $totalDiterimaP, // Kirimkan total Diterima P ke view
            'totalDiterimaL' => $totalDiterimaL, // Kirimkan total Diterima L ke view
            'totalDiterimaAll' => $totalDiterimaAll, // Kirimkan total Diterima keseluruhan ke view

            'instansiId' => $this->instansiId,

            'rekapInstansi' => $rekapInstansi, // Kirimkan data rekap ke view
            'totalInstansiP' => $totalInstansiP, // Kirimkan total P ke view
            'totalInstansiL' => $totalInstansiL, // Kirimkan total L ke view
            'totalInstansiAll' => $totalInstansiAll, // Kirimkan total keseluruhan ke view
            'totalInstansiPendingP' => $totalInstansiPendingP, // Kirimkan total pending P ke view
            'totalInstansiPendingL' => $totalInstansiPendingL, // Kirimkan total pending L ke view
            'totalInstansiPendingAll' => $totalInstansiPendingAll, // Kirimkan total pending keseluruhan ke view
            'totalInstansiDiterimaP' => $totalInstansiDiterimaP, // Kirimkan total Diterima P ke view
            'totalInstansiDiterimaL' => $totalInstansiDiterimaL, // Kirimkan total Diterima L ke view
            'totalInstansiDiterimaAll' => $totalInstansiDiterimaAll, // Kirimkan total Diterima keseluruhan ke view
        ]);

        if ($this->instansiId) {
            $instansiName = $instansiQuery->judul;
            $fileName = "DATA-PENDAFTARAN-{$tahunAjaranName}-{$instansiName}.pdf";
        } else {
            $fileName = "DATA-PENDAFTARAN-{$tahunAjaranName}.pdf";
        }
        return response()->streamDownload(
            fn () => print($pdf->output()), $fileName
        );
    }

    public function pendaftaranExcel()
    {
        $query = Pendaftaran::query();
        if ($this->tahunAjaranId) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId);
        }

        $tahunAjaran = TahunAjaran::find($this->tahunAjaranId);

        $tahunAjaranName = $tahunAjaran 
            ? str_replace('/', '-', $tahunAjaran->name) 
            : 'Semua-Tahun-Ajaran';

        if ($this->instansiId) {
            $query->where('instansi_id', $this->instansiId);
        }

        $instansiQuery = Instansi::where('id', $this->instansiId)->first();
        if ($this->instansiId) {
            $instansiName = $instansiQuery->judul;
            $fileName = "DATA-PENDAFTARAN-{$tahunAjaranName}-{$instansiName}";
        } else {
            $fileName = "DATA-PENDAFTARAN-{$tahunAjaranName}";
        }
        return Excel::download(new PendaftaranExport($this->tahunAjaranId, $this->instansiId), "{$fileName}.xlsx");
    }

    public function setSortFunctionality($columnName)
    {
        if ($this->sortByColumn === $columnName) {
            $this->sortDirection = ($this->sortDirection == 'DESC') ? 'ASC' : 'DESC';
        } else {
            $this->sortByColumn = $columnName;
            $this->sortDirection = 'DESC';
        }
    }

    public function render()
    {
        $query = Pendaftaran::query();

        if ($this->instansiId) {
            $query->where('instansi_id', $this->instansiId);
        }

        if ($this->tahunAjaranId) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId);
        }

        $pendaftarans = $query->search($this->search)
                            ->with('biodata', 'akademik', 'orangtua', 'instansi')
                            ->orderBy($this->sortByColumn ?: 'created_at', $this->sortDirection)    
                            ->paginate($this->perPage);

        return view('livewire.data-pendaftaran.data-pendaftaran', [
            'pendaftarans' => $pendaftarans,
            'tahunAjarans' => TahunAjaran::all(),
            'instansis' => Instansi::all(),
        ]);
    }
}