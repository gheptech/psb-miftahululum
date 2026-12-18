<x-slot name="title">
    {{ __('Data Dokumen') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"digunakan oleh santri untuk upload dokumen"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Data Dokumen') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-1"></div>
            <div class="col-sm-10">
                <div class="card card-primary card-outline">
                    <form wire:submit.prevent="save">
                        <div class="card-header">
                            <h3 class="card-title text-bold text-uppercase">{{ __('Data Dokumen') }}</h3>
                            @if (Auth::user()->type == 'adminSystem')
                            <br>
                            <div class="col-sm-12 mt-2 p-0">
                                <div class="row">
                                    <div class="col-sm-5">
                                        <div class="form-group">
                                            <select id="instansi_id" wire:model.live="instansi_id" class="form-control form-control-sm">
                                                <option value="">{{ __('Pilih Lembaga') }}</option>
                                                <option value="Semua Instansi">{{ __('Semua Lembaga') }}</option>
                                                @foreach($instansis as $instansi)
                                                    <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                                @endforeach
                                            </select>
                                            @error('instansi_id') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                    <div class="col-sm-7">
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="name" wire:model.live="name" class="form-control form-control-sm" placeholder="{{ __('Nama Dokumen') }}">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-primary btn-sm">{{ __('Simpan') }}</button>
                                                <button type="button" wire:click="resetForm" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                        @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @elseif (Auth::user()->type == 'adminPsb')
                            <div class="card-tools">
                                <input type="hidden" wire:model.live="instansi_id" value="{{ Auth::user()->instansi_id }}">
                                <div class="input-group input-group-sm"  style="width: 340px;">
                                    <input type="text" id="name" wire:model.live="name" class="form-control form-control-sm" placeholder="{{ __('Nama Dokumen') }}">
                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary btn-sm">{{ __('Simpan') }}</button>
                                        <button type="button" wire:click="resetForm" class="btn btn-sm btn-danger"><i class="fa fa-times"></i></button>
                                    </div>
                                </div>
                                @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                            </div>
                            @endif
                        </div>
                    </form>
                    <div class="card-body table-responsive">
                        <div class="row">
                            @if(Auth::user()->type === 'adminSystem')
                            <div class="col-sm-5">
                                <div class="form-group">
                                    <select id="filterInstansi" wire:model.live="filterInstansi" class="form-control form-control-sm">
                                        <option value="">{{ __('Semua Lembaga') }}</option>
                                        @foreach($instansis as $instansi)
                                            <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            @endif
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <select id="filter_tahun_ajaran_id" wire:model.live="filter_tahun_ajaran_id" class="form-control form-control-sm">
                                        <option value="">{{ __('Semua Tahun Ajaran') }}</option>
                                        @foreach($tahun_ajarans as $ta)
                                            <option value="{{ $ta->id }}">{{ $ta->name }}{{ $ta->status ? ' (Aktif)' : '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <table class="table table-striped table-sm table-hover text-nowrap">
                            <thead class="text-uppercase">
                                <tr>
                                    <th>{{ __('No') }}</th>
                                    @if(Auth::user()->type === 'adminSystem')
                                    <th>{{ __('Lembaga') }}</th>
                                    @endif
                                    <th>{{ __('Tahun Ajaran') }}</th>
                                    <th>{{ __('Nama Dokumen') }}</th>
                                    <th>{{ __('Pilihan') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $index => $document)
                                    <tr>
                                        <td>{{ ($documents->currentPage() - 1) * $documents->perPage() + $index + 1 }}</td>
                                        @if(Auth::user()->type === 'adminSystem')
                                            <td>
                                                @php
                                                    $instansiName = $document->instansi ? $document->instansi->name : $document->instansi_id;
                                                @endphp

                                                {{ $instansiName === 'Semua Instansi' ? 'Semua Lembaga' : $instansiName }}
                                            </td>
                                        @endif
                                        <td>{{ $document->tahunAjaran->name ?? '-' }}</td>
                                        <td>{{ $document->name }}</td>
                                        <td> 
                                            @if(Auth::user()->type === 'adminSystem' || (Auth::user()->type === 'adminPsb' && Auth::user()->instansi_id == $document->instansi_id)) 
                                            <button wire:click="edit({{ $document->id }})" class="btn btn-xs btn-warning text-white">{{ __('Edit') }}</button> 
                                            <button wire:click="delete({{ $document->id }})" class="btn btn-xs btn-danger">{{ __('Hapus') }}</button> 
                                            @else 
                                            <button class="btn btn-xs btn-warning text-white disabled">{{ __('Edit') }}</button> 
                                            <button class="btn btn-xs btn-danger disabled">{{ __('Hapus') }}</button> 
                                            @endif 
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot> 
                                <tr> 
                                    <td colspan="6" class="text-right"> 
                                        <div class="d-flex justify-content-end mt-3"> 
                                            <small>{{ $documents->links() }}</small>
                                        </div> 
                                    </td> 
                                </tr> 
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-sm-1"></div>
        </div>
    </div>
</section>

