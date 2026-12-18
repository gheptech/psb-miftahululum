<x-slot name="title">
    {{ __('Biodata Santri') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Biodata Santri') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header text-center d-flex flex-column align-items-center">
                <h3 class="card-title text-bold text-uppercase">
                    <i class="fas fa-edit"></i> {{ __('Form Biodata Santri') }}
                </h3>
                <p class=" font-italic">
                    <span class="text-muted">Pastikan data yang diisi sudah benar sebelum melakukan submit! (</span>
                    <span class="text-danger text-bold"><code class="text-danger text-sm text-bold">*</code></span>
                    <span class="text-muted"> ) harus diisi</span>
                </p>
            </div>
            <form class="form-horizontal" wire:submit.prevent="save">
                <div class="card-body">
                    <!-- Nama Lengkap -->
                    <div class="form-group row">
                        <label for="name" class="col-sm-2 col-form-label">Nama Lengkap <span class="text-red">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="name" class="form-control form-control-sm @error('name') is-invalid @enderror" wire:model.live="name">
                            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Email dan No HP/Whatsapp -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="email" class="col-sm-4 col-form-label">Email <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="email" id="email" class="form-control form-control-sm @error('email') is-invalid @enderror" wire:model.live="email">
                                    @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="phone" class="col-sm-4 col-form-label">NO HP/Whatsapp <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="phone" class="form-control form-control-sm @error('phone') is-invalid @enderror" wire:model.live="phone">
                                    @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tempat dan Tanggal Lahir -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="tempat_lahir" class="col-sm-4 col-form-label">Tempat Lahir <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="tempat_lahir" class="form-control form-control-sm @error('tempat_lahir') is-invalid @enderror" wire:model.live="tempat_lahir">
                                    @error('tempat_lahir') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="tanggal_lahir" class="col-sm-4 col-form-label">Tanggal Lahir <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="date" id="tanggal_lahir" class="form-control form-control-sm @error('tanggal_lahir') is-invalid @enderror" wire:model.live="tanggal_lahir">
                                    @error('tanggal_lahir') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jenis Kelamin dan NIK -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Jenis Kelamin <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" id="laki-laki" type="radio" wire:model.live="jenis_kelamin" value="Laki-laki">
                                        <label for="laki-laki" class="form-check-label">Laki-laki</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" id="perempuan" type="radio" wire:model.live="jenis_kelamin" value="Perempuan">
                                        <label for="perempuan" class="form-check-label">Perempuan</label>
                                    </div>
                                    <div class="w-100">
                                        @error('jenis_kelamin') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>                        
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="nik" class="col-sm-4 col-form-label">Nomor Induk Kependudukan (NIK) <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="nik" class="form-control form-control-sm @error('nik') is-invalid @enderror" wire:model.live="nik">
                                    @error('nik') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat -->
                    <div class="form-group row">
                        <label for="alamat" class="col-sm-2 col-form-label">Alamat <span class="text-red">*</span></label>
                        <div class="col-sm-10">
                            <textarea id="alamat" rows="2" class="form-control form-control-sm @error('alamat') is-invalid @enderror" wire:model.live="alamat"></textarea>
                            @error('alamat') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="province" class="col-sm-2 col-form-label">Provinsi <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <select id="province" name="province" class="form-control form-control-sm @error('selectedProvince') is-invalid @enderror" wire:model.live="selectedProvince">
                                <option value="">Pilih Provinsi</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->name }}</option>
                                @endforeach
                            </select>
                            @error('province')
                                <span class="text-sm text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                
                    <div class="form-group row">
                        <label for="regency" class="col-sm-2 col-form-label">Kota/Kabupaten <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <select id="regency" name="regency" class="form-control form-control-sm @error('selectedRegency') is-invalid @enderror" wire:model.live="selectedRegency" @if(!$isUpdate && empty($regencies)) disabled @endif @if(is_null($selectedProvince)) disabled @endif>
                                <option value="">Pilih Kota/Kabupaten</option>
                                @foreach($regencies as $regency)
                                    <option value="{{ $regency->id }}">{{ $regency->name }}</option>
                                @endforeach
                            </select>
                            @error('regency')
                                <span class="text-sm text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                
                    <div class="form-group row">
                        <label for="district" class="col-sm-2 col-form-label">Kecamatan <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <select id="district" name="district" class="form-control form-control-sm @error('selectedDistrict') is-invalid @enderror" wire:model.live="selectedDistrict" @if(empty($districts)) disabled @endif @if(is_null($selectedRegency)) disabled @endif>
                                <option value="">Pilih Kecamatan</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedDistrict')
                                <span class="text-sm text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                
                    <div class="form-group row">
                        <label for="village" class="col-sm-2 col-form-label">Desa/Kelurahan <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <select id="village" name="village" class="form-control form-control-sm @error('selectedVillage') is-invalid @enderror" wire:model.live="selectedVillage" @if(empty($villages)) disabled @endif @if(is_null($selectedDistrict)) disabled @endif>
                                <option value="">Pilih Desa/Kelurahan</option>
                                @foreach($villages as $village)
                                    <option value="{{ $village->id }}">{{ $village->name }}</option>
                                @endforeach
                            </select>
                            @error('selectedVillage')
                                <span class="text-sm text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                
                    <div class="form-row">
                        <div class="col-md-4">
                            <div class="form-group row">
                                <label for="rt" class="col-sm-6 col-form-label">RT <span class="text-red">*</span></label>
                                <div class="col-sm-6">
                                    <input type="text" id="rt" name="rt" class="form-control form-control-sm @error('rt') is-invalid @enderror" wire:model.live="rt">
                                    @error('rt') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                
                        <div class="col-md-4">
                            <div class="form-group row">
                                <label for="rw" class="col-sm-6 col-form-label">RW <span class="text-red">*</span></label>
                                <div class="col-sm-6">
                                    <input type="text" id="rw" name="rw" class="form-control form-control-sm @error('rw') is-invalid @enderror" wire:model.live="rw">
                                    @error('rw') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label for="kode_pos" class="col-sm-2 col-form-label">Kode Pos <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" id="kode_pos" class="form-control form-control-sm @error('kode_pos') is-invalid @enderror" wire:model.live="kode_pos">
                            @error('kode_pos') <span class="text-sm text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Keadaan Calon Santri -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Keadaan Calon Santri <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" id="Lengkap" type="radio" wire:model.live="keadaan_calonsantri" value="Lengkap">
                                        <label for="Lengkap" class="form-check-label">Lengkap</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" id="Yatim" type="radio" wire:model.live="keadaan_calonsantri" value="Yatim">
                                        <label for="Yatim" class="form-check-label">Yatim</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" id="Piatu" type="radio" wire:model.live="keadaan_calonsantri" value="Piatu">
                                        <label for="Piatu" class="form-check-label">Piatu</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" id="Yatim-Piatu" type="radio" wire:model.live="keadaan_calonsantri" value="Yatim-Piatu">
                                        <label for="Yatim-Piatu" class="form-check-label">Yatim-Piatu</label>
                                    </div>
                                    <div class="w-100">
                                        @error('keadaan_calonsantri') <span class="text-danger">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        </div>                        
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="anak_ke" class="col-sm-4 col-form-label">Anak ke- <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="anak_ke" class="form-control form-control-sm @error('anak_ke') is-invalid @enderror" wire:model.live="anak_ke">
                                    @error('anak_ke') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- jumlah saudara -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="kandung" class="col-sm-4 col-form-label">Jumlah Saudara Kandung</label>
                                <div class="col-sm-8">
                                    <input type="text" id="kandung" class="form-control form-control-sm @error('kandung') is-invalid @enderror" wire:model.live="kandung">
                                    @error('kandung') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="tiri" class="col-sm-4 col-form-label">Jumlah Saudara Tiri</label>
                                <div class="col-sm-8">
                                    <input type="text" id="tiri" class="form-control form-control-sm @error('tiri') is-invalid @enderror" wire:model.live="tiri">
                                    @error('tiri') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-left">
                        <a href="{{ $redirectUrl }}{{ Str::contains($redirectUrl, '?') ? '&open=biodata' : '?open=biodata' }}" class="btn btn-xs btn-outline-dark">
                            Kembali
                        </a>
                    </div>
                    <div class="float-right">
                        <button type="button" class="btn btn-xs btn-danger" wire:click="resetForm">{{ __('Reset') }}</button>
                        <button type="submit" class="btn btn-xs btn-primary">Simpan Biodata</button>
                    </div>
                </div> 
            </form>
        </div>
    </div>
</section>