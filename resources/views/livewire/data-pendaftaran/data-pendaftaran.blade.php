<x-slot name="title">
    {{ __('Data Pendaftaran') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Data Pendaftaran') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <div class="row align-items-center">
                    <!-- Filters -->
                    <div class="col-12 col-sm-6 col-md-3 mb-2 mb-md-0">
                        <select wire:model.live="tahunAjaranId" class="form-control form-control-sm">
                            <option value="">Semua Tahun Ajaran</option>
                            @foreach($tahunAjarans as $tahunAjaran)
                                <option value="{{ $tahunAjaran->id }}">{{ $tahunAjaran->name }}{{ $tahunAjaran->status ? ' (Aktif)' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    @if(Auth::user()->type == 'adminSystem')
                    <div class="col-12 col-sm-6 col-md-4 mb-2 mb-md-0">
                        <select wire:model.live="instansiId" class="form-control form-control-sm">
                            <option value="">Semua Lembaga</option>
                            @foreach($instansis as $instansi)
                                <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <div class="col-12 col-md-5 text-md-right">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm dropdown-toggle d-flex align-items-center btn-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <img src="{{ asset('icon/download-cloud.png') }}" alt="Download" width="18" height="18" class="mr-2">
                                <span class="text-info">Download Data Pendaftaran</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-right">
                                <a class="dropdown-item badge-hover d-flex align-items-center" href="#" wire:click.prevent="pendaftaranExcel">
                                    <img src="{{ asset('icon/xlsx.png') }}" alt="Excel" width="16" height="16" class="mr-2">
                                    Excel
                                </a>
                                <a class="dropdown-item badge-hover d-flex align-items-center" href="#" wire:click.prevent="pendaftaranPdf">
                                    <img src="{{ asset('icon/pdf.png') }}" alt="PDF" width="16" height="16" class="mr-2">
                                    PDF
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center mb-3" role="alert">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('icon/error.png') }}" alt="Error" class="mr-2" width="20" height="20">
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if (session()->has('success'))
                    <div class="alert alert-success-modern alert-dismissible fade show rounded shadow-sm d-flex justify-content-between align-items-center mb-3" role="alert">
                        <div class="d-flex align-items-center">
                            <img src="{{ asset('icon/success.png') }}" alt="Success" class="mr-2" width="20" height="20">
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" class="close ml-2" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3" style="gap: 8px;">
                    <div>
                        <select wire:model.live='perPage' class="form-control form-control-sm">
                            <option value="5">5</option>
                            <option value="10">10</option>
                            <option value="20">20</option>
                            <option value="50">50</option>
                            <option value="100">100</option>
                        </select>
                    </div>
                    <div style="min-width: 200px; flex: 0 1 280px;">
                        <input wire:model.live.debounce.300ms="search" type="search" placeholder="Cari no daftar / nama santri..." class="form-control form-control-sm">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-condensed table-bordered table-sm table-hover">
                        <thead>
                            <tr>
                                <th class="text-nowrap" wire:click="setSortFunctionality('id')">NO.
                                    <span>
                                        @if($sortByColumn === 'user_id')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                @if(Auth::user()->type == 'adminSystem')
                                    <th class="text-nowrap" wire:click="setSortFunctionality('instansi_id')">LEMBAGA
                                        <span>
                                            @if($sortByColumn === 'instansi_id')
                                                @if($sortDirection === 'ASC')
                                                    ↑
                                                @else
                                                    ↓
                                                @endif
                                            @else
                                                ↑
                                            @endif
                                        </span>
                                    </th>
                                @endif
                                <th class="text-nowrap" wire:click="setSortFunctionality('no_daftar')">NO PENDAFTARAN
                                    <span>
                                        @if($sortByColumn === 'no_daftar')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('user_id')">NAMA SANTRI
                                    <span>
                                        @if($sortByColumn === 'user_id')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('user_id')">SEKOLAH ASAL
                                    <span>
                                        @if($sortByColumn === 'user_id')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('document')">DOKUMEN
                                    <span>
                                        @if($sortByColumn === 'document')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('payment')">PEMBAYARAN
                                    <span>
                                        @if($sortByColumn === 'payment')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('daftar_ulang')">BERKAS
                                    <span>
                                        @if($sortByColumn === 'daftar_ulang')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('status')">STATUS
                                    <span>
                                        @if($sortByColumn === 'status')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap" wire:click="setSortFunctionality('catatan')">CATATAN
                                    <span>
                                        @if($sortByColumn === 'catatan')
                                            @if($sortDirection === 'ASC')
                                                ↑
                                            @else
                                                ↓
                                            @endif
                                        @else
                                            ↑
                                        @endif
                                    </span>
                                </th>
                                <th class="text-nowrap">PILIHAN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftarans as $index => $pendaftaran)
                                <tr>
                                    <td>{{ ($pendaftarans->currentPage() - 1) * $pendaftarans->perPage() + $index + 1 }}.</td>
                                    @if(Auth::user()->type == 'adminSystem')
                                        <td>{{ $pendaftaran->instansi ? $pendaftaran->instansi->judul : '-' }}</td>
                                    @endif
                                    <td>{{ $pendaftaran->no_daftar }}</td>
                                    <td>
                                        <a href="{{ route('resume.santri', ['userId' => $pendaftaran->user_id]) }}" class="btn btn-xs btn-icon text-primary text-left">
                                            {{ $pendaftaran->biodata ? $pendaftaran->biodata->name : '-' }}
                                        </a>
                                    </td>
                                    <td>{{ $pendaftaran->akademik ? $pendaftaran->akademik->nama_sekolah_asal : '-' }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <select title="Status Document" wire:model.live="document.{{ $pendaftaran->id }}" class="form-control form-control-sm mr-2" style="min-width: 135px;">
                                                <option value="">Pilih Status</option>
                                                <option value="Lengkap" {{ $pendaftaran->document == 'Lengkap' ? 'selected' : '' }}>Lengkap</option>
                                                <option value="Belum Lengkap" {{ $pendaftaran->document == 'Belum Lengkap' ? 'selected' : '' }}>Belum Lengkap</option>
                                            </select>

                                            <a href="{{ route('download.documents', ['pendaftaranId' => $pendaftaran->id]) }}" title="Download Dokumen {{ $pendaftaran->biodata ? $pendaftaran->biodata->name : '-' }}" class="btn-icon">
                                                <img src="{{ asset('icon/download-folder.png') }}" 
                                                    alt="Download" 
                                                    width="20" height="20">
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <select title="Status Pembayaran" wire:model.live="payment.{{ $pendaftaran->id }}" class="form-control form-control-sm mr-2" style="min-width: 150px;">
                                                <option value="">Pilih Status</option>
                                                <option value="Terverifikasi" {{ $pendaftaran->payment == 'Terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                                                <option value="Belum Terverifikasi" {{ $pendaftaran->payment == 'Belum Terverifikasi' ? 'selected' : '' }}>Belum Terverifikasi</option>
                                            </select>
                                            <a href="{{ route('download.payments', ['pendaftaranId' => $pendaftaran->id]) }}" title="Download Pembayaran {{ $pendaftaran->biodata ? $pendaftaran->biodata->name : '-' }}" class="btn-icon">
                                                <img src="{{ asset('icon/download-folder.png') }}" 
                                                    alt="Download" 
                                                    width="20" height="20">
                                            </a>
                                        </div>
                                    </td>
                                    <td>
                                        <select title="Status Berkas" wire:model.live="daftarUlang.{{ $pendaftaran->id }}" class="form-control form-control-sm mr-2" style="min-width: 135px;"> 
                                            <option value="">Pilih Status</option>
                                            <option value="Tervalidasi" {{ $pendaftaran->daftar_ulang == 'Tervalidasi' ? 'selected' : '' }}>Tervalidasi</option> 
                                            <option value="Belum Tervalidasi" {{ $pendaftaran->daftar_ulang == 'Belum Tervalidasi' ? 'selected' : '' }}>Belum Tervalidasi</option> 
                                        </select>
                                    </td>
                                    <td>
                                        <select title="Status Pendaftaran" wire:model.live="status.{{ $pendaftaran->id }}" class="form-control form-control-sm mr-2" style="min-width: 80px;"> 
                                            <option value="Pending" {{ $pendaftaran->status == 'Pending' ? 'selected' : '' }}>Pending</option> 
                                            <option value="Diterima" {{ $pendaftaran->status == 'Diterima' ? 'selected' : '' }}>Diterima</option> 
                                        </select>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <a href="#" wire:click.prevent="editCatatan({{ $pendaftaran->id }})" title="Tambah/Edit Catatan" class="btn-icon">
                                                <img src="{{ asset('icon/note.png') }}" 
                                                    alt="Download" 
                                                    width="20" height="20">
                                            </a>
                                            {{ $pendaftaran->catatan }}
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{-- <a href="javascript:void(0)" 
                                            title="Download Formulir" 
                                            wire:click="downloadFormulirPdf({{ $pendaftaran->id }})" 
                                            class="btn-icon mr-2">
                                                <img src="{{ asset('icon/download.png') }}" 
                                                    alt="Download" 
                                                    width="20" height="20">
                                            </a> --}}
                                            <a href="{{ route('download.formulir', $pendaftaran->id) }}" 
                                                title="Download Formulir" 
                                                class="btn-icon mr-2">
                                                    <img src="{{ asset('icon/download.png') }}" alt="Download" width="20" height="20">
                                            </a>

                                            <a href="javascript:void(0)" 
                                            title="Hapus Pendaftaran" 
                                            wire:click="confirmDelete({{ $pendaftaran->id }})" 
                                            class="btn-icon">
                                                <img src="{{ asset('icon/delete.png') }}" 
                                                    alt="Delete" 
                                                    width="20" height="20">
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty 
                                <tr> 
                                    <td colspan="11" class="text-center">Data pendaftaran belum tersedia.</td> 
                                </tr> 
                            @endforelse
                        </tbody>
                    </table>
                    <div class="d-flex justify-content-end mt-2"> 
                        <small>{{ $pendaftarans->links() }} </small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <div wire:ignore.self class="modal fade" id="confirmModal" tabindex="-1" role="dialog" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="confirmModalLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus pendaftaran ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-xs btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-xs btn-danger" wire:click="deletePendaftaran">Hapus</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit Catatan -->
    <div wire:ignore.self class="modal fade" id="catatanModal" tabindex="-1" role="dialog" aria-labelledby="catatanModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="catatanModalLabel">Catatan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <!-- Form Tambah/Edit Catatan -->
                    <form wire:submit.prevent="saveNote">
                        <div class="form-group">
                            <textarea id="catatan" wire:model="catatan" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mengatur pesan error menghilang setelah 5 detik (5000 ms)
        setTimeout(function() {
            let alert = document.querySelector('.alert.alert-danger');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease-out';
                alert.style.opacity = 0;
                setTimeout(function() {
                    alert.remove();
                }, 500); // Menghapus elemen setelah efek transisi selesai
            }
        }, 5000);

        // Listener untuk menampilkan modal konfirmasi 
        window.addEventListener('show-confirm-modal', event => { 
            $('#confirmModal').modal('show'); 
        }); 
        // Listener untuk menyembunyikan modal konfirmasi 
        window.addEventListener('hide-confirm-modal', event => { 
            $('#confirmModal').modal('hide'); 
        });
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        window.addEventListener('show-catatan-modal', event => {
            $('#catatanModal').modal('show');
        });

        window.addEventListener('hide-catatan-modal', event => {
            $('#catatanModal').modal('hide');
        });
    });
</script>
