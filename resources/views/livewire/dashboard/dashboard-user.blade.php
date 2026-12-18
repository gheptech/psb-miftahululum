<div>
    <div class="row">
        @foreach ($informasis as $informasi)
        <div class="col-md-12">
            <div class="alert alert-info alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <h5 class="text-uppercase"><i class="icon fa fa-info"></i> {{ $informasi->judul }}</h5>
                {{ $informasi->konten }}
            </div>
        </div>
        @endforeach
        
        <div class="col-md-12">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title text-bold text-uppercase">DATA PENDAFTARAN</h3>
                </div>
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-condensed table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th>DATA</th>
                                    <th style="width: 160px;">STATUS</th>
                                    <th style="width: 160px;">PILIHAN</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-bold">1.</td>
                                    <td><strong>BIODATA CALON SANTRI</strong></td>
                                    <td>
                                        @if ($hasBiodata)
                                            <span class="badge badge-success">Lengkap</span>
                                        @else
                                            <span class="badge badge-danger">Belum Lengkap</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('form.biodata') }}" class="btn btn-xs btn-primary"><i class="fa fa-edit"></i> Data Santri</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">2.</td>
                                    <td><strong>DATA AKADEMIK</strong> <span class="font-italic text-muted d-block d-md-inline">- Lengkapi biodata santri terlebih dahulu untuk mengisi data akademik!</span></td>
                                    <td>
                                        @if ($hasAkademik)
                                            <span class="badge badge-success">Lengkap</span>
                                        @else
                                            <span class="badge badge-danger">Belum Lengkap</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('form.akademik') }}" class="btn btn-xs btn-primary @if(!$hasBiodata) disabled @endif"><i class="fa fa-edit"></i> Data Akademik</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">3.</td>
                                    <td><strong>DATA ORANG TUA</strong> <span class="font-italic text-muted d-block d-md-inline">- Lengkapi biodata santri dan data akademik terlebih dahulu untuk mengisi data orang tua!</span></td>
                                    <td>
                                        @if ($hasOrangTua)
                                            <span class="badge badge-success">Lengkap</span>
                                        @else
                                            <span class="badge badge-danger">Belum Lengkap</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('form.orang-tua') }}" class="btn btn-xs btn-primary @if(!$hasAkademik) disabled @endif"><i class="fa fa-edit"></i> Data Orang Tua</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">4.</td>
                                    <td><strong>DOKUMEN UMUM</strong> <span class="font-italic text-muted d-block d-md-inline">- Lengkapi biodata santri, data akademik dan data orang tua terlebih dahulu untuk upload dokumen!</span></td>
                                    <td>
                                        @if ($statusDocument == 'Lengkap')
                                            <span class="badge badge-success">{{ $statusDocument }}</span>
                                        @else
                                            <span class="badge badge-danger">{{ $statusDocument }}</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('form.document-upload') }}" class="btn btn-xs btn-primary @if(!$hasOrangTua) disabled @endif"><i class="fa fa-upload"></i> Upload</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-bold">5.</td>
                                    <td>
                                        <strong>BUKTI PEMBAYARAN</strong> <span class="font-italic text-muted d-block d-md-inline">- Upload bukti pembayaran saat mendaftar lembaga atau melalui menu RESUME masing-masing lembaga!</span>
                                    </td>
                                    <td>
                                        @if ($statusPayment == 'Lengkap')
                                            <span class="badge badge-success">{{ $statusPayment }}</span>
                                        @elseif (!$hasRegistration && !$hasInstansiPayments)
                                            <span class="badge badge-secondary">Menunggu Pilih Lembaga</span>
                                        @else
                                            <span class="badge badge-danger">{{ $statusPayment }}</span>
                                        @endif
                                    </td>
                                    <td class="text-nowrap">
                                        @if($hasInstansiPayments && $hasOrangTua)
                                            <a href="{{ route('form.payment-upload') }}" class="btn btn-xs btn-primary">
                                                <i class="fa fa-upload"></i> Upload
                                            </a>
                                        @elseif($hasRegistration)
                                            <a href="{{ route('resume.santri', ['userId' => Auth::id(), 'open' => 'payment']) }}" class="btn btn-xs btn-outline-primary">
                                                <i class="fa fa-folder-open"></i> Lihat di Resume
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-center p-3">
                                        <a href="{{ route('pendaftaran') }}" class="btn btn-success btn-block badge-hover @if(!$hasBiodata || !$hasOrangTua || !$hasAkademik) disabled @endif">DAFTAR SEKARANG</a>
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($informasisTambahan as $informasiTambahan)
        <div class="col-md-12">
            <div class="callout callout-warning">
                <h6 class="text-indigo text-uppercase text-bold">{{ $informasiTambahan->judul }}</h6>
                <p class="text-bold">
                    {{ $informasiTambahan->konten }}
                </p>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Modal HTML -->
    @if ($showModal) 
        <div class="modal fade" id="welcomeModal" tabindex="-1" role="dialog" aria-labelledby="welcomeModalLabel" aria-hidden="true"> 
            <div class="modal-dialog modal-dialog-centered" role="document"> 
                <div class="modal-content"> 
                    <div class="modal-header bg-success text-white"> 
                        <h5 class="modal-title" id="welcomeModalLabel">{{ __('Welcome') }}</h5> 
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"> 
                            <span aria-hidden="true">&times;</span> 
                        </button> 
                    </div> 
                    <div class="modal-body text-center"> 
                        <img src="{{ asset('logo.png') }}" class="img-fluid rounded" alt="Welcome Image" style="width: 50%; height:50%;"> 
                        @if (Auth::user()->type === 'user' && Auth::user()->instansi_id == null) 
                        <h4>{{ __('Selamat datang di penerimaan santri baru Miftahul Ulum Jogoloyo') }}</h4> 
                        <p>{{ __('Silahkan lengkapi data pendaftaran santri baru untuk melanjutkan.') }}</p>
                        @else 
                        <h4>{{ __('Selamat datang di penerimaan santri baru') }} {{ Auth::user()->instansi->name ?? 'Lembaga' }}</h4> 
                        @endif 
                    </div> 
                    <div class="modal-footer"> 
                        <button type="button" class="btn btn-success" data-dismiss="modal">{{ __('OK') }}</button> 
                    </div> 
                </div> 
            </div>
        </div>
    @endif
</div>
