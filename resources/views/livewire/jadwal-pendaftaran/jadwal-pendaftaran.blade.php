<x-slot name="title">
    {{ __('Jadwal Pendaftaran') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"digunakan untuk menampilkan informasi jadwal pendaftaran "</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Jadwal Pendaftaran') }}
</x-slot>

<section class="content py-4">
    <div class="container-fluid">

        <!-- Tombol Tambah -->
        {{-- <div class="mb-3 text-right">
            <button class="btn btn-success" data-toggle="modal" data-target="#jadwalModal">
                <i class="fa fa-plus mr-2"></i> Tambah Jadwal
            </button>
        </div> --}}

        <!-- Modal Form -->
        <div class="modal fade" id="jadwalModal" tabindex="-1" role="dialog" aria-labelledby="jadwalModalLabel" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content shadow">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="jadwalModalLabel">
                            <i class="fa fa-calendar-plus mr-2"></i> Form Jadwal Pendaftaran
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <form wire:submit.prevent="save">
                        <div class="modal-body">
                            <div class="form-row">
                                <!-- Gelombang -->
                                <div class="form-group col-md-6">
                                    <label class="font-weight-bold">Gelombang</label>
                                    <input type="text" wire:model="gelombang" class="form-control" placeholder="Contoh: Gelombang I">
                                    @error('gelombang') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Tanggal Mulai -->
                                <div class="form-group col-md-3">
                                    <label class="font-weight-bold">Tanggal Mulai</label>
                                    <input type="date" wire:model="tanggal_mulai" class="form-control">
                                    @error('tanggal_mulai') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Tanggal Selesai -->
                                <div class="form-group col-md-3">
                                    <label class="font-weight-bold">Tanggal Selesai</label>
                                    <input type="date" wire:model="tanggal_selesai" class="form-control">
                                    @error('tanggal_selesai') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Mode -->
                                <div class="form-group col-md-4">
                                    <label class="font-weight-bold">Mode</label>
                                    <select wire:model="mode" class="form-control">
                                        <option value="online">Online</option>
                                        <option value="offline">Offline</option>
                                        <option value="online/offline">Online / Offline</option>
                                    </select>
                                    @error('mode') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Status -->
                                <div class="form-group col-md-4">
                                    <label class="font-weight-bold">Status</label>
                                    <select wire:model="status" class="form-control">
                                        <option value="aktif">Aktif</option>
                                        <option value="selesai">Selesai</option>
                                        <option value="belum_dibuka">Belum Dibuka</option>
                                    </select>
                                    @error('status') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <!-- Catatan -->
                                <div class="form-group col-md-4">
                                    <label class="font-weight-bold">Catatan</label>
                                    <textarea wire:model="catatan" class="form-control" rows="2" placeholder="Catatan tambahan..."></textarea>
                                    @error('catatan') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-success" wire:loading.attr="disabled">
                                <span wire:loading.remove>Simpan</span>
                                <span wire:loading>
                                    <i class="fa fa-spinner fa-spin mr-2"></i> Proses...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Konfirmasi Hapus -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" role="dialog" aria-labelledby="confirmDeleteLabel" aria-hidden="true" wire:ignore.self>
            <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
                <div class="modal-content shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title" id="confirmDeleteLabel">
                            <i class="fa fa-exclamation-triangle mr-2"></i> Konfirmasi Hapus
                        </h5>
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <p>Apakah Anda yakin ingin menghapus jadwal <strong>{{ $gelombang }}</strong>?</p>
                        <small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" wire:click="confirmDelete">Ya, Hapus</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Jadwal -->
        <div class="card card-primary card-outline shadow">
            <div class="card-header">
                <h5 class="card-title"><i class="fa fa-list mr-2"></i> Jadwal Pendaftaran</h5>
                <div class="card-tools">
                    <button class="btn btn-success" data-toggle="modal" data-target="#jadwalModal">
                        <i class="fa fa-plus mr-2"></i> Tambah Jadwal
                    </button>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover table-bordered">
                    <thead class="thead-light">
                        <tr>
                            <th>Gelombang</th>
                            <th>Periode</th>
                            <th>Mode</th>
                            <th>Status</th>
                            <th>Catatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwals as $jadwal)
                            <tr>
                                <td class="font-weight-bold">{{ $jadwal->gelombang }}</td>
                                <td>{{ $jadwal->tanggal_mulai->format('d M Y') }} <span class="text-muted">s/d</span> {{ $jadwal->tanggal_selesai->format('d M Y') }}</td>
                                <td><span class="badge badge-primary">{{ $jadwal->mode }}</span></td>
                                <td>
                                    <span class="badge 
                                        @if($jadwal->status === 'aktif') badge-success 
                                        @elseif($jadwal->status === 'selesai') badge-secondary 
                                        @else badge-warning @endif">
                                        {{ Str::of($jadwal->status)->replace('_',' ')->title() }}
                                    </span>
                                </td>
                                <td>{{ $jadwal->catatan }}</td>
                                <td class="text-center">
                                    <button wire:click="edit({{ $jadwal->id }})" class="btn btn-sm btn-warning mr-1" data-toggle="modal" data-target="#jadwalModal">
                                        <i class="fa fa-edit"></i>
                                    </button>
                                    <button wire:click="$set('editId', {{ $jadwal->id }}); $set('gelombang', '{{ $jadwal->gelombang }}')" 
                                            class="btn btn-sm btn-danger" data-toggle="modal" data-target="#confirmDeleteModal">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada jadwal pendaftaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        Livewire.on('hide-modal', (data) => {
            const modalId = '#' + data.modal;
            $(modalId).modal('hide');
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open');
        });
    });

    // Reset Form
    document.addEventListener('DOMContentLoaded', function () {
        [
            'jadwalModal'
        ].forEach(function(modalId) {
            $('#' + modalId).on('hidden.bs.modal', function () {
                // Ambil ID komponen Portal dari DOM
                let compId = document.querySelector('section.content[wire\\:id]').getAttribute('wire:id');
                Livewire.find(compId).call('resetForm', modalId);
            });
        });
    });
</script>