<x-slot name="title">
    {{ __('Jadwal') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-info text-xs text-bold text-uppercase">"digunakan oleh santri untuk memilih jadwal"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Jadwal') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="row">  
            <div class="col-md-6">
                <div class="card card-success card-outline">
                    <form wire:submit.prevent="saveTanggal">
                        <div class="card-header">
                            <h3 class="card-title text-bold text-uppercase">Data Tanggal</h3>
                            @if (Auth::user()->type == 'adminSystem')
                                <br>
                                <div class="col-sm-12 mt-2 p-0">
                                    <div class="row">
                                        <div class="col-sm-5">
                                            <div class="form-group">
                                                <select id="instansiTanggal" wire:model.live="instansiIdTanggal" class="form-control form-control-sm">
                                                    <option value="">Pilih Instansi</option>
                                                    <option value="Semua Instansi">Semua Instansi</option>
                                                    @foreach ($instansis as $instansi)
                                                        <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('instansiIdTanggal') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="input-group input-group-sm">
                                                <input type="text" id="tanggal" wire:model.live="tanggal" class="form-control float-right" placeholder="ex: 27 April 2026">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-primary btn-sm">{{ $tanggalId ? 'Simpan' : 'Tambah' }}</button>
                                                    <button type="button" wire:click="resetTanggalForm" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            @error('tanggal') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @elseif (Auth::user()->type == 'adminPsb')
                                <div class="card-tools">
                                    <div class="input-group input-group-sm" style="width: 340px;">
                                        <input type="text" id="tanggal" wire:model.live="tanggal" class="form-control float-right" placeholder="ex: 27 April 2026">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary btn-sm">{{ $tanggalId ? 'Simpan' : 'Tambah' }}</button>
                                            <button type="button" wire:click="resetTanggalForm" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                                        </div>
                                    </div>
                                    @error('tanggal') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    </form>
                    
                    <div class="card-body table-responsive">
                        @if(Auth::user()->type === 'adminSystem')
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select id="filterInstansiTanggal" wire:model.live="filterInstansiTanggal" class="form-control form-control-sm">
                                    <option value="">{{ __('Semua Instansi') }}</option>
                                    @foreach($instansis as $instansi)
                                        <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                        <table class="table table-condensed table-striped table-sm table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Tanggal</th>
                                    @if ($userType == 'adminSystem')
                                        <th>Instansi</th>
                                    @endif
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($tanggals as $index => $tanggal)
                                    <tr>
                                        <td>{{ ($tanggals->currentPage() - 1) * $tanggals->perPage() + $index + 1 }}</td>
                                        <td>{{ $tanggal->tanggal }}</td>
                                        @if ($userType == 'adminSystem')
                                            <td>
                                                @if($tanggal->instansi_id !== 'Semua Instansi') 
                                                    {{ $tanggal->instansi->name }} 
                                                @else 
                                                    {{ $tanggal->instansi_id }} 
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <button wire:click="editTanggal({{ $tanggal->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                                            <button wire:click="deleteTanggal({{ $tanggal->id }})" class="btn btn-danger btn-xs">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot> 
                                <tr> 
                                    <td colspan="6" class="text-right"> 
                                        <div class="d-flex justify-content-end mt-3"> 
                                            <small>{{ $tanggals->links() }} </small>
                                        </div> 
                                    </td> 
                                </tr> 
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card card-warning card-outline">
                    <form wire:submit.prevent="saveJam">
                        <div class="card-header">
                            <h3 class="card-title text-bold text-uppercase">Data Jam</h3>
                            @if (Auth::user()->type == 'adminSystem')
                                <br>
                                <div class="col-sm-12 mt-2 p-0">
                                    <div class="row">
                                        <div class="col-sm-5">
                                            <div class="form-group">
                                                <select id="instansiJam" wire:model.live="instansiIdJam" class="form-control form-control-sm">
                                                    <option value="">Pilih Instansi</option>
                                                    <option value="Semua Instansi">Semua Instansi</option>
                                                    @foreach ($instansis as $instansi)
                                                        <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('instansiIdJam') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                            </div>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="input-group input-group-sm">
                                                <input type="text" id="jam" wire:model.live="jam" class="form-control float-right" placeholder="ex: 08.00-10.00">
                                                <div class="input-group-append">
                                                    <button type="submit" class="btn btn-primary btn-sm">{{ $jamId ? 'Simpan' : 'Tambah' }}</button>
                                                    <button type="button" wire:click="resetJamForm" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                                                </div>
                                            </div>
                                            @error('jam') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            @elseif (Auth::user()->type == 'adminPsb')
                                <div class="card-tools">
                                    <div class="input-group input-group-sm" style="width: 340px;">
                                        <input type="text" id="jam" wire:model.live="jam" class="form-control float-right" placeholder="ex: 08.00-10.00">
                                        <div class="input-group-append">
                                            <button type="submit" class="btn btn-primary btn-sm">{{ $jamId ? 'Simpan' : 'Tambah' }}</button>
                                            <button type="button" wire:click="resetJamForm" class="btn btn-danger btn-sm"><i class="fa fa-times"></i></button>
                                        </div>
                                    </div>
                                    @error('jam') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            @endif
                        </div>
                    </form>
                    
                    
                    <div class="card-body table-responsive">
                        @if(Auth::user()->type === 'adminSystem')
                        <div class="col-sm-8">
                            <div class="form-group">
                                <select id="filterInstansiJam" wire:model.live="filterInstansiJam" class="form-control form-control-sm">
                                    <option value="">{{ __('Semua Instansi') }}</option>
                                    @foreach($instansis as $instansi)
                                        <option value="{{ $instansi->id }}">{{ $instansi->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        @endif
                        <table class="table table-condensed table-striped table-sm table-hover text-nowrap">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Jam</th>
                                    @if ($userType == 'adminSystem')
                                        <th>Instansi</th>
                                    @endif
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($jams as $index => $jam)
                                    <tr>
                                        <td>{{ ($jams->currentPage() - 1) * $jams->perPage() + $index + 1 }}</td>
                                        <td>{{ $jam->jam }}</td>
                                        @if ($userType == 'adminSystem')
                                            <td>
                                                @if($jam->instansi_id !== 'Semua Instansi') 
                                                    {{ $jam->instansi->name }} 
                                                @else 
                                                    {{ $jam->instansi_id }} 
                                                @endif
                                            </td>
                                        @endif
                                        <td>
                                            <button wire:click="editJam({{ $jam->id }})" class="btn btn-warning btn-xs text-white">Edit</button>
                                            <button wire:click="deleteJam({{ $jam->id }})" class="btn btn-danger btn-xs">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot> 
                                <tr> 
                                    <td colspan="6" class="text-right"> 
                                        <div class="d-flex justify-content-end mt-3"> 
                                            <small>{{ $jams->links() }} </small>
                                        </div> 
                                    </td> 
                                </tr> 
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
