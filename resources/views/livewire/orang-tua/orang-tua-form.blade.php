<x-slot name="title">
    {{ __('Data Orang Tua') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Data Orang Tua') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header text-center d-flex flex-column align-items-center">
                <h3 class="card-title text-bold text-uppercase">
                    <i class="fas fa-edit"></i> {{ __('Form Data Orang Tua') }}
                </h3>
                <p class=" font-italic">
                    <span class="text-muted">Tanda (</span>
                    <span class="text-danger text-bold"><code class="text-danger text-sm text-bold">*</code></span>
                    <span class="text-muted"> ) harus diisi</span>
                </p>
            </div>
            <form class="form-horizontal" wire:submit.prevent="save">
                <div class="card-body">
                    <!-- Nomor Kartu Keluarga -->
                    <div class="form-group row">
                        <label for="nomor_kk" class="col-sm-2 col-form-label">Nomor Kartu Keluarga <span class="text-red">*</span></label>
                        <div class="col-sm-10">
                            <input type="text" id="nomor_kk" class="form-control form-control-sm @error('nomor_kk') is-invalid @enderror" wire:model.live="nomor_kk">
                            @error('nomor_kk') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- nama ayah dan nik -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="nama_ayah" class="col-sm-4 col-form-label">Nama Ayah <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="nama_ayah" class="form-control form-control-sm @error('nama_ayah') is-invalid @enderror" wire:model.live="nama_ayah">
                                    @error('nama_ayah') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="nik_ayah" class="col-sm-4 col-form-label">NIK Ayah <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="nik_ayah" class="form-control form-control-sm @error('nik_ayah') is-invalid @enderror" wire:model.live="nik_ayah">
                                    @error('nik_ayah') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- nama ibu dan nik -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="nama_ibu" class="col-sm-4 col-form-label">Nama Ibu <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="nama_ibu" class="form-control form-control-sm @error('nama_ibu') is-invalid @enderror" wire:model.live="nama_ibu">
                                    @error('nama_ibu') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="nik_ibu" class="col-sm-4 col-form-label">NIK Ibu <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="nik_ibu" class="form-control form-control-sm @error('nik_ibu') is-invalid @enderror" wire:model.live="nik_ibu">
                                    @error('nik_ibu') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- pendidikan -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="pendidikan_ayah" class="col-sm-4 col-form-label">Pendidikan Ayah <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <select id="pendidikan_ayah" class="form-control form-control-sm @error('pendidikan_ayah') is-invalid @enderror" wire:model.live="pendidikan_ayah">
                                        <option value="">Pilih Pendidikan</option>
                                        <option value="PAUD/TK">PAUD/TK</option>
                                        <option value="SD/MI">SD/MI</option>
                                        <option value="SMP/MTs">SMP/MTs</option>
                                        <option value="SMA/SMK/MA">SMA/SMK/MA</option>
                                        <option value="Diploma (D3/D4)">Diploma (D3/D4)</option>
                                        <option value="Sarjana (S1)">Sarjana (S1)</option>
                                        <option value="Magister (S2)">Magister (S2)</option>
                                        <option value="Doktor (S3)">Doktor (S3)</option>
                                        <option value="Pesantren">Pesantren</option>
                                        <option value="Tak sekolah">Tak sekolah</option>
                                    </select>
                                    @error('pendidikan_ayah') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="pendidikan_ibu" class="col-sm-4 col-form-label">Pendidikan Ibu <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <select id="pendidikan_ibu" class="form-control form-control-sm @error('pendidikan_ibu') is-invalid @enderror" wire:model.live="pendidikan_ibu">
                                        <option value="">Pilih Pendidikan</option>
                                        <option value="PAUD/TK">PAUD/TK</option>
                                        <option value="SD/MI">SD/MI</option>
                                        <option value="SMP/MTs">SMP/MTs</option>
                                        <option value="SMA/SMK/MA">SMA/SMK/MA</option>
                                        <option value="Diploma (D3/D4)">Diploma (D3/D4)</option>
                                        <option value="Sarjana (S1)">Sarjana (S1)</option>
                                        <option value="Magister (S2)">Magister (S2)</option>
                                        <option value="Doktor (S3)">Doktor (S3)</option>
                                        <option value="Pesantren">Pesantren</option>
                                        <option value="Tak sekolah">Tak sekolah</option>
                                    </select>
                                    @error('pendidikan_ibu') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- pekerjaan -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="pekerjaan_ayah" class="col-sm-4 col-form-label">Pekerjaan Ayah <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <select id="pekerjaan_ayah" class="form-control form-control-sm @error('pekerjaan_ayah') is-invalid @enderror" wire:model.live="pekerjaan_ayah">
                                        <option value="">Pilih Pekerjaan</option>
                                        <option value="PNS">PNS</option>
                                        <option value="Pegawai Swasta">Pegawai Swasta</option>
                                        <option value="Wiraswasta">Wiraswasta</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    @error('pekerjaan_ayah') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="pekerjaan_ibu" class="col-sm-4 col-form-label">Pekerjaan Ibu <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <select id="pekerjaan_ibu" class="form-control form-control-sm @error('pekerjaan_ibu') is-invalid @enderror" wire:model.live="pekerjaan_ibu">
                                        <option value="">Pilih Pekerjaan</option>
                                        <option value="PNS">PNS</option>
                                        <option value="Pegawai Swasta">Pegawai Swasta</option>
                                        <option value="Wiraswasta">Wiraswasta</option>
                                        <option value="Ibu Rumah Tangga">Ibu Rumah Tangga</option>
                                        <option value="Lainnya">Lainnya</option>
                                    </select>
                                    @error('pekerjaan_ibu') <span class="text-danger text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- telepon -->
                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="phone_ayah" class="col-sm-4 col-form-label">NO HP/WA Ayah <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="phone_ayah" class="form-control form-control-sm @error('phone_ayah') is-invalid @enderror" wire:model.live="phone_ayah">
                                    @error('phone_ayah') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="phone_ibu" class="col-sm-4 col-form-label">NO HP/WA Ibu <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="phone_ibu" class="form-control form-control-sm @error('phone_ibu') is-invalid @enderror" wire:model.live="phone_ibu">
                                    @error('phone_ibu') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Alamat Orang Tua -->
                    <div class="form-group row align-items-center">
                        <label class="col-sm-2 col-form-label" for="alamat_user">Alamat Orang Tua <span class="text-red">*</span></label>
                        <div class="col-sm-10 d-flex align-items-center">
                            <div class="form-check form-check-inline">
                                <input id="sama" class="form-check-input" type="radio" wire:model.live="alamat_user" value="1">
                                <label for="sama" class="form-check-label">Sama dengan alamat santri</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="berbeda" class="form-check-input" type="radio" wire:model.live="alamat_user" value="0">
                                <label for="berbeda" class="form-check-label">Tidak Sama dengan alamat santri</label>
                            </div>
                            @error('alamat_user') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    @if(!is_null($alamat_user) || $isUpdate)
                        <div class="form-group row">
                            <label for="alamat" class="col-sm-2 col-form-label">Alamat <span class="text-red">*</span></label>
                            <div class="col-sm-10">
                                <textarea id="alamat" rows="2" class="form-control form-control-sm @error('alamat') is-invalid @enderror" wire:model.live="alamat" @if($isSameAlamat && !$isUpdate) readonly @endif></textarea>
                                @error('alamat') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    
                        <div class="form-group row">
                            <label for="province" class="col-sm-2 col-form-label">Provinsi <span class="text-red">*</span></label>
                            <div class="col-sm-6">
                                <select id="province" name="province" class="form-control form-control-sm @error('selectedProvince') is-invalid @enderror" wire:model.live="selectedProvince" @if($isSameAlamat && !$isUpdate) disabled @endif>
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinces as $province)
                                        <option value="{{ $province['id'] }}" @if($selectedProvince == $province['id']) selected @endif>{{ $province['name'] }}</option>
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
                                <select id="regency" name="regency" class="form-control form-control-sm @error('selectedRegency') is-invalid @enderror" wire:model.live="selectedRegency" @if($isSameAlamat && !$isUpdate) disabled @endif @if(is_null($selectedProvince)) disabled @endif>
                                    <option value="">Pilih Kota/Kabupaten</option>
                                    @foreach($regencies as $regency)
                                        <option value="{{ $regency['id'] }}" @if($selectedRegency == $regency['id']) selected @endif>{{ $regency['name'] }}</option>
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
                                <select id="district" name="district" class="form-control form-control-sm @error('selectedDistrict') is-invalid @enderror" wire:model.live="selectedDistrict" @if($isSameAlamat && !$isUpdate) disabled @endif @if(is_null($selectedRegency)) disabled @endif>
                                    <option value="">Pilih Kecamatan</option>
                                    @foreach($districts as $district)
                                        <option value="{{ $district['id'] }}" @if($selectedDistrict == $district['id']) selected @endif>{{ $district['name'] }}</option>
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
                                <select id="village" name="village" class="form-control form-control-sm @error('selectedVillage') is-invalid @enderror" wire:model.live="selectedVillage" @if($isSameAlamat && !$isUpdate) disabled @endif @if(is_null($selectedDistrict)) disabled @endif>
                                    <option value="">Pilih Desa/Kelurahan</option>
                                    @foreach($villages as $village)
                                        <option value="{{ $village['id'] }}" @if($selectedVillage == $village['id']) selected @endif>{{ $village['name'] }}</option>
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
                    @endif
                    
                    {{-- penghasilan --}}
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="penghasilan">Penghasilan Orang Tua <span class="text-red">*</span></label>
                        <div class="col-sm-10">
                            <div class="form-check form-check-inline">
                                <input id="<500rb" class="form-check-input" type="radio" wire:model.live="penghasilan" value="< 500rb">
                                <label for="<500rb" class="form-check-label">&lt; 500rb</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="500rb-1juta" class="form-check-input" type="radio" wire:model.live="penghasilan" value="500rb-1juta">
                                <label for="500rb-1juta" class="form-check-label">500rb - 1juta</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="1juta-2juta" class="form-check-input" type="radio" wire:model.live="penghasilan" value="1 juta-2 juta">
                                <label for="1juta-2juta" class="form-check-label">1 juta - 2 juta</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="3juta-5juta" class="form-check-input" type="radio" wire:model.live="penghasilan" value="3 juta-5 juta">
                                <label for="3juta-5juta" class="form-check-label">3 juta - 5 juta</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id=">5juta" class="form-check-input" type="radio" wire:model.live="penghasilan" value="> 5 juta">
                                <label for=">5juta" class="form-check-label">&gt; 5 juta</label>
                            </div>
                            <div class="w-100">
                                @error('penghasilan') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-12 mb-3">
                        <span class="text-bold text-primary">
                            Untuk Form dibawah hanya diisi oleh pendaftar yang memiliki kartu KKS/KPS, PKH dan KIP
                        </span>
                    </div>

                    <hr />

                    <!-- kks -->
                    <div class="form-group row">
                        <label for="kks" class="col-sm-2 col-form-label">Nomor KKS/KPS</label>
                        <div class="col-sm-4">
                            <input type="text" id="kks" class="form-control form-control-sm @error('kks') is-invalid @enderror" wire:model.live="kks">
                            @error('kks') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- pkh -->
                    <div class="form-group row">
                        <label for="pkh" class="col-sm-2 col-form-label">Nomor PKH</label>
                        <div class="col-sm-4">
                            <input type="text" id="pkh" class="form-control form-control-sm @error('pkh') is-invalid @enderror" wire:model.live="pkh">
                            @error('pkh') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <!-- pkh -->
                    <div class="form-group row">
                        <label for="kip" class="col-sm-2 col-form-label">Nomor KIP</label>
                        <div class="col-sm-4">
                            <input type="text" id="kip" class="form-control form-control-sm @error('kip') is-invalid @enderror" wire:model.live="kip">
                            @error('kip') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="float-left">
                        <a href="{{ $redirectUrl }}{{ Str::contains($redirectUrl, '?') ? '&open=parent' : '?open=parent' }}" class="btn btn-xs btn-outline-dark">
                            Kembali
                        </a>
                    </div>
                    <div class="float-right">
                        <button type="button" class="btn btn-xs btn-danger" wire:click="resetForm">{{ __('Reset') }}</button>
                        <button type="submit" class="btn btn-xs btn-primary">Simpan Data Orang Tua</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

