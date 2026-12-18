<?php

namespace App\Livewire\PaymentUpload;

use App\Models\User;
use App\Models\Biodata;
use Livewire\Component;
use App\Models\Payment;
use App\Models\TahunAjaran;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use App\Models\PaymentUpload;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
class PaymentUploadForm extends Component
{
    use WithFileUploads;

    public $user;
    public $userId;
    public $tahunAjaranId;
    public $payments = [];
    public $paymentUploads = [];
    public $files = [];
    public $existingFiles = [];
    public $previews = [];
    public $redirectUrl;

    public function mount($userId = null) 
    {
        if ($userId) { 
            $this->user = User::find($userId); 
        } else { 
            $this->user = User::where('id', Auth::id())->first(); 
        } 

        if ($this->user) { 
            $this->userId = $this->user->id; 
        
            $tahunAjaranAktif = TahunAjaran::where('status', true)->first();
            $this->tahunAjaranId = $tahunAjaranAktif ? $tahunAjaranAktif->id : null;

            $this->payments = Payment::where('instansi_id', 'Semua Instansi')
                ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
                ->get();
            
            foreach ($this->payments as $payment) { 
                $upload = PaymentUpload::where('payment_id', $payment->id)
                    ->where('user_id', $this->user->id)
                    ->where('tahun_ajaran_id', $this->tahunAjaranId)
                    ->first(); 
                    
                $this->existingFiles[$payment->id] = $upload ? $upload->file_path : null; 
            } 
        }
        // default redirect kalau tidak dikirim
        $this->redirectUrl = request()->query('redirectUrl') ?? route('dashboard');


    }

    public function updatedFiles()
    {
        foreach ($this->files as $index => $file) {
            if ($file) {
                // Memeriksa apakah file adalah gambar
                if (in_array($file->extension(), ['jpg', 'jpeg', 'png', 'jfif'])) {
                    $this->previews[$index] = $file->temporaryUrl();
                } else {
                    // Jika file bukan gambar
                    $this->previews[$index] = 'File dengan ekstensi ' . $file->getClientOriginalExtension() . ' tidak dapat ditampilkan pratinjau.';
                }
            }
        }
    }

    public function save()
    {
        $this->validate([
            'files.*' => 'nullable|file|mimes:pdf,jpg,png,jpeg,jfif|max:2048',
        ]);

        foreach ($this->payments as $index => $payment) {
            $existingUpload = PaymentUpload::where('payment_id', $payment->id)
                ->where('user_id', $this->userId)
                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                ->first();

            if (isset($this->files[$index])) {
                if ($existingUpload) {
                    Storage::disk('public')->delete('payments/' . $existingUpload->file_path);
                }

                // Ambil nama siswa dari biodata
                $biodata = Biodata::where('user_id', $this->userId)->first();
                $name = $biodata ? $biodata->name : 'user';

                // Sanitasi nama siswa & nama pembayaran
                $sanitizedUserName = str_replace(' ', '-', $name);

                // Ganti semua slash/backslash jadi strip, lalu rapikan spasi
                $sanitizedPaymentLabel = str_replace(['/', '\\'], '-', $payment->name);
                $sanitizedPaymentLabel = preg_replace('/\s+/', '-', $sanitizedPaymentLabel);

                $randomString = Str::random(3);

                // Format nama file: payment_id-paymentLabel-namaSiswa-random.ext
                $filename = $payment->id . '-' . $sanitizedPaymentLabel . '-' . $sanitizedUserName . '-' . $randomString . '.' .
                            $this->files[$index]->getClientOriginalExtension();

                // Folder path: tahunAjaranId/userId
                $folderPath = "{$this->tahunAjaranId}/{$this->userId}";

                // Simpan file ke storage
                $path = $this->files[$index]->storeAs(
                    "payments/{$folderPath}",
                    $filename,
                    'public'
                );

                // Simpan path lengkap ke DB (tahunAjaranId/userId/filename)
                PaymentUpload::updateOrCreate(
                    [
                        'payment_id' => $payment->id,
                        'user_id' => $this->userId,
                        'tahun_ajaran_id' => $this->tahunAjaranId
                    ],
                    [
                        'file_path' => "{$folderPath}/{$filename}",
                        'instansi_id' => $payment->instansi_id ?? null,
                    ]
                );

                // Simpan path ke existingFiles untuk preview
                $this->existingFiles[$payment->id] = "{$folderPath}/{$filename}";
            }
        }

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Pembayaran berhasil diupload!']);

        if ($this->redirectUrl) {
            return redirect()->to($this->redirectUrl);
        }

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.payment-upload.payment-upload-form', [
            'payments' => $this->payments,
            'existingFiles' => $this->existingFiles,
            'previews' => $this->previews,
            'user' => $this->user
        ]);
    }
}
