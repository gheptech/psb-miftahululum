<x-slot name="title">
    {{ __('Pendaftaran Santri') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-3"></div>
    
            <div class="col-sm-6">
                <div class="card">
                    @if ($instansiStatus == 'Ditutup')
                    <div class="card-header text-center d-flex flex-column align-items-center">
                        <h3 class="card-title text-bold text-indigo text-uppercase">
                            <i class="fas fa-edit"></i> {{ $instansiName }}
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <b>Pendaftaran untuk {{ $instansiName }} telah ditutup.</b>
                        </div>
                        <div class="float-left">
                            {{-- <a href="{{ route('data.pendaftaran') }}" class="btn btn-xs btn-outline-dark">{{ __('Kembali') }}</a> --}}
                            <a href="{{ $redirectUrl }}" class="btn btn-xs btn-outline-dark">Kembali</a>
                        </div>
                    </div>
                    @else
                    <div class="card-header text-center d-flex flex-column align-items-center">
                        <h3 class="card-title text-bold text-indigo text-uppercase">
                            <i class="fas fa-edit"></i> {{ $instansiName }}
                            <br>{{ $namaTahunAjaran }}
                        </h3>
                        <p class="font-italic">
                            <span class="text-muted">Pastikan data yang diisi sudah benar sebelum melakukan submit! (</span>
                            <span class="text-danger text-bold"><code class="text-danger text-sm text-bold">*</code></span>
                            <span class="text-muted"> ) harus diisi</span>
                        </p>
                        @if(auth()->user()->type == 'user')
                            @if (!$isDocumentsComplete)
                                <p class="text-danger"><strong>DOKUMEN UMUM</strong> anda belum Lengkap! Lakukan perbaikan terlebih dahulu di menu <strong>DASHBOARD</strong> untuk melakukan pendaftaran. <a href="{{ route('form.document-upload') }}"><strong>Lengkapi</strong></a></p>
                            @endif
                        @endif
                        @if(auth()->user()->type !== 'user')
                            <div class="col-sm-10">
                                <form wire:submit.prevent="search">
                                    <div class="input-group input-group-sm">
                                        <input type="search" wire:model.live="identifier" name="search" class="form-control form-control-sm" placeholder="Masukkan NIK atau Nomor Pendaftaran Santri" required/>
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-sm btn-default">
                                                <i class="fa fa-search"></i>
                                            </button>
                                        </div>
                                        
                                    </div>
                                    @if ($hasSearched && $user_id && !$isDocumentsComplete)
                                        <p class="text-danger"><strong>DOKUMEN UMUM</strong> dari user ini belum Lengkap! Lakukan perbaikan terlebih dahulu untuk melakukan pendaftaran. 
                                            <a href="{{ route('form.document-upload-edit', ['userId' => $user_id]) }}"><strong>Lengkapi</strong></a></p>
                                    @endif
                                    @error('identifier') 
                                        <span class="invalid-feedback" role="alert"> <strong>{{ $message }}</strong> </span> 
                                    @enderror
                                </form>
                            </div>
                        @endif
                    </div>
                    <form class="form-horizontal" wire:submit.prevent="save">
                        <div class="card-body">
                            @if (session('error'))
                                <div class="alert alert-danger-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/error.png') }}" alt="Error" class="mr-2" width="20" height="20">
                                        <span>{{ session('error') }}</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif

                            @if ($isRegistered)
                                {{-- <!-- Info -->
                                <div class="alert alert-info-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/info.png') }}" alt="Info" class="mr-2" width="20" height="20">
                                        <span>Ini adalah pesan informasi.</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <!-- Success -->
                                <div class="alert alert-success-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/success.png') }}" alt="Success" class="mr-2" width="20" height="20">
                                        <span>Data berhasil disimpan!</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <!-- Warning -->
                                <div class="alert alert-warning-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/warning.png') }}" alt="Warning" class="mr-2" width="20" height="20">
                                        <span>Periksa kembali data Anda.</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>

                                <!-- Error -->
                                <div class="alert alert-danger-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/error.png') }}" alt="Error" class="mr-2" width="20" height="20">
                                        <span>Terjadi kesalahan sistem.</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div> --}}

                                <div class="alert alert-info-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/info.png') }}" alt="Info" class="mr-2" width="20" height="20">
                                        <span>
                                            {{ Auth::check() && Auth::user()->type == 'user' ? 'Anda' : 'Pengguna ini' }} sudah terdaftar untuk lembaga ini.
                                        </span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            
                                <div class="form-group d-flex justify-content-between align-items-center">
                                    <label for="no_daftar" class="mb-0">Nomor Pendaftaran</label>
                                    <a href="javascript:void(0)"  
                                        title="Download Formulir"  
                                        class="text-primary d-flex align-items-center"  
                                        wire:click.prevent="downloadFormulirPdf({{ $pendaftaranId }})">
                                            <img src="{{ asset('icon/download.png') }}"  
                                                alt="Download"  
                                                class="img-fluid me-2"  
                                                width="16" height="16">
                                            <span>Download Formulir</span>
                                    </a>
                                </div>

                                <div class="form-group mt-2">
                                    <input type="text" 
                                        class="form-control form-control-sm @error('no_daftar') is-invalid @enderror" 
                                        id="no_daftar" 
                                        placeholder="Nomor Pendaftaran" 
                                        wire:model.live="no_daftar" 
                                        readonly>
                                    @error('no_daftar') 
                                        <span class="text-danger">{{ $message }}</span> 
                                    @enderror
                                </div>
                            @endif
                            
                            <div class="form-group">
                                <label for="name">Nama Lengkap</label>
                                <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" id="name" wire:model.live="name" readonly>
                                @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label for="nik">Nomor Induk Kependudukan (NIK) <span class="text-red">*</span></label>
                                <input type="text" class="form-control form-control-sm @error('nik') is-invalid @enderror" id="nik" wire:model.live="nik" readonly>
                                @error('nik') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                    
                            <!-- Form Program Keahlian -->
                            @if($jurusans->isNotEmpty())
                                <div class="form-group">
                                    <label for="jurusan">Program Keahlian <span class="text-red">*</span></label>
                                    {{-- <select id="jurusan" class="form-control form-control-sm @error('jurusan_id') is-invalid @enderror" wire:model.live="jurusan_id" required {{ $hasSearched && !$isDocumentsComplete ? 'disabled' : '' }}> --}}
                                    <select id="jurusan" class="form-control form-control-sm @error('jurusan_id') is-invalid @enderror" wire:model.live="jurusan_id" required>
                                        <option value="">Pilih Program Keahlian</option>
                                        @foreach ($jurusans as $jurusan)
                                            <option value="{{ $jurusan->id }}">{{ $jurusan->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('jurusan_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <!-- Form Dokumen -->
                            @if($documents->isNotEmpty())
                                @foreach ($documents as $index => $document)
                                    <div class="form-group">
                                        <label for="doc_file_{{ $document->id }}">{{ $document->name }}</label>
                                        <div class="col-sm-12">
                                            <div class="d-flex flex-wrap flex-md-row flex-column align-items-center">
                                                <!-- Existing file -->
                                                <div class="mb-2 mr-md-3">
                                                    @if (isset($existingDocumentFiles[$document->id]) && $existingDocumentFiles[$document->id])
                                                        @php
                                                            $extensionDocument = pathinfo($existingDocumentFiles[$document->id], PATHINFO_EXTENSION);
                                                        @endphp

                                                        @if (in_array($extensionDocument, ['jpg','jpeg','png','jfif']))
                                                            <a href="{{ asset('storage/documents/' . $existingDocumentFiles[$document->id]) }}" target="_blank">
                                                                <img src="{{ asset('storage/documents/' . $existingDocumentFiles[$document->id]) }}"
                                                                    alt="{{ $document->name }}"
                                                                    class="preview-img img-fluid rounded fade-in">
                                                            </a>
                                                        @elseif ($extensionDocument === 'pdf')
                                                            <a href="{{ asset('storage/documents/' . $existingDocumentFiles[$document->id]) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-file-pdf"></i> Lihat PDF
                                                            </a>
                                                        @else
                                                            <a href="{{ asset('storage/documents/' . $existingDocumentFiles[$document->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                                <i class="fas fa-file"></i> {{ strtoupper($extensionDocument) }} File
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>

                                                <!-- Panah -->
                                                @if (isset($documentFiles[$index]) && isset($documentPreviews[$index]))
                                                    {{-- <div class="mx-2 text-center d-none d-md-block">➤</div> --}}
                                                    @if (isset($existingDocumentFiles[$document->id]) && isset($documentPreviews[$index]))
                                                        <div class="mx-2 text-center d-none d-md-block">➤</div>
                                                    @endif
                                                    <div class="mb-2">
                                                        @if (strpos($documentPreviews[$index], 'tidak dapat ditampilkan pratinjau') !== false)
                                                            {{ $documentPreviews[$index] }}
                                                            <a href="{{ $documentPreviews[$index] }}" target="_blank">Unduh File</a>
                                                        @else
                                                            <img src="{{ $documentPreviews[$index] }}"
                                                                alt="Preview"
                                                                class="preview-img img-fluid rounded fade-in">
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Skeleton loader saat upload -->
                                            <div wire:loading wire:target="documentFiles.{{ $index }}" class="mt-2">
                                                <div class="skeleton-loader"></div>
                                            </div>

                                            <div>
                                                {{-- <input type="file" id="file_{{ $document->id }}" wire:model="documentFiles.{{ $index }}" {{ $hasSearched && !$isDocumentsComplete ? 'disabled' : '' }}> --}}
                                                <input type="file" id="doc_file_{{ $document->id }}" wire:model="documentFiles.{{ $index }}">
                                                @error('documentFiles.' . $index) <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="border: 0; height: 3px; background-color: #000; margin-top: 20px; margin-bottom: 20px;">
                                @endforeach
                            @endif
                    
                            <!-- Form Pembayaran -->
                            @if($payments->isNotEmpty())
                                @foreach ($payments as $index => $payment)
                                    <div class="form-group">
                                        <label for="pay_file_{{ $payment->id }}">{{ $payment->name }}</label>
                                        <div class="col-sm-12">
                                            <div class="d-flex flex-wrap flex-md-row flex-column align-items-center">
                                                <!-- Existing file -->
                                                <div class="mb-2 mr-md-3">
                                                    @if (isset($existingPaymentFiles[$payment->id]) && $existingPaymentFiles[$payment->id])
                                                        @php
                                                            $extensionPayment = pathinfo($existingPaymentFiles[$payment->id], PATHINFO_EXTENSION);
                                                        @endphp

                                                        @if (in_array($extensionPayment, ['jpg','jpeg','png','jfif']))
                                                            <a href="{{ asset('storage/payments/' . $existingPaymentFiles[$payment->id]) }}" target="_blank">
                                                                <img src="{{ asset('storage/payments/' . $existingPaymentFiles[$payment->id]) }}"
                                                                    alt="{{ $payment->name }}"
                                                                    class="preview-img img-fluid rounded fade-in">
                                                            </a>
                                                        @elseif ($extensionPayment === 'pdf')
                                                            <a href="{{ asset('storage/payments/' . $existingPaymentFiles[$payment->id]) }}" target="_blank" class="btn btn-sm btn-outline-danger">
                                                                <i class="fas fa-file-pdf"></i> Lihat PDF
                                                            </a>
                                                        @else
                                                            <a href="{{ asset('storage/payments/' . $existingPaymentFiles[$payment->id]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                                                <i class="fas fa-file"></i> {{ strtoupper($extensionPayment) }} File
                                                            </a>
                                                        @endif
                                                    @endif
                                                </div>

                                                <!-- Panah -->
                                                @if (isset($paymentFiles[$index]) && isset($paymentPreviews[$index]))
                                                    {{-- <div class="mx-2 text-center d-none d-md-block">➤</div> --}}
                                                    @if (isset($existingPaymentFiles[$payment->id]) && isset($paymentPreviews[$index]))
                                                        <div class="mx-2 text-center d-none d-md-block">➤</div>
                                                    @endif
                                                    <div class="mb-2">
                                                        @if (strpos($paymentPreviews[$index], 'tidak dapat ditampilkan pratinjau') !== false)
                                                            {{ $paymentPreviews[$index] }}
                                                            <a href="{{ $paymentPreviews[$index] }}" target="_blank">Unduh File</a>
                                                        @else
                                                            <img src="{{ $paymentPreviews[$index] }}"
                                                                alt="Preview"
                                                                class="preview-img img-fluid rounded fade-in">
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Skeleton loader saat upload -->
                                            <div wire:loading wire:target="paymentFiles.{{ $index }}" class="mt-2">
                                                <div class="skeleton-loader"></div>
                                            </div>

                                            <div>
                                                {{-- <input type="file" id="file_{{ $payment->id }}" wire:model="paymentFiles.{{ $index }}" {{ $hasSearched && !$isPaymentsComplete ? 'disabled' : '' }}> --}}
                                                <input type="file" id="pay_file_{{ $payment->id }}" wire:model="paymentFiles.{{ $index }}">
                                                @error('paymentFiles.' . $index) <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="border: 0; height: 3px; background-color: #000; margin-top: 20px; margin-bottom: 20px;">
                                @endforeach
                            @endif
                        </div>
                        <div class="card-footer">
                            <div class="float-left">
                                {{-- <a href="{{ route('data.pendaftaran') }}" class="btn btn-xs btn-outline-dark">{{ __('Kembali') }}</a> --}}
                                <a href="{{ $redirectUrl }}" class="btn btn-xs btn-outline-dark">Kembali</a>
                            </div>
                            <div class="float-right">
                                {{-- <button type="button" class="btn btn-xs btn-danger" wire:click="resetForm" {{ $hasSearched && !$isPaymentsComplete ? 'disabled' : '' }}>{{ __('Reset') }}</button> --}}
                                <button type="button" class="btn btn-xs btn-danger" wire:click="resetForm">{{ __('Reset') }}</button>
                                {{-- <button type="submit" class="btn btn-xs btn-primary">{{ $isRegistered ? __('Perbarui') : __('Daftar') }}</button> --}}
                                {{-- <button type="submit" class="btn btn-xs btn-primary" {{ $hasSearched && !$isPaymentsComplete ? 'disabled' : '' }}> --}}
                                <button type="submit" class="btn btn-xs btn-primary">
                                    {{ $isRegistered ? __('Perbarui') : __('Daftar') }}
                                </button>
                            </div>
                        </div> 
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>
