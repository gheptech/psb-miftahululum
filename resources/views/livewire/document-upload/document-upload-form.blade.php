<x-slot name="title">
    {{ __('Upload Dokumen') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Upload Dokumen') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                @if (session()->has('message'))
                    <div class="alert alert-success-modern alert-dismissible fade show">
                        {{ session('message') }}
                    </div>
                @endif

                @if (count($documents) > 0)
                    <div class="card card-primary card-outline">
                        <div class="card-header text-center">
                            <h3 class="card-title float-none text-bold text-uppercase mb-1">
                                <i class="fas fa-upload mr-1"></i> {{ __('Form Upload Dokumen') }}
                                @if($user?->biodata?->name)
                                    : <span class="text-primary">{{ $user->biodata->name }}</span>
                                @endif
                            </h3>
                            <p class="mb-0 small text-muted font-italic">
                                File yang diperbolehkan: <span class="text-danger font-weight-bold">.pdf, .jpg, .jpeg, .png, .jfif</span> (Maks. 2 MB)
                            </p>
                        </div>
                        <form class="form-horizontal" wire:submit.prevent="save">
                            <div class="card-body">
                                @foreach ($documents as $index => $document)
                                    <div class="upload-item-card">
                                        <label class="font-weight-bold d-block mb-2" for="file_{{ $document->id }}">
                                            {{ $loop->iteration }}. {{ $document->name }}
                                        </label>
                                        <div class="d-flex flex-wrap align-items-center" style="gap: 12px;">
                                            @if (isset($existingFiles[$document->id]) && $existingFiles[$document->id])
                                                @php
                                                    $extension = strtolower(pathinfo($existingFiles[$document->id], PATHINFO_EXTENSION));
                                                @endphp
                                                <div>
                                                    <small class="d-block text-muted mb-1">File saat ini:</small>
                                                    @if (in_array($extension, ['jpg','jpeg','png','jfif']))
                                                        <a href="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}" target="_blank">
                                                            <img src="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}"
                                                                alt="{{ $document->name }}"
                                                                class="preview-img img-fluid rounded fade-in">
                                                        </a>
                                                    @elseif ($extension === 'pdf')
                                                        <a href="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-file-pdf mr-1"></i> Lihat PDF
                                                        </a>
                                                    @else
                                                        <a href="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                            <i class="fas fa-file mr-1"></i> {{ strtoupper($extension) }} File
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif

                                            @if (isset($existingFiles[$document->id]) && $existingFiles[$document->id] && isset($previews[$index]))
                                                <div class="text-muted font-weight-bold d-none d-sm-block">➤</div>
                                            @endif

                                            @if (isset($previews[$index]))
                                                <div>
                                                    <small class="d-block text-success font-weight-bold mb-1">File baru:</small>
                                                    @if (strpos($previews[$index], 'tidak dapat ditampilkan pratinjau') !== false)
                                                        <span class="badge badge-info p-2">{{ $previews[$index] }}</span>
                                                    @else
                                                        <img src="{{ $previews[$index] }}"
                                                            alt="Preview"
                                                            class="preview-img img-fluid rounded fade-in">
                                                    @endif
                                                </div>
                                            @endif
                                        </div>

                                        <div wire:loading wire:target="files.{{ $index }}" class="mt-2">
                                            <div class="skeleton-loader"></div>
                                        </div>

                                        <div class="mt-2">
                                            <input type="file" id="file_{{ $document->id }}" wire:model.live="files.{{ $index }}" class="form-control-file form-control-sm">
                                            @error('files.' . $index) <span class="text-danger text-sm d-block mt-1">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center">
                                <a href="{{ $redirectUrl }}{{ Str::contains($redirectUrl, '?') ? '&open=document' : '?open=document' }}" 
                                   class="btn btn-sm btn-outline-dark">
                                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-sm btn-primary" wire:loading.attr="disabled" wire:target="save,files">
                                    <span wire:loading.remove wire:target="save">
                                        <i class="fas fa-save mr-1"></i> {{ collect($existingFiles)->filter()->isNotEmpty() ? 'Simpan Perubahan Dokumen' : 'Upload Dokumen' }}
                                    </span>
                                    <span wire:loading wire:target="save">
                                        <i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                @else 
                    <div class="alert alert-warning-modern" role="alert"> 
                        <i class="fas fa-exclamation-triangle mr-1"></i> Tidak ada data dokumen yang ditemukan untuk tahun ajaran aktif.
                    </div> 
                    <a href="{{ $redirectUrl ?? (Auth::user()->type == 'user' ? route('dashboard') : route('data.pendaftaran')) }}" class="btn btn-sm btn-outline-dark">
                        <i class="fas fa-arrow-left mr-1"></i> {{ __('Kembali') }}
                    </a>
                @endif
            </div>
        </div>
    </div>
</section>
