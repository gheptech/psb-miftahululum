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
        <div class="row justify-content-center">
            <div class="col-12 col-xl-10">
                <div class="card card-primary card-outline">
                    <form wire:submit.prevent="save">
                        <div class="card-header">
                            <h3 class="card-title text-bold text-uppercase mb-2 mb-md-0">{{ __('Data Dokumen') }}</h3>
                            @if (Auth::user()->type == 'adminSystem')
                            <div class="w-100 mt-3">
                                <div class="row">
                                    <div class="col-12 col-md-5 mb-2 mb-md-0">
                                        <select id="instansi_id" wire:model.live="instansi_id" class="form-control form-control-sm">
                                            <option value="">{{ __('Pilih Lembaga') }}</option>
                                            <option value="Semua Instansi">{{ __('Semua Lembaga') }}</option>
                                            @foreach($instansis as $instansi)
                                                <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('instansi_id') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                    </div>
                                    <div class="col-12 col-md-7">
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="name" wire:model.live="name" class="form-control form-control-sm" placeholder="{{ __('Nama Dokumen') }}">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-primary btn-sm" wire:loading.attr="disabled" wire:target="save">
                                                    {{ $documentId ? __('Perbarui') : __('Simpan') }}
                                                </button>
                                                <button type="button" wire:click="resetForm" class="btn btn-sm btn-danger" title="{{ __('Reset Form') }}"><i class="fa fa-times"></i></button>
                                            </div>
                                        </div>
                                        @error('name') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                            @elseif (Auth::user()->type == 'adminPsb')
                            <div class="w-100 mt-2">
                                <input type="hidden" wire:model.live="instansi_id" value="{{ Auth::user()->instansi_id }}">
                                <div class="row justify-content-end">
                                    <div class="col-12 col-md-6">
                                        <div class="input-group input-group-sm">
                                            <input type="text" id="name" wire:model.live="name" class="form-control form-control-sm" placeholder="{{ __('Nama Dokumen') }}">
                                            <div class="input-group-append">
                                                <button type="submit" class="btn btn-primary btn-sm" wire:loading.attr="disabled" wire:target="save">
                                                    {{ $documentId ? __('Perbarui') : __('Simpan') }}
                                                </button>
                                                <button type="button" wire:click="resetForm" class="btn btn-sm btn-danger" title="{{ __('Reset Form') }}"><i class="fa fa-times"></i></button>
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
                        <div class="row mb-3">
                            @if(Auth::user()->type === 'adminSystem')
                            <div class="col-12 col-sm-6 col-md-5 mb-2 mb-sm-0">
                                <select id="filterInstansi" wire:model.live="filterInstansi" class="form-control form-control-sm">
                                    <option value="">{{ __('Semua Lembaga') }}</option>
                                    @foreach($instansis as $instansi)
                                        <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            <div class="col-12 col-sm-6 col-md-4">
                                <select id="filter_tahun_ajaran_id" wire:model.live="filter_tahun_ajaran_id" class="form-control form-control-sm">
                                    <option value="">{{ __('Semua Tahun Ajaran') }}</option>
                                    @foreach($tahun_ajarans as $ta)
                                        <option value="{{ $ta->id }}">{{ $ta->name }}{{ $ta->status ? ' (Aktif)' : '' }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-striped table-sm table-hover align-middle">
                                <thead class="text-uppercase">
                                    <tr>
                                        <th style="width: 50px;">{{ __('No') }}</th>
                                        @if(Auth::user()->type === 'adminSystem')
                                        <th>{{ __('Lembaga') }}</th>
                                        @endif
                                        <th class="text-nowrap">{{ __('Tahun Ajaran') }}</th>
                                        <th>{{ __('Nama Dokumen') }}</th>
                                        <th class="text-nowrap" style="width: 130px;">{{ __('Pilihan') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $index => $document)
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
                                            <td class="text-nowrap">{{ $document->tahunAjaran->name ?? '-' }}</td>
                                            <td>{{ $document->name }}</td>
                                            <td class="text-nowrap"> 
                                                @if(Auth::user()->type === 'adminSystem' || (Auth::user()->type === 'adminPsb' && Auth::user()->instansi_id == $document->instansi_id)) 
                                                <button type="button" wire:click="edit({{ $document->id }})" class="btn btn-xs btn-warning text-white">{{ __('Edit') }}</button> 
                                                <button type="button" wire:click="delete({{ $document->id }})" wire:confirm="Yakin ingin menghapus dokumen '{{ $document->name }}'?" class="btn btn-xs btn-danger">{{ __('Hapus') }}</button> 
                                                @else 
                                                <button type="button" class="btn btn-xs btn-warning text-white disabled" disabled>{{ __('Edit') }}</button> 
                                                <button type="button" class="btn btn-xs btn-danger disabled" disabled>{{ __('Hapus') }}</button> 
                                                @endif 
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="{{ Auth::user()->type === 'adminSystem' ? 5 : 4 }}" class="text-center text-muted py-4">
                                                <i class="fas fa-folder-open mr-1"></i> {{ __('Belum ada data dokumen untuk filter yang dipilih.') }}
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-end mt-3">
                            <small>{{ $documents->links() }}</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

