<x-slot name="title">
    {{ __('Tahun Ajaran') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"digunakan untuk periode pendaftaran"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Tahun Ajaran') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-primary card-outline">
                    <div class="card-header d-flex flex-column align-items-center">
                        <h3 class="card-title text-bold text-uppercase">{{ __('Form Tambah/edit Tahun Ajaran') }}</h3>
                    </div>
                    <div class="card-body">
                        <form wire:submit.prevent="save">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('TAHUN AJARAN') }}</label>
                                        <input type="text" id="name" wire:model="name" class="form-control form-control-sm" placeholder="{{ __('Tahun Ajaran') }}">
                                        @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="form-group form-check">
                                        <input type="checkbox" id="status" wire:model="status" class="form-check-input">
                                        <label for="status" class="form-check-label">{{ __('Aktif') }}</label>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-xs">{{ __('Simpan') }}</button>
                                    <button type="button" wire:click="resetInputFields" class="btn btn-xs btn-secondary">{{ __('Batal') }}</button>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label for="name">{{ __('TAHUN AJARAN AKTIF') }}</label>
                                        @if($tahunAjaranAktif)
                                            <h4 class="text-primary">{{ $tahunAjaranAktif->name }}</h4>
                                        @else
                                            <p class="text-danger">{{ __('Tidak ada tahun ajaran yang aktif') }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-primary card-outline">
                    <div class="card-header d-flex flex-column align-items-center">
                        <h3 class="card-title text-bold text-uppercase">{{ __('Daftar Tahun Ajaran') }}</h3>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-bordered table-striped table-sm table-hover text-nowrap">
                            <thead class="text-uppercase">
                                <tr>
                                    <th>{{ __('Tahun Ajaran') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Pilihan') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tahunAjarans as $tahunAjaran)
                                    <tr>
                                        <td>{{ $tahunAjaran->name }}</td>
                                        <td>{{ $tahunAjaran->status ? __('Aktif') : __('Nonaktif') }}</td>
                                        <td>
                                            <button wire:click="edit({{ $tahunAjaran->id }})" class="btn btn-warning btn-xs text-white">{{ __('Edit') }}</button>
                                            <button wire:click="delete({{ $tahunAjaran->id }})" class="btn btn-danger btn-xs">{{ __('Hapus') }}</button>
                                            <button wire:click="activate({{ $tahunAjaran->id }})" class="btn btn-success btn-xs">{{ __('Aktifkan') }}</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
