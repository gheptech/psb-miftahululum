<x-slot name="title">
    {{ __('Pendaftaran Santri') }}
</x-slot>

<x-slot name="infoPage">
    <span class="text-danger text-xs text-bold text-uppercase">"Pilih Lembaga yang akan didaftar"</span>
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Pendaftaran Santri') }}
</x-slot>

<section class="content">
    <div class="container-fluid">
        <div class="card card-success card-outline">
            <div class="card-header d-flex justify-content-center align-items-center p-2">
                <h3 class="card-title text-bold text-uppercase text-primary text-center">JUMLAH PENDAFTAR YAYASAN PONDOK PESANTREN <br> MIFTAHUL ULUM JOGOLOYO DEMAK {{ $tahunAjaranName }}</h3>
            </div>
            <div class="card-body p-1">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover text-nowrap">
                        <thead>
                            <tr>
                                {{-- <th class="" style="width:5%;">NO.</th> --}}
                                <th class="text-center">LEMBAGA</th>
                                <th class="text-center">PENDING</th>
                                <th class="text-center">DITERIMA</th>
                                <th class="text-center">JUMLAH</th>
                                <th class="text-center">STATUS</th>
                                {{-- <th class="text-center">PENDAFTARAN SANTRI </th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @php 
                                $colors = ['primary', 'success', 'danger', 'info', 'dark', 'secondary'];
                            @endphp
                            @foreach($pendaftaranData as $index => $instansi)
                                <tr>
                                    {{-- <td class="">{{ $index + 1 }}.</td> --}}
                                    <td class="text-uppercase">
                                        <a href="{{ route('form.pendaftaran', ['instansi_id' => $instansi['id'], 'redirectUrl' => route('pendaftaran')]) }}" class="btn btn-xs btn-icon">
                                            <img src="{{ asset('icon/form.png') }}" alt="Form Pendaftaran" width="18" height="18" class="mr-2">
                                                <span class="text-info">
                                                    {{ $instansi['name'] }}
                                                </span>
                                        </a>
                                    </td>
                                    <td class="text-center ">{{ $instansi['total_pending'] != 0 ? $instansi['total_pending'] : '-' }}</td>
                                    <td class="text-center ">{{ $instansi['total_diterima'] != 0 ? $instansi['total_diterima'] : '-' }}</td>
                                    <td class="text-center ">{{ $instansi['total_pendaftar'] != 0 ? $instansi['total_pendaftar'] : '-' }}</td>
                                    <td class="text-center ">
                                        <select title="Status" wire:model.live="status.{{ $instansi['id'] }}" class="form-control form-control-sm mr-2" style="min-width: 120px;"> 
                                            <option value="Dibuka" {{ $instansi['status'] == 'Dibuka' ? 'selected' : '' }}>Dibuka</option> 
                                            <option value="Ditutup" {{ $instansi['status'] == 'Ditutup' ? 'selected' : '' }}>Ditutup</option> 
                                        </select>
                                    </td>
                                    {{-- <td>
                                        <a href="{{ route('form.pendaftaran', ['instansi_id' => $instansi['id']]) }}" class="btn @if($instansi['status'] == 'Ditutup') disabled @endif btn-xs btn-{{ $colors[$index % count($colors)] }} btn-icon" title="{{ $instansi['judul'] }}">
                                            FORM PENDAFTARAN
                                        </a>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>