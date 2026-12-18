<?php

namespace App\Livewire\DocumentUpload;

use App\Models\User;
use App\Models\Biodata;
use Livewire\Component;
use App\Models\Document;
use App\Models\TahunAjaran;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use App\Models\DocumentUpload;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

#[Layout('layouts.app')]
class DocumentUploadForm extends Component
{
    use WithFileUploads;

    public $user;
    public $userId;
    public $tahunAjaranId;
    public $documents = [];
    public $documentUploads = [];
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

            $this->documents = Document::where('instansi_id', 'Semua Instansi')
                ->when($this->tahunAjaranId, fn ($q) => $q->where('tahun_ajaran_id', $this->tahunAjaranId))
                ->get();
            
            foreach ($this->documents as $document) { 
                $upload = DocumentUpload::where('document_id', $document->id)
                    ->where('user_id', $this->user->id)
                    ->where('tahun_ajaran_id', $this->tahunAjaranId)
                    ->first(); 
                    
                $this->existingFiles[$document->id] = $upload ? $upload->file_path : null; 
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

    // public function save()
    // {
    //     $this->validate([
    //         'files.*' => 'nullable|file|mimes:pdf,jpg,png,jpeg,jfif|max:2048',
    //     ]);

    //     $user = $this->user;
    //     foreach ($this->documents as $index => $document) {
    //         $existingUpload = DocumentUpload::where('document_id', $document->id)
    //                                             ->where('user_id', $this->userId)
    //                                             ->where('tahun_ajaran_id', $this->tahunAjaranId)
    //                                             ->first();

    //         if (isset($this->files[$index])) {
    //             if ($existingUpload) {
    //                 // Hapus file lama dari storage
    //                 Storage::disk('public')->delete('documents/' . $existingUpload->file_path);
    //             }

    //             $biodata = Biodata::where('user_id', $this->userId)->first();
    //             if ($biodata) {
    //                 $name = $biodata->name;
    //             }

    //             $sanitizedUserName = str_replace(' ', '-', $name);
    //             $sanitizedDocumentName = str_replace(' ', '-', $document->name);
    //             $randomString = Str::random(3);
    //             $filename = $sanitizedDocumentName . '-' . $sanitizedUserName . '-' . $randomString . '.' . $this->files[$index]->getClientOriginalExtension();
    //             $path = $this->files[$index]->storeAs('documents', $filename, 'public');

    //             // Update atau simpan file path di database
    //             DocumentUpload::updateOrCreate(
    //                 [
    //                     'document_id' => $document->id,
    //                     'user_id' => $this->userId,
    //                     'instansi_id' => $document->instansi_id,
    //                     'tahun_ajaran_id' => $this->tahunAjaranId
    //                 ],
    //                 [
    //                     'file_path' => $filename,
    //                 ]
    //             );

    //             // Simpan path ke existingFiles untuk preview
    //             $this->existingFiles[$document->id] = $filename;
    //         }
    //     }
        
    //     $this->dispatch('notification', ['type' => 'success', 'message' => 'Dokumen berhasil diupload!']);

    //     if (Auth::user()->type == 'user') { 
    //         return redirect()->route('dashboard'); 
    //     } else { 
    //         return redirect()->route('resume.santri', ['userId' => $this->userId]); 
    //     }
    // }

    public function save()
    {
        $this->validate([
            'files.*' => 'nullable|file|mimes:pdf,jpg,png,jpeg,jfif|max:2048',
        ]);

        foreach ($this->documents as $index => $document) {
            $existingUpload = DocumentUpload::where('document_id', $document->id)
                ->where('user_id', $this->userId)
                ->where('tahun_ajaran_id', $this->tahunAjaranId)
                ->first();

            if (isset($this->files[$index])) {
                if ($existingUpload) {
                    Storage::disk('public')->delete('documents/' . $existingUpload->file_path);
                }

                // Ambil nama siswa dari biodata
                $biodata = Biodata::where('user_id', $this->userId)->first();
                $name = $biodata ? $biodata->name : 'user';

                // Sanitasi nama siswa & nama dokumen
                $sanitizedUserName = str_replace(' ', '-', $name);

                // Ganti semua slash/backslash jadi strip, lalu rapikan spasi
                $sanitizedDocumentLabel = str_replace(['/', '\\'], '-', $document->name);
                $sanitizedDocumentLabel = preg_replace('/\s+/', '-', $sanitizedDocumentLabel);

                $randomString = Str::random(3);

                // Format nama file: document_id-documentLabel-namaSiswa-random.ext
                $filename = $document->id . '-' . $sanitizedDocumentLabel . '-' . $sanitizedUserName . '-' . $randomString . '.' .
                            $this->files[$index]->getClientOriginalExtension();

                // Folder path: tahunAjaranId/userId
                $folderPath = "{$this->tahunAjaranId}/{$this->userId}";

                // Simpan file ke storage
                $path = $this->files[$index]->storeAs(
                    "documents/{$folderPath}",
                    $filename,
                    'public'
                );

                // Simpan path lengkap ke DB (tahunAjaranId/userId/filename)
                DocumentUpload::updateOrCreate(
                    [
                        'document_id' => $document->id,
                        'user_id' => $this->userId,
                        'tahun_ajaran_id' => $this->tahunAjaranId
                    ],
                    [
                        'file_path' => "{$folderPath}/{$filename}",
                        'instansi_id' => $document->instansi_id ?? null,
                    ]
                );

                // Simpan path ke existingFiles untuk preview
                $this->existingFiles[$document->id] = "{$folderPath}/{$filename}";
            }
        }

        $this->dispatch('notification', ['type' => 'success', 'message' => 'Dokumen berhasil diupload!']);

        if ($this->redirectUrl) {
            return redirect()->to($this->redirectUrl);
        }

        return redirect()->route('dashboard');
    }

    public function render()
    {
        return view('livewire.document-upload.document-upload-form', [
            'documents' => $this->documents,
            'existingFiles' => $this->existingFiles,
            'previews' => $this->previews,
            'user' => $this->user
        ]);
    }
}
