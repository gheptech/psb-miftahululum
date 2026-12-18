<x-slot name="title">
    {{ __('Upload Dokumen') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Upload Dokumen') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif
            <div class="col-sm-2"></div>
    
            <div class="col-sm-8">
                @if (count($documents) > 0)
                    <div class="card">
                        <div class="card-header with-border text-center">
                            <h3 class="card-title text-bold text-uppercase">
                                <i class="fas fa-upload"></i> {{ __('Form upload Dokumen') }} :
                                <span class="text-primary">{{ $user->biodata->name }}</span>
                            </h3>
                            <div class="card-tools">
                                <span class="text-muted font-italic">File yang diperbolehkan: </span><span class="text-danger text-bold">.pdf | .jpg | .jpeg | .png</span>
                            </div>
                        </div>
                        <form class="form-horizontal" wire:submit.prevent="save">
                            <div class="card-body">
                                @foreach ($documents as $index => $document)
                                    <div class="form-group">
                                        <label class="col-sm-12 control-label" for="file_{{ $document->id }}">{{ $document->name }}</label>
                                        <div class="col-sm-12">
                                            <div class="d-flex flex-wrap flex-md-row flex-column align-items-center">
                                                <!-- Existing file -->
                                                <div class="mb-2 mr-md-3">
                                                    @if (isset($existingFiles[$document->id]) && $existingFiles[$document->id])
                                                        @php
                                                            $extension = pathinfo($existingFiles[$document->id], PATHINFO_EXTENSION);
                                                        @endphp

                                                        @if (in_array($extension, ['jpg','jpeg','png','jfif']))
                                                            <a href="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}" target="_blank">
                                                                <img src="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}"
                                                                    alt="{{ $document->name }}"
                                                                    class="preview-img img-fluid rounded fade-in">
                                                            </a>
                                                        @elseif ($extension === 'pdf')
                                                            <a href="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-file-pdf"></i> Lihat PDF
                                                            </a>
                                                        @else
                                                            <a href="{{ asset('storage/documents/' . $existingFiles[$document->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                                <i class="fas fa-file"></i> {{ strtoupper($extension) }} File
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>

                                                <!-- Panah -->
                                                @if (isset($existingFiles[$document->id]) && isset($previews[$index]))
                                                    <div class="mx-2 text-center d-none d-md-block">➤</div>
                                                @endif

                                                <!-- Preview -->
                                                @if (isset($previews[$index]))
                                                    <div class="mb-2">
                                                        @if (strpos($previews[$index], 'tidak dapat ditampilkan pratinjau') !== false)
                                                            {{ $previews[$index] }}
                                                            <a href="{{ $previews[$index] }}" target="_blank">Unduh File</a>
                                                        @else
                                                            <img src="{{ $previews[$index] }}"
                                                                alt="Preview"
                                                                class="preview-img img-fluid rounded fade-in">
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Skeleton loader saat upload -->
                                            <div wire:loading wire:target="files.{{ $index }}" class="mt-2">
                                                <div class="skeleton-loader"></div>
                                            </div>

                                            <div>
                                                <input type="file" id="file_{{ $document->id }}" wire:model.live="files.{{ $index }}">
                                                @error('files.' . $index) <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="border: 0; height: 3px; background-color: #000; margin-top: 20px; margin-bottom: 20px;">
                                @endforeach
                            </div>

                            <div class="card-footer d-flex justify-content-between">
                                <a href="{{ $redirectUrl }}{{ Str::contains($redirectUrl, '?') ? '&open=document' : '?open=document' }}" 
                                class="btn btn-xs btn-outline-dark">
                                    Kembali
                                </a>
                                <div class="ml-auto">
                                    <button type="submit" class="btn btn-xs btn-primary">
                                        {{ isset($existingFiles[$document->id]) ? 'Edit Dokumen' : 'Upload Dokumen' }}
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                @else 
                    <div class="alert alert-warning" role="alert"> 
                        Tidak ada data dokumen yang ditemukan untuk lembaga Anda. 
                    </div> 
                    <div class="col-sm-3">
                        {{-- @php
                            $route = Auth::user()->type == 'user' ? route('dashboard') : route('data.pendaftaran');
                        @endphp
                        <a href="{{ $route }}" class="btn btn-xs btn-outline-dark">{{ __('Kembali') }}</a> --}}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
