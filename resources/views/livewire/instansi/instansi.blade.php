<x-slot name="title">
    {{ __('Lembaga') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Lembaga') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-2"></div>
                <div class="col-sm-8">
                    <div class="card card-primary card-outline">
                        <form wire:submit.prevent="{{ $updateMode ? 'update' : 'store' }}">
                            <div class="card-header">
                                <h3 class="card-title text-bold text-uppercase">{{ __('Data Lembaga - ') }} 
                                    <span class="text-primary">
                                        @if ($updateMode)
                                            {{ __('update') }}
                                        @else
                                            {{ __('tambah') }}
                                    @endif
                                    </span>
                                </h3> 
                                    <br>
                                    <div class="col-sm-12 mt-2 p-0">
                                        <div class="row">
                                            <div class="col-sm-5">
                                                <div class="form-group">
                                                    <input type="text" class="form-control form-control-sm" id="judul" wire:model.live="judul" placeholder="{{ __('Judul') }}" autofocus>
                                                </div>
                                                @error('judul') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                            <div class="col-sm-7">
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control float-right" id="name" wire:model="name" placeholder="{{ __('Nama Lembaga') }}">
                                
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-sm btn-primary">{{ $updateMode ? __('Edit') : __('Tambah') }}</button>
                                                        <button type="button" wire:click="resetInputFields" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                                @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                    </div>
                            </div>
                        </form>


                        <div class="card-body table-responsive p-0">
                            <table class="table table-condensed table-striped table-sm table-hover text-nowrap">
                                <thead class="text-uppercase">
                                    <tr>
                                        <th>{{ __('No') }}</th>
                                        <th>{{ __('Judul') }}</th>
                                        <th>{{ __('Nama Lembaga') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Pilihan') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if($instansis->isEmpty()) 
                                    <tr> <td colspan="4" class="text-center">{{ __('Lembaga belum tersedia') }}</td> </tr> 
                                    @else
                                        @foreach ($instansis as $index => $instansi)
                                            <tr>
                                                <td>{{ ($instansis->currentPage() - 1) * $instansis->perPage() + $index + 1 }}</td>
                                                <td>{{ $instansi->judul }}</td>
                                                <td>{{ $instansi->name }}</td>
                                                <td>
                                                    <select title="Status" wire:model.live="status.{{ $instansi->id }}"> 
                                                        <option value="Dibuka" {{ $instansi->status == 'Dibuka' ? 'selected' : '' }}>Dibuka</option> 
                                                        <option value="Ditutup" {{ $instansi->status == 'Ditutup' ? 'selected' : '' }}>Ditutup</option> 
                                                    </select>
                                                </td>
                                                <td>
                                                    <button wire:click="edit({{ $instansi->id }})" class="btn btn-warning btn-xs text-white">{{ __('Edit') }}</button>
                                                    <button wire:click="delete({{ $instansi->id }})" class="btn btn-danger btn-xs">{{ __('Hapus') }}</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                                <tfoot> 
                                    <tr> 
                                        <td colspan="6" class="text-right"> 
                                            <div class="d-flex justify-content-end mt-3"> 
                                                <small>{{ $instansis->links() }} </small>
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

