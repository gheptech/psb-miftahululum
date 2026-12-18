<x-slot name="title">
    {{ __('User') }}
</x-slot>
<x-slot name="breadcrumb">
    {{ __('Data User') }}
</x-slot>

<section class="content">
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title text-bold text-uppercase">{{ __('Data User') }}</h3>
            @if(Auth::user()->type === 'adminSystem')
                <div class="card-tools">
                    <button wire:click="create" class="btn btn-primary btn-sm">Tambah User</button>
                </div>
            @endif
        </div>

        <div class="card-body table-responsive">
            @if(Auth::user()->type === 'adminSystem')
                <div class="row">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <select wire:model.live="selectedUserType" id="userType" class="form-control form-control-sm">
                                <option value="">{{ __('Semua User') }}</option>
                                <option value="User">{{ __('User') }}</option>
                                <option value="adminPsb">{{ __('Admin Psb') }}</option>
                                <option value="adminSystem">{{ __('Admin System') }}</option>
                            </select>
                        </div>
                    </div>
                    @if($selectedUserType && $selectedUserType !== 'adminSystem')
                    <div class="col-sm-4">
                        <div class="form-group">
                            <select wire:model.live="selectedInstansiId" id="instansi" class="form-control form-control-sm">
                                <option value="">{{ __('Pilih Instansi') }}</option>
                                @foreach ($instansis as $instansi)
                                    <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @endif
                </div>
            @endif
            <table class="table table-condensed table-striped table-sm table-hover text-nowrap">
                <thead>
                    <tr>
                        <th>{{ __('No') }}</th>
                        <th>{{ __('Nama') }}</th>
                        <th>{{ __('Email') }}</th>
                        <th>{{ __('Telepon') }}</th>
                        @if(Auth::user()->type === 'adminSystem')
                            <th>{{ __('Tipe User') }}</th>
                            <th>{{ __('Instansi') }}</th>
                        @endif
                        <th>{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>{{ ($users->currentPage() - 1) * $users->perPage() + $index + 1 }}</td>
                            <td>
                                <a href="{{ route('resume.santri', ['userId' => $user->id]) }}">
                                    {{ $user->name }}
                                </a>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            @if(Auth::user()->type === 'adminSystem')
                            <td>{{ $user->type }}</td>
                            <td>{{ $user->instansi->name ?? '-' }}</td>
                            @endif
                            <td>
                                
                                @if($user->name == 'GHEPTECH SOLUSINDO' && $user->type == 'adminSystem')
                                <!-- Tombol akan disembunyikan ketika kedua kondisi terpenuhi -->
                                @else
                                    @if (Auth::user()->type == 'adminPsb' && $user->type == 'adminPsb' && Auth::user()->id != $user->id) 
                                    <a href="{{ route('resume.santri', ['userId' => $user->id]) }}" title="Detail"> <i class="far fa-eye" style="color:#007bff;"></i></a> | 
                                    <a href="#" title="Edit Password" wire:click.prevent="edit({{ $user->id }})"> <i class="fas fa-edit" style="color: #ffc107;"></i></a> |
                                    <a href="#" title="Hapus User" wire:click="confirmDelete({{ $user->id }})"> <i class="fas fa-trash" style="color: #dc3545;"></i></a>
                                    @else 
                                    <a href="{{ route('resume.santri', ['userId' => $user->id]) }}" title="Detail"> <i class="far fa-eye" style="color:#007bff;"></i></a> | 
                                    <a href="#" title="Edit Password" wire:click.prevent="edit({{ $user->id }})"> <i class="fas fa-edit" style="color: #ffc107;"></i></a> |
                                    <a href="#" title="Hapus User" wire:click="confirmDelete({{ $user->id }})"> <i class="fas fa-trash" style="color: #dc3545;"></i></a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ Auth::user()->type === 'adminSystem' ? 7 : 5 }}" class="text-center">{{ __('Tidak ada data untuk ditampilkan.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot> 
                    <tr> 
                        <td colspan="{{ Auth::user()->type === 'adminSystem' ? 7 : 5 }}" class="text-right">
                            <div class="d-flex justify-content-end mt-3"> 
                                <small>{{ $users->links() }} </small>
                            </div> 
                        </td> 
                    </tr> 
                </tfoot>
            </table>
        </div>
    </div>

    <div class="modal @if($isOpen) show @endif" style="display: @if($isOpen) block @else none @endif;" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ $userId ? 'Edit User' : 'Tambah User' }}</h5>
                    <button type="button" class="close" wire:click="closeModal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form wire:submit.prevent="store">
                        <div class="form-group">
                            <input type="text" id="name" class="form-control form-control-sm" wire:model.live="name" placeholder="{{ __('Nama Lengkap') }}">
                            @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <input type="email" id="email" class="form-control form-control-sm" wire:model.live="email" placeholder="{{ __('Email') }}">
                            @error('email') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <input type="text" id="phone" class="form-control form-control-sm" wire:model.live="phone" placeholder="{{ __('Telepon') }}">
                            @error('phone') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="form-group">
                            <input type="password" id="password" class="form-control form-control-sm" wire:model.live="password" placeholder="{{ __('Password') }}">
                            @error('password') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                        </div>
    
                        <!-- Menyesuaikan pilihan tipe pengguna berdasarkan siapa yang mengakses -->
                        @if(Auth::user()->type === 'adminSystem')
                            <div class="form-group">
                                <select id="type" class="form-control form-control-sm" wire:model.live="type">
                                    <option value="">{{ __('Pilih Tipe User') }}</option>
                                    <option value="adminPsb">{{ __('Admin PSB') }}</option>
                                    <option value="adminSystem">{{ __('Admin System') }}</option>
                                    <option value="user">{{ __('User') }}</option>
                                </select>
                                @error('type') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            @if($type === 'adminPsb')
                                <div class="form-group">
                                    <select id="instansi_id" class="form-control form-control-sm" wire:model.live="instansi_id">
                                        <option value="">{{ __('Pilih Instansi') }}</option>
                                        @foreach($instansis as $instansi)
                                            <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('instansi_id') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            @if($type === 'user')
                            <div class="alert alert-info mt-2">
                                {{ __('Type user tidak bisa diberi instansi karena satu user bisa mendaftar di beberapa instansi.') }}
                            </div>
                            @endif

                        @else
                            <input type="hidden" wire:model="type" value="User">
                        @endif
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" wire:click.prevent="store()" class="btn btn-xs btn-primary">Simpan</button>
                    <button type="button" wire:click="closeModal" class="btn btn-xs btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </div>
        </div>
    </div>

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
                    Apakah Anda yakin ingin menghapus akun ini? Semua data dan document terkait akah hilang!
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-xs btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-xs btn-danger" wire:click="delete">Hapus</button>
                </div>
            </div>
        </div>
    </div>
    
</section>

<script>
    window.addEventListener('show-confirm-modal', event => {
        $('#confirmModal').modal('show');
    });

    window.addEventListener('hide-confirm-modal', event => {
        $('#confirmModal').modal('hide');
    });
</script>
