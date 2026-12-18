<x-slot name="title">
    {{ $userName }}
</x-slot>

<x-slot name="breadcrumb">
    {{ $userName }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 col-md-4 col-lg-3 mb-3">
                <div class="card card-info card-outline">
                    <div class="card-body box-profile">
                        <div class="text-center">
                            @if ($userType == 'user')
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('santri.jpeg') }}"
                                    alt="User profile picture">
                            @else
                                <img class="profile-user-img img-fluid img-circle"
                                    src="{{ asset('admin.jpeg') }}"
                                    alt="User profile picture">
                            @endif
                        </div>
                        <h3 class="profile-username text-center">
                            {{ $userName }}
                        </h3>
                        <!-- Badge status role -->
                        {{-- <div class="text-center">
                            @if($userType == 'user')
                                <span class="badge-role">Santri</span>
                            @else
                                <span class="badge-role">Admin</span>
                            @endif
                        </div> --}}
                        <p class="profile-register text-center mt-2">
                            <i class="fas fa-calendar-alt"></i>
                            {{ __('Terdaftar') }} :  
                            @php
                                $registeredAt = Auth::user()->type == 'user'
                                    ? Auth::user()->created_at
                                    : \App\Models\User::find($userId)?->created_at;
                            @endphp
                            {{ $registeredAt ? \Carbon\Carbon::parse($registeredAt)->locale('id')->translatedFormat('d F Y') : '-' }}
                        </p>

                        <!-- Tombol trigger modal -->
                        {{-- <div class="text-center mt-3 mb-3">
                            <button type="button" class="btn btn-info btn-sm" data-toggle="modal" data-target="#modalDaftar">
                                <i class="fas fa-university mr-1"></i> Form Pendaftaran
                            </button>
                        </div> --}}

                        <!-- Modal -->
                        <div class="modal fade" id="modalDaftar" tabindex="-1" role="dialog" aria-labelledby="modalDaftarLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content rounded-lg shadow-lg">
                            <div class="modal-header bg-info text-white">
                                <h5 class="modal-title" id="modalDaftarLabel">
                                    <i class="fas fa-list mr-2"></i> Pilih Lembaga
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <ul class="list-group">
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-book mr-2 text-primary"></i> Pesantren
                                    <small class="d-block text-muted">Program pendidikan berbasis pesantren</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-school mr-2 text-success"></i> Sekolah
                                    <small class="d-block text-muted">Pendidikan formal tingkat dasar/menengah</small>
                                </a>
                                <a href="#" class="list-group-item list-group-item-action">
                                    <i class="fas fa-graduation-cap mr-2 text-warning"></i> Madrasah
                                    <small class="d-block text-muted">Pendidikan berbasis agama Islam</small>
                                </a>
                                </ul>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Tutup</button>
                            </div>
                            </div>
                        </div>
                        </div>

                        @if ($resumeUser)
                            <ul class="list-group list-group-unbordered p-0 list-group-modern">
                                @foreach($resumes as $item) 
                                <li class="list-group-item 
                                    {{ $item->status == 'Diterima' ? 'status-diterima' : 
                                    ($item->status == 'Pending' ? 'status-pending' : 'status-ditolak') }}">
                                    
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-primary">
                                            <b>{{ $item->instansi_id ? $item->instansi->judul : 'Lembaga tidak tersedia' }}</b>
                                            @if($item->jurusan_id)
                                                <span class="badge badge-pill badge-light text-info ml-2">
                                                    <i class="fas fa-graduation-cap mr-1"></i>
                                                    {{ $item->jurusan->judul }}
                                                </span>
                                            @endif
                                        </div>
                                        <span class="badge-modern 
                                            {{ $item->status == 'Diterima' ? 'bg-success text-white' : 
                                            ($item->status == 'Pending' ? 'bg-warning text-dark' : 'bg-secondary text-white') }}">
                                            @if($item->status == 'Diterima')
                                                <i class="fas fa-check-circle"></i>
                                            @elseif($item->status == 'Pending')
                                                <i class="fas fa-hourglass-half"></i>
                                            @else
                                                <i class="fas fa-times-circle"></i>
                                            @endif
                                            {{ $item->status }}
                                        </span>
                                    </div>

                                    <div class="mt-2">
                                        <a href="{{ route('form.pendaftaran', [
                                                'instansi_id' => $item->instansi_id,
                                                'nik' => $item->biodata?->nik,
                                                'tahun_ajaran_id' => $item->tahun_ajaran_id,
                                                'redirectUrl' => route('resume.santri', [
                                                    'userId' => $userId,
                                                ])
                                            ]) }}"
                                            class="btn btn-modern btn-outline-info btn-sm">
                                            {{ $item->instansi_id ? $item->no_daftar : 'Nomor pendaftaran tidak tersedia' }}
                                        </a>
                                    </div>
                                </li>
                                @endforeach 
                            </ul>
                        @else
                            @if ($userType == 'user')
                                {{-- <p class="text-center">Pendaftaran belum tersedia</p> --}}
                                <div class="alert alert-danger-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/error.png') }}" alt="Error" class="mr-2" width="20" height="20">
                                        <span>Data pendaftaran belum tersedia.</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @else
                                <div class="alert alert-success-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center" role="alert">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('icon/success.png') }}" alt="Success" class="mr-2" width="20" height="20">
                                        <span>{{ $instansiName }}</span>
                                    </div>
                                    <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-8 col-lg-9" id="accordion">
                <div class="card card-info card-outline card-modern">
                    <a class="d-block w-100" data-toggle="collapse" href="#collapseBiodata">
                        <div class="card-header header-biodata">
                            <h4 class="card-title w-100 d-flex justify-content-between align-items-center">
                                <span class="header-icon-text">
                                    <img src="{{ asset('icon/biodata.png') }}" 
                                        alt="Biodata" 
                                        width="18" height="18" 
                                        class="mr-2">
                                    <span class="text-info font-weight-bold">Biodata</span>
                                </span>
                                <!-- Badge status modern pastel -->
                                @if($biodata)
                                    <span class="badge-modern text-success" style="background-color:#b2f5ea; color:#0c5460;">
                                        Lengkap
                                    </span>
                                @else
                                    <span class="badge-modern text-danger" style="background-color:#f8d7da; color:#721c24;">
                                        Belum Lengkap
                                    </span>
                                @endif
                            </h4>
                            <div class="text-muted mt-1 ml-4 small">
                                Informasi mengenai data diri calon santri
                            </div>
                        </div>
                    </a>
                    <div id="collapseBiodata" class="collapse {{ request('open') === 'biodata' ? 'show' : '' }}" data-parent="#accordion">
                        <div class="card-body">
                            @if($biodata)
                                <table class="table table-sm table-borderless table-resume">
                                    <tbody>
                                        <tr>
                                            <td class="text-muted">Nama Lengkap</td>
                                            <td>: <span class="font-weight-bold ml-2">{{ $biodata->name }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Email</td>
                                            <td>: <span class="ml-2">{{ $biodata->email }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Telepon / WA</td>
                                            <td>: <span class="ml-2">{{ $biodata->phone }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Tempat Tgl Lahir</td>
                                            <td>: <span class="ml-2">{{ $biodata->tempat_lahir }}, {{ \Carbon\Carbon::parse($biodata->tanggal_lahir)->locale('id')->translatedFormat('d F Y') }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Jenis Kelamin</td>
                                            <td>: <span class="ml-2">{{ $biodata->jenis_kelamin }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">NIK</td>
                                            <td>: <span class="ml-2">{{ $biodata->nik }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Alamat</td>
                                            <td>: <span class="ml-2">
                                                {{ $biodata->alamat }} 
                                                RT {{ $biodata->rt }} RW {{ $biodata->rw }},
                                                {{ $biodata->village->name }} 
                                                {{ $biodata->district->name }} 
                                                {{ $biodata->regency->name }} 
                                                {{ $biodata->province->name }} 
                                                {{ $biodata->kode_pos }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Keadaan Calon Santri</td>
                                            <td>: <span class="ml-2">{{ $biodata->keadaan_calonsantri }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Anak Ke</td>
                                            <td>: <span class="ml-2">{{ $biodata->anak_ke }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Saudara Kandung</td>
                                            <td>: <span class="ml-2">{{ $biodata->kandung }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Saudara Tiri</td>
                                            <td>: <span class="ml-2">{{ $biodata->tiri }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('form.biodata-edit', ['userId' => $userId,'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'biodata'])]) }}">
                                        <i class="fas fa-edit"></i> {{ $biodata ? 'Edit' : 'Tambah' }} Biodata
                                    </a>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    {{ __('Belum ada data yang tersedia.') }}
                                    <div class="mt-3">
                                        @if ($userType == 'user')
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('form.biodata-edit', ['userId' => $userId,'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'biodata'])]) }}">
                                                <i class="fas fa-edit"></i> {{ $biodata ? 'Edit' : 'Tambah' }} Biodata
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card card-success card-outline card-modern">
                    <a class="d-block w-100" data-toggle="collapse" href="#collapseAcademic">
                        <div class="card-header header-akademik">
                            <h4 class="card-title w-100 d-flex justify-content-between align-items-center">
                                <span class="header-icon-text">
                                    <img src="{{ asset('icon/academic.png') }}" 
                                        alt="Akademik" 
                                        width="18" height="18" 
                                        class="mr-2">
                                    <span class="text-info font-weight-bold">Akademik</span>
                                </span>
                                <!-- Badge status modern pastel -->
                                @if($akademik)
                                    <span class="badge-modern text-success" style="background-color:#b2f5ea; color:#0c5460;">
                                        Lengkap
                                    </span>
                                @else
                                    <span class="badge-modern text-danger" style="background-color:#f8d7da; color:#721c24;">
                                        Belum Lengkap
                                    </span>
                                @endif
                            </h4>
                            <div class="text-muted mt-1 ml-4 small">
                                Informasi mengenai data akademik calon santri
                            </div>
                        </div>
                    </a>
                    <div id="collapseAcademic" class="collapse {{ request('open') === 'academic' ? 'show' : '' }}" data-parent="#accordion">
                        <div class="card-body">
                            @if($akademik)
                                <table class="table table-sm table-borderless table-resume">
                                    <tbody>
                                        <tr>
                                            <td class="text-muted">NISN</td>
                                            <td>: <span class="ml-2">{{ $akademik->nisn }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Sekolah Asal</td>
                                            <td>: <span class="ml-2">{{ $akademik->sekolah_asal }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nama Sekolah Asal</td>
                                            <td>: <span class="ml-2">{{ $akademik->nama_sekolah_asal }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Alamat Sekolah Asal</td>
                                            <td>: <span class="ml-2">{{ $akademik->alamat_sekolah_asal }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">SKHUN</td>
                                            <td>: <span class="ml-2">{{ $akademik->skhun }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Tahun Lulus</td>
                                            <td>: <span class="ml-2">{{ $akademik->tahun_lulus }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Cabang Lomba</td>
                                            <td>: <span class="ml-2">{{ $akademik->cabang_lomba }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Peringkat Lomba</td>
                                            <td>: <span class="ml-2">{{ $akademik->peringkat_lomba }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Tahun Lomba</td>
                                            <td>: <span class="ml-2">{{ $akademik->tahun_lomba }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('form.akademik-edit', ['userId' => $userId,'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'academic'])]) }}">
                                        <i class="fas fa-edit"></i> {{ $akademik ? 'Edit' : 'Tambah' }} Akademik
                                    </a>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    {{ __('Belum ada data yang tersedia.') }}
                                    <div class="mt-3">
                                        @if ($userType == 'user')
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('form.akademik-edit', ['userId' => $userId,'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'academic'])]) }}">
                                                <i class="fas fa-edit"></i> {{ $akademik ? 'Edit' : 'Tambah' }} Akademik
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card card-warning card-outline card-modern">
                    <a class="d-block w-100" data-toggle="collapse" href="#collapseParent">
                        <div class="card-header header-orangtua">
                            <h4 class="card-title w-100 d-flex justify-content-between align-items-center">
                                <span class="header-icon-text">
                                    <img src="{{ asset('icon/parent.png') }}" 
                                        alt="Orang Tua" 
                                        width="18" height="18" 
                                        class="mr-2">
                                    <span class="text-info font-weight-bold">Orang Tua</span>
                                </span>
                                <!-- Badge status modern pastel -->
                                @if($orangTua)
                                    <span class="badge-modern text-success" style="background-color:#b2f5ea; color:#0c5460;">
                                        Lengkap
                                    </span>
                                @else
                                    <span class="badge-modern text-danger" style="background-color:#f8d7da; color:#721c24;">
                                        Belum Lengkap
                                    </span>
                                @endif
                            </h4>
                            <div class="text-muted mt-1 ml-4 small">
                                Informasi mengenai data orang tua calon santri
                            </div>
                        </div>
                    </a>
                    <div id="collapseParent" class="collapse {{ request('open') === 'parent' ? 'show' : '' }}" data-parent="#accordion">
                        <div class="card-body">
                            @if($orangTua)
                                <table class="table table-sm table-borderless table-resume">
                                    <tbody>
                                        <tr>
                                            <td class="text-muted">Nomor Kartu Keluarga</td>
                                            <td>: <span class="ml-2">{{ $orangTua->nomor_kk }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nama Ayah</td>
                                            <td>: <span class="ml-2">{{ $orangTua->nama_ayah }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nama Ibu</td>
                                            <td>: <span class="ml-2">{{ $orangTua->nama_ibu }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nik Ayah</td>
                                            <td>: <span class="ml-2">{{ $orangTua->nik_ayah }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nik Ibu</td>
                                            <td>: <span class="ml-2">{{ $orangTua->nik_ibu }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Pendidikan Ayah</td>
                                            <td>: <span class="ml-2">{{ $orangTua->pendidikan_ayah }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Pendidikan Ibu</td>
                                            <td>: <span class="ml-2">{{ $orangTua->pendidikan_ibu }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Pekerjaan Ayah</td>
                                            <td>: <span class="ml-2">{{ $orangTua->pekerjaan_ayah }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Pekerjaan Ibu</td>
                                            <td>: <span class="ml-2">{{ $orangTua->pekerjaan_ibu }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">NO HP/WA Ayah</td>
                                            <td>: <span class="ml-2">{{ $orangTua->phone_ayah }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">NO HP/WA Ibu</td>
                                            <td>: <span class="ml-2">{{ $orangTua->phone_ibu }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Alamat</td>
                                            <td>: <span class="ml-2">
                                                {{ $orangTua->alamat }} 
                                                RT {{ $orangTua->rt }} RW {{ $orangTua->rw }},
                                                {{ $orangTua->village->name }} 
                                                {{ $orangTua->district->name }} 
                                                {{ $orangTua->regency->name }} 
                                                {{ $orangTua->province->name }} 
                                                {{ $orangTua->kode_pos }}</span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Penghasilan</td>
                                            <td>: <span class="ml-2">{{ $orangTua->penghasilan }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nomor KKS/KPS</td>
                                            <td>: <span class="ml-2">{{ $orangTua->kks }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nomor PKH</td>
                                            <td>: <span class="ml-2">{{ $orangTua->pkh }}</span></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Nomor KIP</td>
                                            <td>: <span class="ml-2">{{ $orangTua->kip }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="mt-3">
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('form.orang-tua-edit', ['userId' => $userId,'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'parent'])]) }}">
                                        <i class="fas fa-edit"></i> {{ $orangTua ? 'Edit' : 'Tambah' }} Orang Tua
                                    </a>
                                </div>
                            @else
                                <div class="text-center text-muted">
                                    {{ __('Belum ada data yang tersedia.') }}
                                    <div class="mt-3">
                                        @if ($userType == 'user')
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('form.orang-tua-edit', ['userId' => $userId,'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'parent'])]) }}">
                                                <i class="fas fa-edit"></i> {{ $orangTua ? 'Edit' : 'Tambah' }} Orang Tua
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card card-danger card-outline card-modern">
                    <a class="d-block w-100" data-toggle="collapse" href="#collapseDocument">
                        <div class="card-header header-dokumen">
                            <h4 class="card-title w-100 d-flex justify-content-between align-items-center">
                                <span class="header-icon-text">
                                    <img src="{{ asset('icon/document.png') }}" 
                                        alt="Dokumen" 
                                        width="18" height="18" 
                                        class="mr-2">
                                    <span class="text-info font-weight-bold">Dokumen</span>
                                </span>
                            </h4>
                            <div class="text-muted mt-1 ml-4 small">
                                Dokumen yang diunggah
                            </div>
                        </div>
                    </a>
                    <div id="collapseDocument" class="collapse {{ request('open') === 'document' ? 'show' : '' }}" data-parent="#accordion">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-2 font-weight-bold text-info">Dokumen Umum</div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless w-100">
                                            <tbody>
                                                @foreach($documentStatuses as $index => $status) 
                                                    <tr> 
                                                        <td>
                                                            @if($status['file_path']) 
                                                                <a href="#"
                                                                    data-toggle="modal"
                                                                    data-target="#documentModal"
                                                                    data-filepath="{{ asset('storage/documents/' . $status['file_path']) }}"
                                                                    data-filename="{{ basename($status['file_path']) }}"
                                                                    data-filetype="{{ pathinfo($status['file_path'], PATHINFO_EXTENSION) }}" class="resume-item-link text-success">
                                                                    <i class="fas fa-eye mt-1"></i>
                                                                    <span>{{ $status['document']->name }}</span>
                                                                </a>
                                                            @else
                                                                <span class="text-danger resume-item-link"><i class="fas fa-times-circle mt-1"></i><span>{{ $status['document']->name }}</span></span>
                                                            @endif
                                                        </td>
                                                        <td class="text-right" style="width: 32px;">
                                                            @if($status['status'] == 'Lengkap')
                                                                <img src="{{ asset('icon/success.png') }}" alt="Dokumen" width="18" height="18">
                                                            @else
                                                                <img src="{{ asset('icon/error.png') }}" alt="Dokumen" width="18" height="18">
                                                            @endif
                                                        </td>
                                                    </tr> 
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @if($documentStatuses)
                                            <div class="mt-3">
                                                <a class="btn btn-sm btn-outline-primary" 
                                                    href="{{ route('form.document-upload-edit', [
                                                        'userId' => $userId,
                                                        'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'document'])]) }}">
                                                    <i class="fas fa-edit"></i> {{ __('Edit Dokumen Umum') }}
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-3 mt-md-0 instansi-col">
                                    @foreach($documentStatusesByInstansi as $instansiId => $documents)
                                        @if(count($documents) > 0) {{-- hanya tampilkan kalau ada dokumen --}}
                                            <div class="mb-2 font-weight-bold text-info">{{ \App\Models\Instansi::find($instansiId)?->name ?? 'Lembaga' }}</div>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-borderless w-100">
                                                    <tbody>
                                                        @foreach($documents as $index => $document)
                                                            <tr>
                                                                <td>
                                                                    @if($document['file_path']) 
                                                                        <a href="#"
                                                                            data-toggle="modal"
                                                                            data-target="#documentModal"
                                                                            data-filepath="{{ asset('storage/documents/' . $document['file_path']) }}"
                                                                            data-filename="{{ basename($document['file_path']) }}"
                                                                            data-filetype="{{ pathinfo($document['file_path'], PATHINFO_EXTENSION) }}" 
                                                                            class="resume-item-link text-info">
                                                                            <i class="fas fa-eye mt-1"></i>
                                                                            <span>{{ $document['document']->name }}</span>
                                                                        </a>
                                                                    @else
                                                                        <span class="text-danger resume-item-link"><i class="fas fa-times-circle mt-1"></i><span>{{ $document['document']->name }}</span></span>
                                                                    @endif
                                                                </td>
                                                                <td class="text-right" style="width: 32px;">
                                                                    @if($document['status'] == 'Lengkap')
                                                                        <img src="{{ asset('icon/success.png') }}" alt="Dokumen" width="18" height="18">
                                                                    @else
                                                                        <img src="{{ asset('icon/error.png') }}" alt="Dokumen" width="18" height="18">
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                <a class="btn btn-sm btn-outline-primary"
                                                    href="{{ route('form.pendaftaran', [
                                                        'instansi_id' => $instansiId,
                                                        'nik' => $resumeUser?->biodata?->nik ?? $biodata?->nik,
                                                        'tahun_ajaran_id' => $tahunAjaranId,
                                                        'redirectUrl' => route('resume.santri', [
                                                            'userId' => $userId,
                                                            'open' => 'document'
                                                        ])
                                                    ]) }}">
                                                    <i class="fas fa-edit"></i> {{ __('Edit Dokumen') }}
                                                </a>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card card-secondary card-outline card-modern">
                    <a class="d-block w-100" data-toggle="collapse" href="#collapsePayment">
                        <div class="card-header header-pembayaran">
                            <h4 class="card-title w-100">
                                <span class="header-icon-text">
                                    <img src="{{ asset('icon/payment.png') }}" 
                                        alt="Pembayaran" 
                                        width="18" height="18" 
                                        class="mr-2">
                                    <span class="text-info font-weight-bold">Pembayaran</span>
                                </span>
                                <div class="text-muted mt-1 ml-4 small">
                                    Bukti pembayaran yang diunggah
                                </div>
                            </h4>
                        </div>
                    </a>
                    <div id="collapsePayment" class="collapse {{ request('open') === 'payment' ? 'show' : '' }}" data-parent="#accordion">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="mb-2 font-weight-bold text-info">Pembayaran Umum</div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-borderless w-100">
                                            <tbody>
                                                @foreach($paymentStatuses as $index => $status) 
                                                    <tr> 
                                                        <td>
                                                            @if($status['file_path']) 
                                                                <a href="#"
                                                                    data-toggle="modal"
                                                                    data-target="#documentModal"
                                                                    data-filepath="{{ asset('storage/payments/' . $status['file_path']) }}"
                                                                    data-filename="{{ basename($status['file_path']) }}"
                                                                    data-filetype="{{ pathinfo($status['file_path'], PATHINFO_EXTENSION) }}" class="resume-item-link text-success">
                                                                    <i class="fas fa-eye mt-1"></i>
                                                                    <span>{{ $status['payment']->name }}</span>
                                                                </a>
                                                            @else
                                                                <span class="text-danger resume-item-link"><i class="fas fa-times-circle mt-1"></i><span>{{ $status['payment']->name }}</span></span>
                                                            @endif
                                                        </td>
                                                        <td class="text-right" style="width: 32px;">
                                                            @if($status['status'] == 'Lengkap')
                                                                <img src="{{ asset('icon/success.png') }}" alt="Pembayaran" width="18" height="18">
                                                            @else
                                                                <img src="{{ asset('icon/error.png') }}" alt="Pembayaran" width="18" height="18">
                                                            @endif
                                                        </td>
                                                    </tr> 
                                                @endforeach
                                            </tbody>
                                        </table>
                                        @if($paymentStatuses)
                                            <div class="mt-3">
                                                <a class="btn btn-sm btn-outline-primary" 
                                                    href="{{ route('form.payment-upload-edit', [
                                                        'userId' => $userId,
                                                        'redirectUrl' => route('resume.santri', ['userId' => $userId, 'open' => 'payment'])]) }}">
                                                    <i class="fas fa-edit"></i> {{ __('Edit Pembayaran Umum') }}
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-sm-6 mt-3 mt-md-0 instansi-col">
                                    @foreach($paymentStatusesByInstansi as $instansiId => $payments)
                                        @if(count($payments) > 0) {{-- hanya tampilkan kalau ada pembayaran --}}
                                            <div class="mb-2 font-weight-bold text-info">{{ \App\Models\Instansi::find($instansiId)?->name ?? 'Lembaga' }}</div>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-borderless w-100">
                                                    <tbody>
                                                        @foreach($payments as $index => $payment)
                                                            <tr>
                                                                <td>
                                                                    @if($payment['file_path']) 
                                                                        <a href="#"
                                                                            data-toggle="modal"
                                                                            data-target="#documentModal"
                                                                            data-filepath="{{ asset('storage/payments/' . $payment['file_path']) }}"
                                                                            data-filename="{{ basename($payment['file_path']) }}"
                                                                            data-filetype="{{ pathinfo($payment['file_path'], PATHINFO_EXTENSION) }}" 
                                                                            class="resume-item-link text-info">
                                                                            <i class="fas fa-eye mt-1"></i>
                                                                            <span>{{ $payment['payment']->name }}</span>
                                                                        </a>
                                                                    @else
                                                                        <span class="text-danger resume-item-link"><i class="fas fa-times-circle mt-1"></i><span>{{ $payment['payment']->name }}</span></span>
                                                                    @endif
                                                                </td>
                                                                <td class="text-right" style="width: 32px;">
                                                                    @if($payment['status'] == 'Lengkap')
                                                                        <img src="{{ asset('icon/success.png') }}" alt="Pembayaran" width="18" height="18">
                                                                    @else
                                                                        <img src="{{ asset('icon/error.png') }}" alt="Pembayaran" width="18" height="18">
                                                                    @endif
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                                <a class="btn btn-sm btn-outline-primary"
                                                    href="{{ route('form.pendaftaran', [
                                                        'instansi_id' => $instansiId,
                                                        'nik' => $resumeUser?->biodata?->nik ?? $biodata?->nik,
                                                        'tahun_ajaran_id' => $tahunAjaranId,
                                                        'redirectUrl' => route('resume.santri', [
                                                            'userId' => $userId,
                                                            'open' => 'payment'
                                                        ])
                                                    ]) }}">
                                                    <i class="fas fa-edit"></i> {{ __('Edit Pembayaran') }}
                                                </a>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal -->
    <div class="modal fade" id="documentModal" tabindex="-1" role="dialog" aria-labelledby="documentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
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
                    <div>
                    <a id="downloadButton" href="" download class="btn btn-sm btn-success">
                        <i class="fas fa-download mr-1"></i> Download
                    </a>
                    <a id="openNewTabButton" href="" target="_blank" class="btn btn-sm btn-info" style="display:none;">
                        <i class="fas fa-external-link-alt mr-1"></i> Buka di Tab Baru
                    </a>
                    </div>
                    <button type="button" class="btn btn-sm btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i> Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    
</section>