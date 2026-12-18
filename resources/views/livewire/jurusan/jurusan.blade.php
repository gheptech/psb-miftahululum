<x-slot name="title">
    {{ __('Jurusan') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"digunakan oleh santri untuk memilih jurusan"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Jurusan') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-12 col-xl-9">
                <div class="card card-primary card-outline">
                    <form wire:submit.prevent="{{ $updateMode ? 'update' : 'store' }}">
                        <div class="card-header">
                            <h3 class="card-title text-bold text-uppercase mb-2">{{ __('Data Jurusan') }}</h3>
                            @if (Auth::user()->type == 'adminSystem')
                                <div class="w-100 mt-2">
                                    <div class="row">
                                        <div class="col-12 col-md-4 mb-2">
                                            <select class="form-control form-control-sm" id="instansi_id" wire:model.live="instansi_id">
                                                <option value="">{{ __('Pilih Lembaga') }}</option>
                                                @foreach($instansis as $instansi)
                                                    <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('instansi_id') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="col-12 col-md-3 mb-2">
                                            <input type="text" class="form-control form-control-sm" id="judul" wire:model.live="judul" placeholder="{{ __('Kode / Singkatan') }}" required>
                                        </div>
                                        <div class="col-12 col-md-5 mb-2">
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control" id="name" wire:model.live="name" placeholder="{{ __('Nama Jurusan') }}">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-primary">{{ $updateMode ? __('Perbarui') : __('Tambah') }}</button>
                                                    <button type="button" wire:click="resetInputFields" class="btn btn-danger" title="{{ __('Reset Form') }}"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @elseif (Auth::user()->type == 'adminPsb')
                                <div class="w-100 mt-2">
                                    <div class="row">
                                        <div class="col-12 col-md-4 mb-2 mb-md-0">
                                            <input type="text" class="form-control form-control-sm" id="judul" wire:model.live="judul" placeholder="{{ __('Kode / Singkatan') }}" required>
                                        </div>
                                        <div class="col-12 col-md-8">
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control" id="name" wire:model.live="name" placeholder="{{ __('Nama Jurusan') }}">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-primary">{{ $updateMode ? __('Perbarui') : __('Tambah') }}</button>
                                                    <button type="button" wire:click="resetInputFields" class="btn btn-danger" title="{{ __('Reset Form') }}"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </form>
                    <div class="card-body">
                        @if (Auth::user()->type == 'adminSystem')
                            <div class="row mb-3">
                                <div class="col-12 col-sm-6 col-md-4">
                                    <select id="filterInstansi" wire:model.live="filterInstansi" class="form-control form-control-sm">
                                        <option value="">{{ __('Semua Lembaga') }}</option>
                                        @foreach($instansis as $instansi)
                                            <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        @endif
                        <div class="table-responsive">
                            <table class="table table-condensed table-striped table-sm table-hover align-middle">
                                <thead class="text-uppercase">
                                    <tr>
                                        <th style="width: 50px;">{{ __('No') }}</th>
                                        <th>{{ __('Judul') }}</th>
                                        <th>{{ __('Nama Jurusan') }}</th>
                                        @if (Auth::user()->type == 'adminSystem')
                                        <th>{{ __('Lembaga') }}</th>
                                        @endif
                                        <th class="text-nowrap" style="width: 130px;">{{ __('Pilihan') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($jurusans as $index => $jurusan)
                                        <tr>
                                            <td>{{ ($jurusans->currentPage() - 1) * $jurusans->perPage() + $index + 1 }}</td>
                                            <td class="text-nowrap">{{ $jurusan->judul }}</td>
                                            <td>{{ $jurusan->name }}</td>
                                            @if (Auth::user()->type == 'adminSystem')
                                            <td>{{ $jurusan->instansi?->name ?? '-' }}</td>
                                            @endif
                                            <td class="text-nowrap">
                                                <button type="button" wire:click="edit({{ $jurusan->id }})" class="btn btn-warning btn-xs text-white">{{ __('Edit') }}</button>
                                                <button type="button" wire:click="delete({{ $jurusan->id }})" wire:confirm="Yakin ingin menghapus jurusan '{{ $jurusan->name }}'?" class="btn btn-danger btn-xs">{{ __('Hapus') }}</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ Auth::user()->type == 'adminSystem' ? 5 : 4 }}" class="text-center text-muted py-4">
                                                {{ __('Jurusan belum tersedia') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <small>{{ $jurusans->links() }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
