<?php
namespace App\Livewire\Pendaftaran;

use App\Models\Biodata;
use App\Models\Jurusan;
use Livewire\Component;
use App\Models\Document;
use App\Models\Payment;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use App\Models\DocumentUpload;
use App\Models\PaymentUpload;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\WhatsAppService;

// formulir
use Barryvdh\DomPDF\Facade\Pdf;

use Carbon\Carbon;
use App\Models\FormulirHeader;
use App\Models\FormulirTandaTangan;
use App\Models\FormulirCatatan;
use App\Models\Regency;
use App\Models\Village;
use App\Models\District;
use App\Models\OrangTua;
use App\Models\Province;
use App\Models\Akademik;
use App\Models\JadwalPendaftaran;

#[Layout('layouts.app')]
class PendaftaranForm extends Component
{
    use WithFileUploads;

    public $tahunAjaranId;
    public $namaTahunAjaran;
    public $gelombangJudul;
    public $tahunAjaranName;
    public $user;
    public $user_id;
    public $jurusans;
    public $instansis;
    public $instansiId;
    public $instansi_id;
    public $documents = [];
    public $payments = []; 
    public $documentUploads = [];
    public $paymentUploads = []; 
    public $documentFiles = [];
    public $paymentFiles = []; 
    public $existingDocumentFiles = [];
    public $existingPaymentFiles = []; 
    public $documentPreviews = [];
    public $paymentPreviews = [];
    public $instansiName;
    public $instansiStatus;
    public $name; 
    public $nik;
    public $pendaftaranId;
    public $no_daftar;
    public $jurusan_id;
    public $isRegistered = false;
    public $identifier; 
    public $hasSearched = false;
    public $instansi;
    public $isDocumentsComplete;
    public $isPaymentsComplete;
    // formulir
    public $header; public $tandaTangan; public $biodata;
    public $province; public $regency; public $district; public $village;
    public $orangTua; public $tanggalFormat; public $tanggalLahir; public $nisn;
    public $jurusan; public $pendaftaran; public $catatans;
    public $akademik; public $nama_sekolah_asal; public $alamat_sekolah_asal; public $documentsComplete; public $paymentsComplete;
    public $redirectUrl;

    protected $queryString = ['nik'];
    protected $whatsAppService;

    protected $rules = [ 
        'user_id' => 'required|exists:users,id', 
        'instansi_id' => 'required|exists:instansis,id',
        'jurusan_id' => 'nullable|exists:jurusans,id', 
        'name' => 'required|string|max:255', 
        'nik' => 'required|string|max:16',
        'documentFiles.*' => 'nullable|file|mimes:pdf,jpg,png,jpeg,jfif|max:2048',
        'paymentFiles.*' => 'nullable|file|mimes:pdf,jpg,png,jpeg,jfif|max:2048',
    ];

    public function mount($instansi_id)
    {
        $this->user_id = session('user_id'); // Ambil user_id dari sesi jika tersedia
        $this->hasSearched = session('hasSearched', false); // Ambil status pencarian dari sesi

        $this->instansiId = $instansi_id; 
        $this->instansi_id = $instansi_id; 
        $this->instansi = Instansi::find($this->instansiId); 
        $this->instansiName = $this->instansi ? $this->instansi->name : 'Nama Instansi'; 
        $this->instansiStatus = $this->instansi ? $this->instansi->status : '-'; 

        // Ambil Tahun Ajaran dari query string jika ada, atau gunakan Tahun Ajaran Aktif
        $requestedTahunAjaranId = request()->query('tahun_ajaran_id');
        $tahunAjaran = $requestedTahunAjaranId
            ? TahunAjaran::find($requestedTahunAjaranId)
            : TahunAjaran::where('status', true)->first();
        $this->tahunAjaranId = $tahunAjaran ? $tahunAjaran->id : null;
        $this->namaTahunAjaran = $tahunAjaran ? $tahunAjaran->name : null;
        $this->tahunAjaranName = $this->namaTahunAjaran;

        $this->jurusans = Jurusan::where('instansi_id', $this->instansiId)->get(); 
        $this->documents = Document::where('instansi_id', $this->instansiId)
            ->where('tahun_ajaran_id', $this->tahunAjaranId) // Tambahkan filter tahun ajaran yang aktif
            ->get(); 
        $this->payments = Payment::where('instansi_id', $this->instansiId)
            ->where('tahun_ajaran_id', $this->tahunAjaranId) // Tambahkan filter tahun ajaran yang aktif
            ->get(); 

        if (Auth::check()) { 
            $this->user = Auth::user(); 
            if ($this->user->type == 'user') {
                $this->user_id = $this->user->id; 
                $this->loadUserData();
            }
        } else { 
            $this->user = null; 
        } 

        $gelombangAktif = JadwalPendaftaran::where('status', 'Aktif')->first();
        $this->gelombangJudul = $gelombangAktif ? $gelombangAktif->gelombang : null;

        // Ambil nik dari query string
        // $this->nik = request()->query('nik');
        $this->nik = request()->query('nik') ?? $this->nik;
        // Jika nik tersedia, panggil metode search untuk mengisi form
        if ($this->nik) { 
            $this->identifier = $this->nik; 
            $this->searchByNIK(); 
        }

        // Ambil redirectUrl dari query string
        $this->redirectUrl = request()->query('redirectUrl') ?? route('dashboard');
    }

    private function searchByNIK()
    {
        $this->hasSearched = true;
        $biodata = Biodata::where('nik', $this->identifier)->first();
        
        if ($biodata) {
            $this->user_id = $biodata->user_id;
            $this->isDocumentsComplete = $this->checkDocumentsCompletion();
            $this->isPaymentsComplete = $this->checkPaymentsCompletion();
            $this->loadUserData();
        } else {
            session()->flash('error', 'Data tidak ditemukan.');
        }
    }

    public function search()
    {
        $this->hasSearched = true;
        $this->validate(['identifier' => 'required|string|max:50']);

        // Inisialisasi user_id sebagai null
        $userId = null;

        // Cek apakah identifier adalah NIK (angka)
        if (is_numeric($this->identifier)) {
            // Mencari user_id berdasarkan NIK di model Biodata
            $biodata = Biodata::where('nik', $this->identifier)->first();
            if ($biodata) {
                $userId = $biodata->user_id;
            }
        } else {
            // Mencari user_id berdasarkan nomor pendaftaran di model Pendaftaran
            $pendaftaran = Pendaftaran::where('no_daftar', 'LIKE', '%' . $this->identifier . '%')->first();
            if ($pendaftaran) {
                $userId = $pendaftaran->user_id;
            }
        }

        // Set user_id dan load data pengguna jika ditemukan
        if ($userId) {
            $this->user_id = $userId;
            session(['user_id' => $this->user_id]); // Simpan di session
            $this->isDocumentsComplete = $this->checkDocumentsCompletion();
            $this->isPaymentsComplete = $this->checkPaymentsCompletion();
            $this->loadUserData();
        } else {
            session()->flash('error', 'Data tidak ditemukan.');
            $this->isDocumentsComplete = true;
            $this->isPaymentsComplete = true;
        }
    }

    public function checkDocumentsCompletion()
    {
        $documents = Document::where('instansi_id', 'Semua Instansi')
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();

        // Ambil semua dokumen yang sudah diunggah oleh user
        $uploadedDocuments = DocumentUpload::where('user_id', $this->user_id)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->whereIn('document_id', $documents->pluck('id'))
            ->get();

        // Periksa apakah semua dokumen yang diperlukan telah diunggah
        foreach ($documents as $document) {
            $uploaded = $uploadedDocuments->firstWhere('document_id', $document->id);
            if (!$uploaded) {
                return false; // Jika ada dokumen yang belum diunggah, form harus dinonaktifkan
            }
        }
        return true; // Semua dokumen sudah diunggah
    }

    public function checkPaymentsCompletion()
    {
        $payments = Payment::where('instansi_id', 'Semua Instansi')
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();

        // Ambil semua dokumen yang sudah diunggah oleh user
        $uploadedPayments = PaymentUpload::where('user_id', $this->user_id)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->whereIn('payment_id', $payments->pluck('id'))
            ->get();

        // Periksa apakah semua dokumen yang diperlukan telah diunggah
        foreach ($payments as $payment) {
            $uploaded = $uploadedPayments->firstWhere('payment_id', $payment->id);
            if (!$uploaded) {
                return false; // Jika ada dokumen yang belum diunggah, form harus dinonaktifkan
            }
        }
        return true; // Semua dokumen sudah diunggah
    }

    public function loadUserData()
    {
        // Mengambil nilai dari model Biodata
        $biodata = Biodata::where('user_id', $this->user_id)->first();

        if ($biodata) {
            $this->name = $biodata->name;
            $this->nik = $biodata->nik;
        }

        // Gunakan tahun ajaran yang sudah dipilih (jika dari link edit) atau fallback ke tahun ajaran aktif
        if (!$this->tahunAjaranId) {
            $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
            $this->tahunAjaranId = $tahunAjaranAktif ? $tahunAjaranAktif->id : null;
            $this->tahunAjaranName = $tahunAjaranAktif ? $tahunAjaranAktif->name : null;
        } elseif (!$this->tahunAjaranName) {
            $this->tahunAjaranName = TahunAjaran::find($this->tahunAjaranId)?->name;
        }


        $this->isDocumentsComplete = $this->checkDocumentsCompletion();
        $this->isPaymentsComplete = $this->checkPaymentsCompletion();

        // Cek apakah sudah terdaftar berdasarkan tahun ajaran yang aktif
        $pendaftaran = Pendaftaran::where('user_id', $this->user_id)
            ->where('instansi_id', $this->instansiId)
            ->where('tahun_ajaran_id', $this->tahunAjaranId) // Tambahkan filter tahun ajaran yang aktif
            ->first();

        if ($pendaftaran) {
            $this->isRegistered = true;
            $this->jurusan_id = $pendaftaran->jurusan_id;
            $this->no_daftar = $pendaftaran->no_daftar;
            $this->pendaftaranId = $pendaftaran->id;

            // Mengisi nilai existingFiles dan previews
            foreach ($this->documents as $index => $document) {
                $existingDocumentUpload = DocumentUpload::where('document_id', $document->id)
                    ->where('user_id', $this->user_id)
                    ->where('tahun_ajaran_id', $this->tahunAjaranId) // Tambahkan filter tahun ajaran yang aktif
                    ->first();
                if ($existingDocumentUpload) {
                    $this->existingDocumentFiles[$document->id] = $existingDocumentUpload->file_path;
                    if (in_array(pathinfo($existingDocumentUpload->file_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'jfif'])) {
                        $this->documentPreviews[$index] = asset('storage/documents/' . $existingDocumentUpload->file_path);
                    } else {
                        $this->documentPreviews[$index] = 'File dengan ekstensi ' . pathinfo($existingDocumentUpload->file_path, PATHINFO_EXTENSION) . ' tidak dapat ditampilkan pratinjau.';
                    }
                }
            }

            // Mengisi nilai existingFiles dan previews untuk pembayaran
            foreach ($this->payments as $index => $payment) {
                $existingPaymentUpload = PaymentUpload::where('payment_id', $payment->id)
                    ->where('user_id', $this->user_id)
                    ->where('tahun_ajaran_id', $this->tahunAjaranId) // Tambahkan filter tahun ajaran yang aktif
                    ->first();
                if ($existingPaymentUpload) {
                    $this->existingPaymentFiles[$payment->id] = $existingPaymentUpload->file_path;
                    if (in_array(pathinfo($existingPaymentUpload->file_path, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'jfif'])) {
                        $this->paymentPreviews[$index] = asset('storage/payments/' . $existingPaymentUpload->file_path);
                    } else {
                        $this->paymentPreviews[$index] = 'File dengan ekstensi ' . pathinfo($existingPaymentUpload->file_path, PATHINFO_EXTENSION) . ' tidak dapat ditampilkan pratinjau.';
                    }
                }
            }
        }
    }

    public function updatedDocumentFiles()
    {
        foreach ($this->documentFiles as $index => $file) {
            if ($file) {
                // Memeriksa apakah file adalah gambar
                if (in_array($file->extension(), ['jpg', 'jpeg', 'png', 'jfif'])) {
                    $this->documentPreviews[$index] = $file->temporaryUrl();
                } else {
                    // Jika file bukan gambar
                    $this->documentPreviews[$index] = 'File dengan ekstensi ' . $file->getClientOriginalExtension() . ' tidak dapat ditampilkan pratinjau.';
                }
            }
        }
    }

    public function updatedPaymentFiles() 
    { 
        foreach ($this->paymentFiles as $index => $file) { 
            if ($file) { 
                // Memeriksa apakah file adalah gambar 
                if (in_array($file->extension(), ['jpg', 'jpeg', 'png', 'jfif'])) { 
                    $this->paymentPreviews[$index] = $file->temporaryUrl(); 
                } else { 
                    // Jika file bukan gambar 
                    $this->paymentPreviews[$index] = 'File dengan ekstensi ' . $file->getClientOriginalExtension() . ' tidak dapat ditampilkan pratinjau.'; 
                } 
            } 
        } 
    }

    public function resetForm()
    {
        // Reset all form fields to their initial state
        $this->jurusan_id = null;
        $this->documentFiles = [];
        $this->documentPreviews = [];
        $this->existingDocumentFiles = [];
        $this->paymentFiles = [];
        $this->paymentPreviews = [];
        $this->existingPaymentFiles = [];

        // Optionally, re-fetch the documents and payments if needed
        $this->documents = Document::where('instansi_id', $this->instansiId)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();
        $this->payments = Payment::where('instansi_id', $this->instansiId)
            ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
            ->get();

        // Reset the validation errors
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function save(WhatsAppService $whatsAppService) 
    { 
        $this->validate(); 

        // Simpan atau perbarui data pendaftaran ke model Pendaftaran 
        if (!$this->isRegistered) {
            DB::transaction(function () {

                $pendaftaranTerakhir = Pendaftaran::where('instansi_id', $this->instansiId) ->where('tahun_ajaran_id', $this->tahunAjaranId) ->orderBy('no_daftar', 'desc') ->first();
                if ($pendaftaranTerakhir) { 
                    // Memecah no_daftar untuk mendapatkan bagian nomor urut
                    $lastNoUrut = intval(explode('/', $pendaftaranTerakhir->no_daftar)[0]); 
                } else { 
                $lastNoUrut = 0; 
                // Jika tidak ada pendaftaran sebelumnya 
                } 
                // Menambahkan 1 pada nomor urut terakhir untuk mendapatkan nomor urut baru 
                $noUrut = str_pad($lastNoUrut + 1, 3, '0', STR_PAD_LEFT);
                $this->no_daftar = "$noUrut/PSB.{$this->instansi->judul}/{$this->tahunAjaranName}";

                Pendaftaran::create([
                    'gelombang' => $this->gelombangJudul,
                    'user_id' => $this->user_id,
                    'instansi_id' => $this->instansiId,
                    'jurusan_id' => $this->jurusan_id ?? null,
                    'tahun_ajaran_id' => $this->tahunAjaranId,
                    'no_daftar' => $this->no_daftar,
                    'status' => 'Pending',
                ]);
            });

            // Setelah pendaftaran baru dibuat, kita perlu mengambil kembali pendaftaran yang baru dibuat
            $pendaftaran = Pendaftaran::where('user_id', $this->user_id)
                ->where('instansi_id', $this->instansiId)
                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                ->first();

            if ($pendaftaran) {
                $phoneNumber = $pendaftaran->biodata?->phone;
                $instansi = $pendaftaran->instansi?->name ?? '';
                $statusUrl = rtrim(config('app.url'), '/') . '/status-pendaftaran';
                if ($phoneNumber) {
                    $message = "Pendaftaran Anda di *{$instansi}* BERHASIL ✅\n\n" .
                                "Nomor Pendaftaran: \n*{$pendaftaran->no_daftar}*\n\n" .
                                "Cek status pendaftaran melalui link berikut:\n{$statusUrl}\n\n" .
                                "Terima kasih telah mendaftar di sistem kami.";
                    $whatsAppService->sendWhatsAppNotification($phoneNumber, $message);
                }
            }
        } else {
            // Jika sudah terdaftar, dapatkan data pendaftaran yang ada
            $pendaftaran = Pendaftaran::where('user_id', $this->user_id)
                ->where('instansi_id', $this->instansiId)
                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                ->first();

                if ($pendaftaran) { 
                    $pendaftaran->jurusan_id = $this->jurusan_id ?? $pendaftaran->jurusan_id; 
                    $pendaftaran->save(); 
                }
        }

        // Simpan file ke model DocumentUpload 
        if (count($this->documents) > 0) {
            foreach ($this->documents as $index => $document) { 
                $existingDocumentUpload = DocumentUpload::where('document_id', $document->id)
                                                ->where('user_id', $this->user_id) // Gunakan user_id hasil pencarian
                                                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                                                ->first(); 
                if (isset($this->documentFiles[$index])) {
                    if ($existingDocumentUpload) { 
                        // Hapus file lama dari storage 
                        Storage::disk('public')->delete('documents/' . $existingDocumentUpload->file_path); 
                    } 

                    $sanitizedUserName = str_replace(' ', '-', $this->name);

                    // Ganti semua slash/backslash jadi strip
                    $sanitizedDocumentName = str_replace(['/', '\\'], '-', $document->name);
                    $sanitizedDocumentName = preg_replace('/\s+/', '-', $sanitizedDocumentName);

                    $randomString = Str::random(3);

                    $filename = $document->id . '-' . $sanitizedDocumentName . '-' . $sanitizedUserName . '-' . $randomString . '.' .
                                $this->documentFiles[$index]->getClientOriginalExtension();

                    $folderPath = "{$this->tahunAjaranId}/{$this->user_id}";

                    $path = $this->documentFiles[$index]->storeAs(
                        "documents/{$folderPath}",
                        $filename,
                        'public'
                    );

                    DocumentUpload::updateOrCreate(
                        [
                            'document_id' => $document->id,
                            'user_id' => $this->user_id,
                            'instansi_id' => $this->instansiId,
                            'tahun_ajaran_id' => $this->tahunAjaranId
                        ],
                        [
                            'file_path' => "{$folderPath}/{$filename}",
                        ]
                    );

                    $this->existingDocumentFiles[$document->id] = "{$folderPath}/{$filename}";
                } 
            } 
        }

        if (count($this->payments) > 0) {
            foreach ($this->payments as $index => $payment) {
                $existingPaymentUpload = PaymentUpload::where('payment_id', $payment->id)
                                                ->where('user_id', $this->user_id) // Gunakan user_id hasil pencarian
                                                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                                                ->first();
                if (isset($this->paymentFiles[$index])) {
                    if ($existingPaymentUpload) { 
                        // Hapus file lama dari storage 
                        Storage::disk('public')->delete('payments/' . $existingPaymentUpload->file_path); 
                    } 

                    $sanitizedUserName = str_replace(' ', '-', $this->name);

                    // Ganti semua slash/backslash jadi strip
                    $sanitizedPaymentName = str_replace(['/', '\\'], '-', $payment->name);
                    $sanitizedPaymentName = preg_replace('/\s+/', '-', $sanitizedPaymentName);

                    $randomString = Str::random(3);

                    $filename = $payment->id . '-' . $sanitizedPaymentName . '-' . $sanitizedUserName . '-' . $randomString . '.' .
                                $this->paymentFiles[$index]->getClientOriginalExtension();

                    $folderPath = "{$this->tahunAjaranId}/{$this->user_id}";

                    $path = $this->paymentFiles[$index]->storeAs(
                        "payments/{$folderPath}",
                        $filename,
                        'public'
                    );

                    PaymentUpload::updateOrCreate(
                        [
                            'payment_id' => $payment->id,
                            'user_id' => $this->user_id,
                            'instansi_id' => $this->instansiId,
                            'tahun_ajaran_id' => $this->tahunAjaranId
                        ],
                        [
                            'file_path' => "{$folderPath}/{$filename}",
                        ]
                    );

                    $this->existingPaymentFiles[$payment->id] = "{$folderPath}/{$filename}";
                } 
            }
        }

        // Memastikan bahwa $pendaftaran telah didefinisikan dan memiliki data yang benar
        // if ($pendaftaran) {
        //     $phoneNumber = $pendaftaran->biodata->phone; 
        //     $instansi = $pendaftaran->instansi->name;
        //     $statusUrl = env('APP_URL') . '/status-pendaftaran';
        //     // $message = "Pendaftaran Anda di *{$instansi}* telah berhasil. berikut nomor pendaftaran anda : *{$pendaftaran->no_daftar}*, Cek status pendaftaran di link berikut: {$statusUrl}. Terima kasih.";
        //     $message = "Pendaftaran Anda di *{$instansi}* BERHASIL ✅\n\n" .
        //                 "Nomor Pendaftaran: \n*{$pendaftaran->no_daftar}*\n\n" .
        //                 "Cek status pendaftaran melalui link berikut:\n{$statusUrl}\n\n" .
        //                 "Terima kasih telah mendaftar di sistem kami.";
        //     $whatsAppService->sendWhatsAppNotification($phoneNumber, $message);
        // }

        // $this->dispatch('notification', ['type' => 'success', 'message' => 'Pendaftaran berhasil!']);
        
        // Redirect sesuai redirectUrl yang dikirim dari resume
        if ($this->redirectUrl) {
            return redirect()->to($this->redirectUrl);
        }

        // Fallback kalau tidak ada redirectUrl
        if (Auth::user()->type === 'user') {
            return redirect()->route('dashboard');
        }

        // Admin tetap diarahkan ke resume santri target
        return redirect()->route('resume.santri', ['userId' => $this->user_id]);
    }

    public function checkDocumentsComplete($userId, $instansiId, $tahunAjaranId = null) 
    { 
        $tahunAjaranId = $tahunAjaranId ?? $this->tahunAjaranId;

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

    public function render()
    {
        return view('livewire.pendaftaran.pendaftaran-form', [
            'documents' => $this->documents,
            'existingDocumentFiles' => $this->existingDocumentFiles,
            'documentPreviews' => $this->documentPreviews,
            'payments' => $this->payments,
            'existingPaymentFiles' => $this->existingPaymentFiles,
            'paymentPreviews' => $this->paymentPreviews,
            'user' => $this->user,
            'no_daftar' => $this->no_daftar,
            'pendafatarnId' => $this->pendaftaranId,
        ]);
    }
    
}
