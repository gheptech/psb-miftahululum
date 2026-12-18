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
        <div class="row">
            <div class="col-sm-2"></div>
            <div class="col-sm-8">
                <div class="card card-primary card-outline">
                    <form wire:submit.prevent="{{ $updateMode ? 'update' : 'store' }}">
                        <div class="card-header">
                            <h3 class="card-title text-bold text-uppercase">Data Jurusan</h3> 
                            @if (Auth::user()->type == 'adminSystem')
                                <br>
                                
                                <div class="col-sm-5">
                                    <div class="form-group">
                                        <select class="form-control form-control-sm" id="instansi_id" wire:model.live="instansi_id">
                                            <option value="">{{ __('Pilih Lembaga') }}</option>
                                            @foreach($instansis as $instansi)
                                                <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('instansi_id') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                                <div class="col-sm-12 mt-2 p-0">
                                    <div class="row">
                                        <div class="col-sm-5">
                                            <div class="form-group">
                                                <input type="text" class="form-control form-control-sm" id="judul" wire:model.live="judul" placeholder="{{ __('Judul') }}" required>
                                            </div>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="input-group input-group-sm">
                                                <input type="text" class="form-control float-right" id="name" wire:model.live="name" placeholder="{{ __('Nama Jurusan') }}">
                            
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-primary">{{ $updateMode ? __('Edit') : __('Tambah') }}</button>
                                                    <button type="button" wire:click="resetInputFields" class="btn btn-danger"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @elseif (Auth::user()->type == 'adminPsb')
                            <br>
                            <div class="col-sm-12 mt-2 p-0">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <input type="text" class="form-control form-control-sm" id="judul" wire:model.live="judul" placeholder="{{ __('Judul') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-7">
                                        <div class="input-group input-group-sm">
                                            <input type="text" class="form-control float-right" id="name" wire:model.live="name" placeholder="{{ __('Nama Jurusan') }}">
                        
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-primary">{{ $updateMode ? __('Edit') : __('Tambah') }}</button>
                                                <button type="button" wire:click="resetInputFields" class="btn btn-danger"><i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                        @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </form>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-condensed table-striped table-sm table-hover text-nowrap">
                            @if (Auth::user()->type == 'adminSystem')
                            <div class="mt-2">
                                <div class="col-sm-4">
                                    <div class="form-group">
                                        <select id="filterInstansi" wire:model.live="filterInstansi" class="form-control form-control-sm">
                                            <option value="">{{ __('Semua Lembaga') }}</option>
                                            @foreach($instansis as $instansi)
                                                <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            @endif
                            <thead class="text-uppercase">
                                <tr>
                                    <th>{{ __('No') }}</th>
                                    <th>{{ __('Judul') }}</th>
                                    <th>{{ __('Nama Jurusan') }}</th>
                                    @if (Auth::user()->type == 'adminSystem')
                                    <th>{{ __('Lembaga') }}</th>
                                    @endif
                                    <th>{{ __('Pilihan') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if($jurusans->isEmpty())
                                <tr> <td colspan="5" class="text-center">{{ __('Jurusan belum tersedia') }}</td> </tr>
                                @else
                                    @foreach ($jurusans as $index => $jurusan)
                                        <tr>
                                            <td>{{ ($jurusans->currentPage() - 1) * $jurusans->perPage() + $index + 1 }}</td>
                                            <td>{{ $jurusan->judul }}</td>
                                            <td>{{ $jurusan->name }}</td>
                                            @if (Auth::user()->type == 'adminSystem')
                                            <td>{{ $jurusan->instansi->name }}</td>
                                            @endif
                                            <td>
                                                <button wire:click="edit({{ $jurusan->id }})" class="btn btn-warning btn-xs text-white">{{ __('Edit') }}</button>
                                                <button wire:click="delete({{ $jurusan->id }})" class="btn btn-danger btn-xs">{{ __('Hapus') }}</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                            <tfoot> 
                                <tr> 
                                    <td colspan="6" class="text-right"> 
                                        <div class="d-flex justify-content-end mt-3"> 
                                            <small>{{ $jurusans->links() }} </small>
                                        </div> 
                                    </td> 
                                </tr> 
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-sm-2"></div>
        </div>
    </div>
</section>
