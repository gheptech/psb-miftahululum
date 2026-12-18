<x-slot name="title">
    Portal
</x-slot>

<x-slot name="breadcrumb">
    Portal
</x-slot>

{{-- <section wire:id="{{ $this->getId() }}" wire:target="portal.portal" class="content"> --}}
<section class="content">
    <div class="container-fluid">
        <div class="card card-primary card-outline">
            <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit"></i>
                Setting
            </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <!-- Navigasi -->
                    <div class="col-12 col-sm-3 mb-3 mb-sm-0">
                        <div class="nav nav-tabs flex-column h-100" id="vert-tabs-tab" role="tablist">
                            <a class="nav-link {{ $activeTab === 'welcome' ? 'active' : '' }}"
                            id="vert-tabs-welcome-tab"
                            data-toggle="pill"
                            href="#vert-tabs-welcome"
                            role="tab"
                            wire:click="setTab('welcome')">Welcome</a>

                            <a class="nav-link {{ $activeTab === 'announcement' ? 'active' : '' }}"
                            id="vert-tabs-announcement-tab"
                            data-toggle="pill"
                            href="#vert-tabs-announcement"
                            role="tab"
                            wire:click="setTab('announcement')">Pengumuman</a>

                            <a class="nav-link {{ $activeTab === 'video' ? 'active' : '' }}"
                            id="vert-tabs-video-tab"
                            data-toggle="pill"
                            href="#vert-tabs-video"
                            role="tab"
                            wire:click="setTab('video')">Video</a>

                            <a class="nav-link {{ $activeTab === 'faq' ? 'active' : '' }}"
                            id="vert-tabs-faq-tab"
                            data-toggle="pill"
                            href="#vert-tabs-faq"
                            role="tab"
                            wire:click="setTab('faq')">FAQ</a>

                            <a class="nav-link {{ $activeTab === 'brosur' ? 'active' : '' }}"
                            id="vert-tabs-brosur-tab"
                            data-toggle="pill"
                            href="#vert-tabs-brosur"
                            role="tab"
                            wire:click="setTab('brosur')">Brosur</a>

                            <a class="nav-link {{ $activeTab === 'footer' ? 'active' : '' }}"
                            id="vert-tabs-footer-tab"
                            data-toggle="pill"
                            href="#vert-tabs-footer"
                            role="tab"
                            wire:click="setTab('footer')">Footer</a>
                        </div>
                    </div>
                    <!-- Konten -->
                    <div class="col-12 col-sm-9">
                        <div class="tab-content" id="vert-tabs-tabContent">

                            <div class="tab-pane fade {{ $activeTab === 'welcome' ? 'show active' : '' }}" id="vert-tabs-welcome" role="tabpanel" aria-labelledby="vert-tabs-welcome-tab">
                                <div class="list-group list-group-flush">
                                    <!-- Welcome -->
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">{{ $welcomeTitle }}</h6>
                                        <p class="text-muted mb-0">{{ $welcomeDescription }}</p>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button class="btn btn-sm btn-outline-primary" wire:click="editWelcome">
                                                <i class="fa fa-edit"></i> Edit Welcome
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Background -->
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Background</h6>
                                        @php
                                            $path = $background && $background->image_path 
                                                ? asset('storage/' . $background->image_path) 
                                                : asset('portal/images/hero.jpg');
                                            $ext = $background && $background->image_path 
                                                ? pathinfo($background->image_path, PATHINFO_EXTENSION) 
                                                : pathinfo(public_path('portal/images/hero.jpg'), PATHINFO_EXTENSION);
                                        @endphp

                                        <a href="#"
                                        data-toggle="modal"
                                        data-target="#documentModal"
                                        data-filepath="{{ $path }}"
                                        data-filename="Background"
                                        data-filetype="{{ $ext }}"
                                        class="btn btn-xs btn-icon text-success">
                                            <img src="{{ $path }}"
                                                alt="Background preview"
                                                class="img-fluid rounded shadow-sm mt-2"
                                                style="max-height: 200px; object-fit: cover;">
                                        </a>

                                        <div class="d-flex justify-content-end mt-2">
                                            <a href="#" class="btn btn-sm btn-outline-primary" wire:click="editBackground">
                                                <i class="fa fa-edit"></i> Edit Background
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'announcement' ? 'show active' : '' }}" id="vert-tabs-announcement" role="tabpanel">
                                <div class="list-group list-group-flush">
                                    @foreach($announcements as $announcement)
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">{{ $announcement->title }}</h6>
                                        <p class="mb-1">{{ $announcement->content }}</p>
                                        <small class="text-muted">Dibuat: {{ $announcement->created_at->format('d M Y H:i') }}</small>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button class="btn btn-sm btn-outline-primary me-1" wire:click="editAnnouncement({{ $announcement->id }})" data-toggle="modal" data-target="#editAnnouncementModal">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger ml-2"
                                                    wire:click="confirmDelete({{ $announcement->id }}, 'announcement', '{{ $announcement->title }}')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <!-- Tombol tambah pengumuman -->
                                <div class="d-flex justify-content-end mt-3">
                                    <button class="btn btn-sm btn-success rounded-3 shadow-sm" data-toggle="modal" data-target="#addAnnouncementModal">
                                        <i class="fa fa-plus me-1"></i> Tambah Pengumuman
                                    </button>
                                </div>
                            </div>

                            <style>
                                .tab-pane iframe {
                                    width: 100% !important;
                                    height: 100% !important;
                                    max-width: 100% !important;
                                    display: block;
                                }
                            </style>
                            <div class="tab-pane fade {{ $activeTab === 'video' ? 'show active' : '' }}" id="vert-tabs-video" role="tabpanel">
                                <div class="list-group list-group-flush">
                                    @foreach($videos as $video)
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">{{ $video->title }}</h6>
                                        <div class="ratio ratio-16x9">
                                            <iframe src="{{ $video->embed_url }}"
                                                    title="{{ $video->title }}"
                                                    frameborder="0"
                                                    allowfullscreen></iframe>
                                        </div>
                                        <div class="d-flex justify-content-end mt-2">
                                            <button class="btn btn-sm btn-outline-primary me-1" wire:click="editVideo({{ $video->id }})" data-toggle="modal" data-target="#editVideoModal">
                                                <i class="fa fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger ml-2"
                                                    wire:click="confirmDelete({{ $video->id }}, 'video', '{{ $video->title }}')">
                                                <i class="fa fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>

                                <!-- Tombol tambah video -->
                                <div class="d-flex justify-content-end mt-3">
                                    <button class="btn btn-sm btn-success rounded-3 shadow-sm" data-toggle="modal" data-target="#addVideoModal">
                                        <i class="fa fa-plus me-1"></i> Tambah Video
                                    </button>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'faq' ? 'show active' : '' }}" id="vert-tabs-faq" role="tabpanel" aria-labelledby="vert-tabs-faq-tab">
                                <div class="list-group list-group-flush">
                                    @foreach($faqs as $faq)
                                        <div class="list-group-item">
                                            <h6 class="fw-bold text-info mb-1">{{ $faq->question }}</h6>
                                            <p class="text-muted mb-0">{{ $faq->answer }}</p>
                                            <div class="d-flex justify-content-end mt-2">
                                                <!-- Tombol Edit: cukup wire:click -->
                                                <button class="btn btn-sm btn-outline-primary"
                                                        wire:click="editFaq({{ $faq->id }})">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                <!-- Tombol Hapus -->
                                                <button class="btn btn-sm btn-outline-danger ml-2"
                                                        wire:click="confirmDelete({{ $faq->id }}, 'faq', '{{ $faq->question }}')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Tombol Tambah FAQ -->
                                <div class="d-flex justify-content-end mt-3">
                                    <a href="#" class="btn btn-sm btn-success rounded-3 shadow-sm"
                                    data-toggle="modal" data-target="#addFaqModal">
                                        <i class="fa fa-plus mr-1"></i> Tambah Pertanyaan
                                    </a>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'brosur' ? 'show active' : '' }}" id="vert-tabs-brosur" role="tabpanel">
                                <div class="list-group list-group-flush">
                                    @foreach($brosurs as $brosur)
                                        <div class="list-group-item">
                                            <h6 class="fw-bold text-info mb-1">{{ $brosur->title }}</h6>
                                            @php
                                                $ext = pathinfo($brosur->file_path, PATHINFO_EXTENSION);
                                            @endphp
                                            <a href="#"
                                                data-toggle="modal"
                                                data-target="#documentModal"
                                                data-filepath="{{ asset('storage/' . $brosur->file_path) }}"
                                                data-filename="{{ $brosur->title }}"
                                                data-filetype="{{ $ext }}"
                                                class="btn btn-xs btn-icon text-success">
                                                
                                                @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                                                    <img src="{{ asset('storage/' . $brosur->file_path) }}"
                                                        alt="Brosur preview"
                                                        class="img-fluid rounded shadow-sm mt-2"
                                                        style="max-height: 200px; object-fit: cover;">
                                                @else
                                                {{ $brosur->title . '.' . $ext }}
                                                @endif
                                            </a>

                                            <div class="d-flex justify-content-end mt-2">
                                                <button class="btn btn-sm btn-outline-primary me-1" wire:click="editBrosur({{ $brosur->id }})" data-toggle="modal" data-target="#editBrosurModal">
                                                    <i class="fa fa-edit"></i>
                                                </button>
                                                <button class="btn btn-sm btn-outline-danger ml-2"
                                                        wire:click="confirmDelete({{ $brosur->id }}, 'brosur', '{{ $brosur->title }}')">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <!-- Tombol tambah brosur -->
                                <div class="d-flex justify-content-end mt-3">
                                    <button class="btn btn-sm btn-success rounded-3 shadow-sm" data-toggle="modal" data-target="#addBrosurModal">
                                        <i class="fa fa-plus me-1"></i> Tambah Brosur
                                    </button>
                                </div>
                            </div>

                            <div class="tab-pane fade {{ $activeTab === 'footer' ? 'show active' : '' }}" id="vert-tabs-footer" role="tabpanel">
                                <div class="list-group list-group-flush">
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Slogan</h6>
                                        <p>{{ $slogan }}</p>
                                    </div>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Alamat</h6>
                                        <p>{{ $alamat }}</p>
                                    </div>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Email</h6>
                                        <p>{{ $email }}</p>
                                    </div>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Facebook</h6>
                                        <p>{{ $facebook }}</p>
                                    </div>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">YouTube</h6>
                                        <p>{{ $youtube }}</p>
                                    </div>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Instagram</h6>
                                        <p>{{ $instagram }}</p>
                                    </div>
                                    <div class="list-group-item">
                                        <h6 class="fw-bold text-info mb-1">Website</h6>
                                        <p>{{ $website }}</p>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-end mt-3">
                                    <button class="btn btn-sm btn-info rounded-3 shadow-sm" wire:click="editFooter" data-toggle="modal" data-target="#editFooterModal">
                                        <i class="fa fa-edit me-1"></i> Edit Footer
                                    </button>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Preview -->
    <div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content shadow-lg rounded">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="documentModalLabel" style="font-size: 1.1rem;">Dokumen</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-0">
                    <!-- Preview Gambar -->
                    <img id="documentImage" src="" class="img-fluid rounded mx-auto d-block" style="display:none; max-height:80vh;">

                    <!-- Preview PDF -->
                    <iframe id="documentPdf" src="" style="width: 100%; height: 80vh; display: none;" frameborder="0"></iframe>

                    <!-- Pesan jika tidak bisa preview -->
                    <div id="noPreviewMessage" class="p-3 text-center text-muted" style="display: none;">
                    File ini tidak bisa menampilkan preview.
                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-between">
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                    </button>
                    <div>
                    <a id="downloadButton" href="" download class="btn btn-sm btn-success">
                        <i class="fas fa-download mr-1"></i> Download
                    </a>
                    <a id="openNewTabButton" href="" target="_blank" class="btn btn-sm btn-info" style="display:none;">
                        <i class="fas fa-external-link-alt mr-1"></i> Buka di Tab Baru
                    </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Pengumuman -->
    <div wire:ignore.self class="modal fade" id="addAnnouncementModal" tabindex="-1" role="dialog" aria-labelledby="addAnnouncementModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addAnnouncementModalLabel">
                        <i class="fa fa-plus mr-1"></i> Tambah Pengumuman
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Pengumuman</label>
                        <input type="text" class="form-control" wire:model="announcementTitle">
                        @error('announcementTitle') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Isi Pengumuman</label>
                        <textarea class="form-control" rows="4" wire:model="announcementContent"></textarea>
                        @error('announcementContent') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="storeAnnouncement">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="storeAnnouncement"
                            wire:loading.attr="disabled"
                            wire:target="storeAnnouncement">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="storeAnnouncement">
                            <i class="fa fa-save mr-1"></i> Simpan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="storeAnnouncement">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Tambah Video -->
    <div wire:ignore.self class="modal fade" id="addVideoModal" tabindex="-1" role="dialog" aria-labelledby="addVideoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addVideoModalLabel">
                        <i class="fa fa-plus mr-1"></i> Tambah Video
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Video</label>
                        <input type="text" class="form-control" wire:model="videoTitle" placeholder="Judul Video">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Embed URL YouTube</label>
                        <input type="text" class="form-control" wire:model="videoUrl" placeholder="https://www.youtube.com/embed/tjGeynaA_Nw?si=0hO6funD6dTMQX4B">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="storeVideo">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="storeVideo"
                            wire:loading.attr="disabled"
                            wire:target="storeVideo">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="storeVideo">
                            <i class="fa fa-save mr-1"></i> Simpan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="storeAnnouncement">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Tambah FAQ -->
    <div wire:ignore.self class="modal fade" id="addFaqModal" tabindex="-1" role="dialog" aria-labelledby="addFaqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addFaqModalLabel">
                        <i class="fa fa-plus mr-1"></i> Tambah Pertanyaan
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Pertanyaan</label>
                        <input type="text" class="form-control" wire:model="question">
                        @error('question') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Jawaban</label>
                        <textarea class="form-control" rows="4" wire:model="answer"></textarea>
                        @error('answer') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="storeFaq">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="storeFaq"
                            wire:loading.attr="disabled"
                            wire:target="storeFaq">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="storeFaq">
                            <i class="fa fa-save mr-1"></i> Simpan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="storeFaq">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Tambah Brosur -->
    <div wire:ignore.self class="modal fade" id="addBrosurModal" tabindex="-1" role="dialog" aria-labelledby="addBrosurModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title" id="addBrosurModalLabel">
                        <i class="fa fa-plus mr-1"></i> Tambah Brosur
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Brosur</label>
                        <input type="text" class="form-control" wire:model="brosurTitle">
                        @error('brosurTitle') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Input file hidden + custom button -->
                    <input type="file" id="brosurFile" wire:model="brosurFile" hidden>
                    <button type="button" class="btn btn-outline-info" onclick="document.getElementById('brosurFile').click()">
                        <i class="fa fa-image mr-1"></i> Pilih Brosur
                    </button>
                    <small class="form-text text-muted">Format: PDF atau JPG/PNG</small>
                    @error('brosurFile') <span class="text-danger">{{ $message }}</span> @enderror

                    <!-- Spinner saat upload -->
                    <div wire:loading wire:target="brosurFile" class="mt-3">
                        <div class="spinner-border text-info" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="text-muted mt-2">Sedang mengunggah file...</p>
                    </div>

                    <!-- Preview -->
                    <div class="mt-3" wire:loading.remove wire:target="brosurFile">
                        @if ($brosurFile)
                            @if(in_array($brosurFile->getClientOriginalExtension(), ['jpg','jpeg','png']))
                                <img src="{{ $brosurFile->temporaryUrl() }}" 
                                    class="img-fluid rounded shadow-sm" 
                                    style="max-height:200px;object-fit:cover;">
                            @else
                                <p>{{ $brosurFile->getClientOriginalName() }}</p>
                                <p class="text-muted">Jenis file tidak dapat ditampilkan sebagai preview</p>
                            @endif
                        @else
                            <p class="text-muted">Belum ada file dipilih.</p>
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="storeBrosur">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="storeBrosur"
                            wire:loading.attr="disabled"
                            wire:target="storeBrosur">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="storeBrosur">
                            <i class="fa fa-save mr-1"></i> Simpan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="storeBrosur">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Welcome -->
    <div class="modal fade" id="editWelcomeModal" tabindex="-1" role="dialog" aria-labelledby="editWelcomeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editWelcomeModalLabel">
                        <i class="fa fa-edit mr-1"></i> Edit Welcome
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <form wire:submit.prevent="updateWelcome">
                        <div class="form-group">
                            <label class="font-weight-bold">Judul</label>
                            <input type="text" class="form-control" wire:model="welcomeTitle">
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Deskripsi</label>
                            <textarea class="form-control" rows="4" wire:model="welcomeDescription"></textarea>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateWelcome">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateWelcome"
                            wire:loading.attr="disabled"
                            wire:target="updateWelcome">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateWelcome">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateWelcome">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Background -->
    <div wire:ignore.self class="modal fade" id="editBackgroundModal" tabindex="-1" role="dialog" aria-labelledby="editBackgroundModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editBackgroundModalLabel">
                        <i class="fa fa-image mr-1"></i> Edit Background
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <input type="file" id="backgroundFile" wire:model.live="backgroundImage" hidden>
                    <button type="button" class="btn btn-outline-info" onclick="document.getElementById('backgroundFile').click()">
                        <i class="fa fa-image mr-1"></i> Pilih Background
                    </button>

                    <!-- Preview -->
                    <div class="mt-3">
                        <!-- Spinner saat upload -->
                        <div wire:loading wire:target="backgroundImage" class="text-center my-3">
                            <div class="spinner-border text-info" role="status">
                                <span class="sr-only">Loading...</span>
                            </div>
                            <p class="text-muted mt-2">Sedang memproses preview...</p>
                        </div>

                        <!-- Preview -->
                        <div wire:loading.remove wire:target="backgroundImage">
                            @if ($backgroundImage)
                                @php
                                    $ext = strtolower($backgroundImage->getClientOriginalExtension());
                                @endphp

                                @if(in_array($ext, ['jpg','jpeg','png']))
                                    <label class="font-weight-bold">Preview Background Baru</label>
                                    <img src="{{ $backgroundImage->temporaryUrl() }}" class="img-fluid rounded shadow-sm">
                                @else
                                    <p class="text-muted">File yang dipilih bukan gambar, preview tidak tersedia.</p>
                                @endif

                            @elseif ($background)
                                <label class="font-weight-bold">Background Saat Ini</label>
                                <img src="{{ asset('storage/' . $background->image_path) }}" class="img-fluid rounded shadow-sm">
                            @else
                                <p class="text-muted">Belum ada background tersimpan.</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateBackground">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateBackground"
                            wire:loading.attr="disabled"
                            wire:target="updateBackground">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateBackground">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateBackground">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Pengumuman -->
    <div wire:ignore.self class="modal fade" id="editAnnouncementModal" tabindex="-1" role="dialog" aria-labelledby="editAnnouncementModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editAnnouncementModalLabel">
                        <i class="fa fa-edit mr-1"></i> Edit Pengumuman
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Pengumuman</label>
                        <input type="text" class="form-control" wire:model="announcementTitle">
                        @error('announcementTitle') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Isi Pengumuman</label>
                        <textarea class="form-control" rows="4" wire:model="announcementContent"></textarea>
                        @error('announcementContent') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateAnnouncement">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateAnnouncement"
                            wire:loading.attr="disabled"
                            wire:target="updateAnnouncement">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateAnnouncement">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateAnnouncement">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Video -->
    <div wire:ignore.self class="modal fade" id="editVideoModal" tabindex="-1" role="dialog" aria-labelledby="editVideoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editVideoModalLabel">
                        <i class="fa fa-edit mr-1"></i> Edit Video
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" wire:click="resetForm('editVideoModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Video</label>
                        <input type="text" class="form-control" wire:model="videoTitle" placeholder="Judul Video">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Embed URL YouTube</label>
                        <input type="text" class="form-control" wire:model="videoUrl" placeholder="https://www.youtube.com/embed/tjGeynaA_Nw?si=0hO6funD6dTMQX4B">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateVideo">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateVideo"
                            wire:loading.attr="disabled"
                            wire:target="updateVideo">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateVideo">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateVideo">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit FAQ -->
    <div wire:ignore.self class="modal fade" id="editFaqModal" tabindex="-1" role="dialog" aria-labelledby="editFaqModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editFaqModalLabel">
                        <i class="fa fa-edit mr-1"></i> Edit Pertanyaan
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Pertanyaan</label>
                        <input type="text" class="form-control" wire:model="question">
                        @error('question') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Jawaban</label>
                        <textarea class="form-control" rows="4" wire:model="answer"></textarea>
                        @error('answer') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateFaq">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateFaq"
                            wire:loading.attr="disabled"
                            wire:target="updateFaq">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateFaq">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateFaq">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Brosur -->
    <div wire:ignore.self class="modal fade" id="editBrosurModal" tabindex="-1" role="dialog" aria-labelledby="editBrosurModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editBrosurModalLabel">
                        <i class="fa fa-edit mr-1"></i> Edit Brosur
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" wire:click="resetForm('editBrosurModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Judul Brosur</label>
                        <input type="text" class="form-control" wire:model="brosurTitle">
                        @error('brosurTitle') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <!-- Input file hidden + custom button -->
                    <input type="file" id="brosurFile" wire:model="brosurFile" hidden>
                    <button type="button" class="btn btn-outline-info" onclick="document.getElementById('brosurFile').click()">
                        <i class="fa fa-image mr-1"></i> Pilih Brosur
                    </button>
                    <small class="form-text text-muted">Format: PDF atau JPG/PNG</small>
                    @error('brosurFile') <span class="text-danger">{{ $message }}</span> @enderror

                    <!-- Spinner saat upload -->
                    <div wire:loading wire:target="brosurFile" class="mt-3">
                        <div class="spinner-border text-info" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="text-muted mt-2">Sedang mengunggah file...</p>
                    </div>

                    <!-- Preview -->
                    <div class="mt-3" wire:loading.remove wire:target="brosurFile">
                        @if ($brosurFile)
                            @if(in_array($brosurFile->getClientOriginalExtension(), ['jpg','jpeg','png']))
                                <img src="{{ $brosurFile->temporaryUrl() }}" 
                                    class="img-fluid rounded shadow-sm" 
                                    style="max-height:200px;object-fit:cover;">
                            @else
                                <p>{{ $brosurFile->getClientOriginalName() }}</p>
                                <p class="text-muted">File PDF tidak dapat ditampilkan sebagai preview</p>
                            @endif
                        @else
                            <!-- Gambar lama dari database -->
                            <label class="font-weight-bold">Brosur Saat Ini</label>
                            @php
                                $ext = pathinfo($brosurPreview, PATHINFO_EXTENSION);
                            @endphp
                            @if(in_array(strtolower($ext), ['jpg','jpeg','png']))
                                <img src="{{ asset('storage/' . $brosurPreview) }}" class="img-fluid rounded shadow-sm">
                            @else
                                <p>{{ $brosurTitle. '.' . $ext}}</p>
                                <p class="text-muted">File PDF tidak dapat ditampilkan sebagai preview</p>
                            @endif
                        @endif
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateBrosur">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateBrosur"
                            wire:loading.attr="disabled"
                            wire:target="updateBrosur">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateBrosur">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateBrosur">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Edit Footer -->
    <div wire:ignore.self class="modal fade" id="editFooterModal" tabindex="-1" role="dialog" aria-labelledby="editFooterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title" id="editFooterModalLabel">
                        <i class="fa fa-edit mr-1"></i> Edit Footer
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" wire:click="resetForm('editFooterModal')">&times;</button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="font-weight-bold">Slogan</label>
                        <input type="text" class="form-control" wire:model="slogan">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Alamat</label>
                        <textarea class="form-control" rows="2" wire:model="alamat"></textarea>
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Email</label>
                        <input type="email" class="form-control" wire:model="email">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Facebook</label>
                        <input type="text" class="form-control" wire:model="facebook">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">YouTube</label>
                        <input type="text" class="form-control" wire:model="youtube">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Instagram</label>
                        <input type="text" class="form-control" wire:model="instagram">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold">Website</label>
                        <input type="text" class="form-control" wire:model="website">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" 
                            class="btn btn-secondary" 
                            data-dismiss="modal"
                            wire:loading.attr="disabled"
                            wire:target="updateFooter">
                        <i class="fa fa-times mr-1"></i> Batal
                    </button>

                    <button type="button" 
                            class="btn btn-success" 
                            wire:click="updateFooter"
                            wire:loading.attr="disabled"
                            wire:target="updateFooter">
                        
                        <!-- Normal state -->
                        <span wire:loading.remove wire:target="updateFooter">
                            <i class="fa fa-save mr-1"></i> Simpan Perubahan
                        </span>

                        <!-- Loading state -->
                        <span wire:loading wire:target="updateFooter">
                            <i class="fa fa-spinner fa-spin mr-1"></i> Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal Konfirmasi Global -->
    <div wire:ignore.self class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title"><i class="fa fa-exclamation-triangle mr-1"></i> Konfirmasi Hapus</h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus <strong>{{ $deleteLabel }}</strong>?  
                    <br><small>Tindakan ini tidak bisa dibatalkan.</small>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button class="btn btn-danger" wire:click="deleteConfirmed">Hapus</button>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Livewire.on('show-edit-faq-modal', () => {
        //     $('#editFaqModal').modal('show');
        // });
        Livewire.on('show-modal', (data) => {
            const modalId = '#' + data.modal;
            $(modalId).modal('show');
        });

        // Livewire.on('hide-edit-faq-modal', () => {
        //     $('#editFaqModal').modal('hide');
        //     $('.modal-backdrop').remove();
        //     $('body').removeClass('modal-open');
        // });
        Livewire.on('hide-modal', (data) => {
            const modalId = '#' + data.modal;
            $(modalId).modal('hide');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        });

        // Toast AdminLTE
        Livewire.on('show-toast', function (data) {
            $(document).Toasts('create', {
                class: 'bg-success',
                title: 'Sukses',
                subtitle: 'Info',
                body: data.message,
                autohide: true,
                delay: 3000
            });

            if (data.tab) {
                $('#vert-tabs-' + data.tab + '-tab').tab('show');
            }
        });
    });

    // Reset Form
    document.addEventListener('DOMContentLoaded', function () {
        [
            'addAnnouncementModal',
            'addVideoModal',
            'addFaqModal',
            'addBrosurModal',
            // 'editWelcomeModal',
            'editBackgroundModal',
            'editAnnouncementModal',
            'editVideoModal',
            'editFaqModal',
            'editBrosurModal',
            'documentModal'
            // 'editFooterModal'
        ].forEach(function(modalId) {
            $('#' + modalId).on('hidden.bs.modal', function () {
                // Ambil ID komponen Portal dari DOM
                let compId = document.querySelector('section.content[wire\\:id]').getAttribute('wire:id');
                Livewire.find(compId).call('resetForm', modalId);
            });
        });
    });
</script>
