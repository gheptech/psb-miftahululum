<x-slot name="title">
    {{ __('Data Pendaftaran') }}
</x-slot>

<x-slot name="breadcrumb">
    {{ __('Data Pendaftaran') }}
</x-slot>

<section class="content">
    <style>
        /* Desktop tetap tabel biasa */
        .table-hover tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.08);
            transition: background-color 0.2s ease;
        }
        .table-primary {
            background-color: #f0f4ff !important;
        }

        /* Mobile stacked table */
        @media (max-width: 767.98px) {
            .modern-table thead {
                display: none;
            }
            .modern-table, 
            .modern-table tbody, 
            .modern-table tr, 
            .modern-table td {
                display: block;
                width: 100%;
            }
            .modern-table tr {
                margin-bottom: 1rem;
                border: 1px solid #dee2e6;
                border-radius: 8px;
                padding: 0.5rem;
                box-shadow: 0 2px 6px rgba(0,0,0,0.05);
            }
            .modern-table td {
                text-align: left;
                padding: 0.5rem;
                border: none;
            }
            .modern-table td::before {
                content: attr(data-label);
                font-weight: 600;
                display: block;
                color: #555;
                margin-bottom: 2px;
            }
        }
    </style>
    <div class="container-fluid">
        <div class="table-responsive">
            <table class="table table-sm table-striped table-hover align-middle modern-table">
                <thead class="table-primary text-dark">
                    <tr class="text-center">
                        <th>NO.</th>
                        <th>NO PENDAFTARAN</th>
                        <th>NIK</th>
                        <th>NAMA</th>
                        <th>LEMBAGA</th>
                        <th>TANGGAL DAFTAR</th>
                        <th>STATUS</th>
                        <th>DOWNLOAD</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftarans as $index => $pendaftaran)
                        <tr>
                            <td data-label="No.">{{ $index + 1 }}</td>
                            <td data-label="No Pendaftaran">{{ $pendaftaran->no_daftar }}</td>
                            <td data-label="NIK">{{ $pendaftaran->biodata?->nik ?? '-' }}</td>
                            <td data-label="Nama">
                                <a href="{{ route('resume.santri', ['userId' => $pendaftaran->user_id]) }}" 
                                    class="text-primary fw-semibold">
                                    {{ $pendaftaran->biodata ? $pendaftaran->biodata->name : '-' }}
                                </a>
                            </td>
                            <td data-label="Lembaga">{{ $pendaftaran->instansi?->name ?? '-' }}</td>
                            <td data-label="Tanggal Daftar">{{ $pendaftaran->created_at->locale('id')->translatedFormat('d F Y') }}</td>
                            <td data-label="Status">
                                @if ($pendaftaran->status == 'Pending')
                                    <span class="badge bg-warning text-dark"><i class="fas fa-hourglass-half"></i> Pending</span>
                                @elseif ($pendaftaran->status == 'Diterima')
                                    <span class="badge bg-success"><i class="fas fa-check-circle"></i> Diterima</span>
                                @else
                                    <span class="badge bg-secondary"><i class="fas fa-question-circle"></i> {{ $pendaftaran->status }}</span>
                                @endif
                            </td>
                            <td data-label="Download">
                                <a href="javascript:void(0)"  
                                        title="Download Formulir"  
                                        class="text-primary d-flex align-items-center"  
                                        wire:click.prevent="downloadFormulirPdf({{ $pendaftaran->id }})">
                                            <img src="{{ asset('icon/download.png') }}"  
                                                alt="Download"  
                                                class="img-fluid me-2"  
                                                width="16" height="16">
                                            <span>Download Formulir</span>
                                    </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">
                                Data pendaftaran belum tersedia.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

