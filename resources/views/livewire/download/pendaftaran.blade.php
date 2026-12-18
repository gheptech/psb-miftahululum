<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <title>Rekap PSB</title>
    <style>
        @page {
            size: A4;
            margin: 10mm 20mm;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .content {
            margin: 10px 20px;
        }
        .center-title {
            text-align: center;
            font-weight: bold;
            margin: 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-transform: uppercase;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 6px;
        }
        .data-table th {
            background-color: #f8f8f8;
            /* text-align: center; */
        }
        .center {
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #000;
            padding: 4px; /* Memperkecil padding agar lebih rapat */
            /* text-align: center; */
        }
        th {
            background-color: #f8f8f8;
        }
        .no-border-right {
            border-right: none;
        }
        .no-border-left {
            border-left: none;
        }
        .no-border-top {
            border-top: none;
        }
        .no-border-bottom {
            border-bottom: none;
        }
        .rekap-table {
            width: 70%;
            margin-right: 2%;
            float: left;
        }
        .signature-table {
            width: calc(28% - 10px); /* Lebar berdasarkan panjang teks tanda tangan */
            float: right;
            border: none; /* Menghilangkan semua border */
        }
        .signature-table td {
            border: none; /* Menghilangkan semua border pada <td> */
        }
        .signature-table img {
            width: 50px; /* Mengecilkan gambar */
            height: auto;
        }
        .judul {
            margin-bottom: 5px;
        }
        .text-uppercase {
            text-transform: uppercase;
            white-space: nowrap; /* Menghindari teks terpotong */
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
        .right-align {
            text-align: right;
        }
    </style>
  </head>
  <body>
    <div class="header">
        @if ($header && $header->image_path)
            <img src="{{ public_path('storage/' . $header->image_path) }}" alt="Header Image" style="width: 100%; height: auto;">
        @endif
    </div>
    <div class="content">
        <h3 class="center-title" style="margin-bottom: 10px; text-transform: uppercase;">DATA PENDAFTARAN SANTRI BARU {{ $tahunAjaran }} <br> {{ $instansiName }}</h3>
    </div>
    <table class="data-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Santri</th>
                <th>Lembaga</th>
                <th>Jurusan</th>
                <th>Kelamin</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pendaftarans as $index => $pendaftaran)
            <tr>
                <td>{{ $index + 1 }}.</td>
                <td>{{ $pendaftaran->biodata->name }}</td>
                <td>{{ $pendaftaran->instansi->judul }}</td>
                <td>{{ $pendaftaran->jurusan->name ?? '-' }}</td>
                <td>{{ $pendaftaran->biodata->jenis_kelamin == 'Laki-laki' ? 'L' : ($pendaftaran->biodata->jenis_kelamin == 'Perempuan' ? 'P' : '-') }}</td>
                <td>{{ $pendaftaran->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="clearfix">
        <p style="float: right;">Update: {{ date('d/m/Y') }}</p> <br>
        <p style="float: left;">REKAP PSB  {{ $instansiId ? '- '. $instansiName : $tahunAjaran }}</p>
    </div>
    
    <div class="clearfix">
        <div class="rekap-table" style="width: 60%; float: left;">
            <table>
                @if($instansiId)
                    <tr>
                        <td rowspan="2" class="text-center" style="padding: 0 2px; white-space: nowrap;">
                            @if($jurusanName != null)
                            Program Keahlian
                            @else
                            Lembaga
                            @endif
                        </td>
                        <td colspan="3" class="no-border-bottom" style="padding: 0;">Pendaftar</td>
                        <td colspan="3" class="no-border-bottom" style="padding: 0;">Pending</td>
                        <td colspan="3" class="no-border-bottom" style="padding: 0;">Diterima</td>
                    </tr>
                    
                    <tr>
                        <td class="no-border-right no-border-top" style="padding: 0;">P</td>
                        <td class="no-border-right no-border-left no-border-top" style="padding: 0;">L</td>
                        <td class="no-border-left no-border-top" style="padding: 0;">JML</td>
                        <td class="no-border-right no-border-top" style="padding: 0;">P</td>
                        <td class="no-border-right no-border-left no-border-top" style="padding: 0;">L</td>
                        <td class="no-border-left no-border-top" style="padding: 0;">JML</td>
                        <td class="no-border-right no-border-top" style="padding: 0;">P</td>
                        <td class="no-border-right no-border-left no-border-top" style="padding: 0;">L</td>
                        <td class="no-border-left no-border-top" style="padding: 0;">JML</td>
                    </tr>
                        @foreach($rekap as $jurusan => $data) 
                            <tr> 
                                <td style="padding: 0 2px; text-align: left;">{{ $jurusan ? $jurusan : $instansiName }}</td> 
                                <td class="no-border-right" style="padding: 0;">{{ $data['P'] > 0 ? $data['P'] : '-' }}</td> 
                                <td class="no-border-right no-border-left" style="padding: 0;">{{ $data['L'] > 0 ? $data['L'] : '-' }}</td> 
                                <td class="no-border-left" style="padding: 0;">{{ $data['total'] > 0 ? $data['total'] : '-' }}</td> 

                                <td class="no-border-right no-border-top" style="padding: 0;">{{ $data['pendingP'] > 0 ? $data['pendingP'] : '-' }}</td>
                                <td class="no-border-right no-border-left no-border-top" style="padding: 0;">{{ $data['pendingL'] > 0 ? $data['pendingL'] : '-' }}</td>
                                <td class="no-border-left no-border-top" style="padding: 0;">{{ $data['pendingTotal'] > 0 ? $data['pendingTotal'] : '-' }}</td>

                                <td class="no-border-right no-border-top" style="padding: 0;">{{ $data['diterimaP'] > 0 ? $data['diterimaP'] : '-' }}</td>
                                <td class="no-border-right no-border-left no-border-top" style="padding: 0;">{{ $data['diterimaL'] > 0 ? $data['diterimaL'] : '-' }}</td>
                                <td class="no-border-left no-border-top" style="padding: 0;">{{ $data['diterimaTotal'] > 0 ? $data['diterimaTotal'] : '-' }}</td>
                            </tr> 
                        @endforeach

                        @if ($jurusanName)
                            <tr> 
                                <td style="padding: 0 2px; text-align: left;"></td> 
                                <td class="no-border-right" style="padding: 0;">{{ $totalP > 0 ? $totalP : '-' }}</td> 
                                <td class="no-border-right no-border-left" style="padding: 0;">{{ $totalL > 0 ? $totalL : '-' }}</td> 
                                <td class="no-border-left" style="padding: 0;">{{ $totalAll > 0 ? $totalAll : '-' }}</td> 
        
                                <td class="no-border-right" style="padding: 0;">{{ $totalPendingP > 0 ? $totalPendingP : '-' }}</td> 
                                <td class="no-border-right no-border-left" style="padding: 0;">{{ $totalPendingL > 0 ? $totalPendingL : '-' }}</td> 
                                <td class="no-border-left" style="padding: 0;">{{ $totalPendingAll > 0 ? $totalPendingAll : '-' }}</td> 
        
                                <td class="no-border-right" style="padding: 0;">{{ $totalDiterimaP > 0 ? $totalDiterimaP : '-' }}</td> 
                                <td class="no-border-right no-border-left" style="padding: 0;">{{ $totalDiterimaL > 0 ? $totalDiterimaL : '-' }}</td> 
                                <td class="no-border-left" style="padding: 0;">{{ $totalDiterimaAll > 0 ? $totalDiterimaAll : '-' }}</td> 
                            </tr> 
                        @endif
                @else
                    <tr>
                        <td rowspan="2" class="text-center" style="padding: 0 2px; white-space: nowrap;">Lembaga</td>
                        <td colspan="3" class="no-border-bottom" style="padding: 0;">Pendaftar</td>
                        <td colspan="3" class="no-border-bottom" style="padding: 0;">Pending</td>
                        <td colspan="3" class="no-border-bottom" style="padding: 0;">Diterima</td>
                    </tr>
                    
                    <tr>
                        <td class="no-border-right no-border-top" style="padding: 0;">P</td>
                        <td class="no-border-right no-border-left no-border-top" style="padding: 0;">L</td>
                        <td class="no-border-left no-border-top" style="padding: 0;">JML</td>
                        <td class="no-border-right no-border-top" style="padding: 0;">P</td>
                        <td class="no-border-right no-border-left no-border-top" style="padding: 0;">L</td>
                        <td class="no-border-left no-border-top" style="padding: 0;">JML</td>
                        <td class="no-border-right no-border-top" style="padding: 0;">P</td>
                        <td class="no-border-right no-border-left no-border-top" style="padding: 0;">L</td>
                        <td class="no-border-left no-border-top" style="padding: 0;">JML</td>
                    </tr>
                    @foreach($rekapInstansi as $instansi => $data) 
                        <tr> 
                            <td style="padding: 0 2px; text-align: left;">{{ $instansi }}</td> 
                            <td class="no-border-right" style="padding: 0;">{{ $data['P'] > 0 ? $data['P'] : '-' }}</td> 
                            <td class="no-border-right no-border-left" style="padding: 0;">{{ $data['L'] > 0 ? $data['L'] : '-' }}</td> 
                            <td class="no-border-left" style="padding: 0;">{{ $data['total'] > 0 ? $data['total'] : '-' }}</td> 

                            <td class="no-border-right no-border-top" style="padding: 0;">{{ $data['pendingP'] > 0 ? $data['pendingP'] : '-' }}</td>
                            <td class="no-border-right no-border-left no-border-top" style="padding: 0;">{{ $data['pendingL'] > 0 ? $data['pendingL'] : '-' }}</td>
                            <td class="no-border-left no-border-top" style="padding: 0;">{{ $data['pendingTotal'] > 0 ? $data['pendingTotal'] : '-' }}</td>

                            <td class="no-border-right no-border-top" style="padding: 0;">{{ $data['diterimaP'] > 0 ? $data['diterimaP'] : '-' }}</td>
                            <td class="no-border-right no-border-left no-border-top" style="padding: 0;">{{ $data['diterimaL'] > 0 ? $data['diterimaL'] : '-' }}</td>
                            <td class="no-border-left no-border-top" style="padding: 0;">{{ $data['diterimaTotal'] > 0 ? $data['diterimaTotal'] : '-' }}</td>
                        </tr> 
                    @endforeach
                    <tr> 
                        <td style="padding: 0 2px; text-align: left;"></td> 
                        <td class="no-border-right" style="padding: 0;">{{ $totalInstansiP > 0 ? $totalInstansiP : '-' }}</td> 
                        <td class="no-border-right no-border-left" style="padding: 0;">{{ $totalInstansiL > 0 ? $totalInstansiL : '-' }}</td> 
                        <td class="no-border-left" style="padding: 0;">{{ $totalInstansiAll > 0 ? $totalInstansiAll : '-' }}</td> 

                        <td class="no-border-right" style="padding: 0;">{{ $totalInstansiPendingP > 0 ? $totalInstansiPendingP : '-' }}</td> 
                        <td class="no-border-right no-border-left" style="padding: 0;">{{ $totalInstansiPendingL > 0 ? $totalInstansiPendingL : '-' }}</td> 
                        <td class="no-border-left" style="padding: 0;">{{ $totalInstansiPendingAll > 0 ? $totalInstansiPendingAll : '-' }}</td> 

                        <td class="no-border-right" style="padding: 0;">{{ $totalInstansiDiterimaP > 0 ? $totalInstansiDiterimaP : '-' }}</td> 
                        <td class="no-border-right no-border-left" style="padding: 0;">{{ $totalInstansiDiterimaL > 0 ? $totalInstansiDiterimaL : '-' }}</td> 
                        <td class="no-border-left" style="padding: 0;">{{ $totalInstansiDiterimaAll > 0 ? $totalInstansiDiterimaAll : '-' }}</td> 
                    </tr> 
                @endif
            </table>
        </div>
    
        <div class="signature-table" style="width: 30%; float: right;">
            <table>
                <tr>
                    <td>
                        Panitia PSB
                    </td>
                </tr>
                <tr>
                    <td class="text-uppercase">
                        @if ($tandaTangan && $tandaTangan->image_path)
                        <img src="{{ public_path('storage/' . $tandaTangan->image_path) }}" alt="Tanda Tangan" style="width: 40px;">
                    @else
                        -
                    @endif
                    <br>
                    {{ $tandaTangan->judul ?? '-' }}
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
