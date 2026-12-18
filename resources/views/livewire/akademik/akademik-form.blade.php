<x-slot name="title">
    {{ __('Data Akademik') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Data Akademik') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header text-center d-flex flex-column align-items-center">
                <h3 class="card-title text-bold text-uppercase">
                    <i class="fas fa-edit"></i> {{ __('Form Data Akademik') }}
                </h3>
                <p class=" font-italic">
                    <span class="text-muted">Pastikan data yang diisi sudah benar sebelum melakukan submit! (</span>
                    <span class="text-danger text-bold"><code class="text-danger text-sm text-bold">*</code></span>
                    <span class="text-muted"> ) harus diisi</span>
                </p>
            </div>
            <form class="form-horizontal" wire:submit.prevent="save">
                <div class="card-body">
                    {{-- NISN --}}
                    <div class="form-group row">
                        <label for="nisn" class="col-sm-2 col-form-label">NISN <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" id="nisn" class="form-control form-control-sm @error('nisn') is-invalid @enderror" wire:model.live="nisn" placeholder="Masukkan NISN">
                            @error('nisn') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>  

                    <!-- Sekolah Asal -->
                    <div class="form-group row">
                        <label for="sekolah_asal" class="col-sm-2 col-form-label">Sekolah Asal <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <select id="sekolah_asal" class="form-control form-control-sm @error('sekolah_asal') is-invalid @enderror" wire:model.live="sekolah_asal" required>
                                <option value="">Pilih Sekolah Asal</option>
                                <option value="PAUD/TK">PAUD/TK</option>
                                <option value="SD">SD</option>
                                <option value="MI">MI</option>
                                <option value="SMP">SMP</option>
                                <option value="MTs">MTs</option>
                                <option value="SMA">SMA</option>
                                <option value="SMK">SMK</option>
                                <option value="MA">MA</option>
                                <option value="Pondok Pesantren">Pondok Pesantren</option>
                                <option value="Tak sekolah">Tak sekolah</option>
                            </select>
                            @error('sekolah_asal') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="nama_sekolah_asal" class="col-sm-2 col-form-label">Nama Sekolah Asal <span class="text-red">*</span></label>
                        <div class="col-sm-6">
                            <input type="text" id="nama_sekolah_asal" class="form-control form-control-sm @error('nama_sekolah_asal') is-invalid @enderror" wire:model.live="nama_sekolah_asal" {{ $sekolah_asal === 'Tak sekolah' ? 'disabled' : 'required' }} placeholder="ex: SMP MIFTAHUL ULUM BOARDING SCHOOL">
                            @error('nama_sekolah_asal') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>                    

                    <div class="form-group row">
                        <label for="alamat_sekolah_asal" class="col-sm-2 col-form-label">Alamat Sekolah Asal <span class="text-red">*</span></label>
                        <div class="col-sm-10">
                            <textarea id="alamat_sekolah_asal" rows="2" class="form-control form-control-sm @error('alamat_sekolah_asal') is-invalid @enderror" wire:model.live="alamat_sekolah_asal" {{ $sekolah_asal === 'Tak sekolah' ? 'disabled' : 'required' }} placeholder="-"></textarea>
                            @error('alamat_sekolah_asal') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="skhun" class="col-sm-4 col-form-label">NO SKHUN</label>
                                <div class="col-sm-8">
                                    <input type="text" id="skhun" class="form-control form-control-sm @error('skhun') is-invalid @enderror" wire:model.live="skhun" @if($sekolah_asal === 'Tak sekolah') disabled @endif placeholder="-">
                                    @error('skhun') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="tahun_lulus" class="col-sm-4 col-form-label">Tahun Lulus <span class="text-red">*</span></label>
                                <div class="col-sm-8">
                                    <input type="text" id="tahun_lulus" class="form-control form-control-sm @error('tahun_lulus') is-invalid @enderror" wire:model.live="tahun_lulus" {{ $sekolah_asal === 'Tak sekolah' ? 'disabled' : 'required' }} placeholder="ex: 2022">
                                    @error('tahun_lulus') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-12 mb-3">
                        <span class="text-bold text-primary">
                            Informasi Prestasi Calon Santri
                        </span>
                    </div>

                    <hr />

                    <!-- Cabang Lomba -->
                    <div class="form-group row">
                        <label for="cabang_lomba" class="col-sm-2 col-form-label">Cabang Lomba</label>
                        <div class="col-sm-10">
                            <input type="text" id="cabang_lomba" class="form-control form-control-sm @error('cabang_lomba') is-invalid @enderror" wire:model.live="cabang_lomba">
                            @error('cabang_lomba') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label class="col-sm-2 col-form-label" for="peringkat_lomba">Peringkat Lomba @if(!empty($cabang_lomba)) <span class="text-red">*</span> @endif</label>
                        <div class="col-sm-10">
                            <div class="form-check form-check-inline">
                                <input id="Kecamatan" class="form-check-input" type="radio" wire:model.live="peringkat_lomba" value="Kecamatan" {{ empty($cabang_lomba) ? 'disabled' : 'required' }}>
                                <label for="Kecamatan" class="form-check-label">Kecamatan</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="Kabupaten" class="form-check-input" type="radio" wire:model.live="peringkat_lomba" value="Kabupaten" {{ empty($cabang_lomba) ? 'disabled' : 'required' }}>
                                <label for="Kabupaten" class="form-check-label">Kabupaten</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="Provinsi" class="form-check-input" type="radio" wire:model.live="peringkat_lomba" value="Provinsi" {{ empty($cabang_lomba) ? 'disabled' : 'required' }}>
                                <label for="Provinsi" class="form-check-label">Provinsi</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="Nasional" class="form-check-input" type="radio" wire:model.live="peringkat_lomba" value="Nasional" {{ empty($cabang_lomba) ? 'disabled' : 'required' }}>
                                <label for="Nasional" class="form-check-label">Nasional</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input id="Tidak ada" class="form-check-input" type="radio" wire:model.live="peringkat_lomba" value="Tidak ada" {{ empty($cabang_lomba) ? 'disabled' : 'required' }}>
                                <label for="Tidak ada" class="form-check-label">Tidak Ada</label>
                            </div>
                            <div class="w-100">
                                @error('peringkat_lomba') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-group row">
                        <label for="tahun_lomba" class="col-sm-2 col-form-label">Tahun Lomba @if(!empty($cabang_lomba)) <span class="text-red">*</span> @endif</label>
                        <div class="col-sm-3">
                            <input type="text" id="tahun_lomba" class="form-control form-control-sm @error('tahun_lomba') is-invalid @enderror"  wire:model.live="tahun_lomba" {{ empty($cabang_lomba) ? 'value="" disabled' : 'required' }}>
                            @error('tahun_lomba') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    
                </div>
                <div class="card-footer">
                    <div class="float-left">
                        <a href="{{ $redirectUrl }}{{ Str::contains($redirectUrl, '?') ? '&open=academic' : '?open=academic' }}" class="btn btn-xs btn-outline-dark">
                            Kembali
                        </a>
                    </div>
                    <div class="float-right">
                        <button type="button" class="btn btn-xs btn-danger" wire:click="resetForm">{{ __('Reset') }}</button>
                        <button type="submit" class="btn btn-xs btn-primary">Simpan Data Akademik</button>
                    </div>
                </div> 
            </form>
        </div>
    </div>
</section>