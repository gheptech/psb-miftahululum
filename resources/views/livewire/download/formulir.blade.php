<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran</title>
    <style>
        @page {
            size: A4;
            margin: 5mm 10mm; /* Mengurangi margin atas dan bawah */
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
            margin: 10px 20px; /* Mengurangi margin atas */
        }
        .center-title {
            text-align: center;
            font-weight: bold;
            margin: 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table td {
            padding-top: 6px;
        }
        .data-table td:first-child {
            white-space: nowrap;
        }
        .right-aligned {
            text-align: right;
        }
        .signature-table td {
            padding-top: 0px;
            text-align: center;
            vertical-align: bottom;
        }
        .signature-table img {
            margin-top: 0px;
            width: 80px;
            height: auto;
        }
        .judul { 
            margin-bottom: 5px;
            font-size: 12px;
        }
        .text-uppercase { text-transform: uppercase; /* Mengubah teks menjadi huruf besar semua */
        }
    </style>
</head>
<body>
    <!-- Header Image -->
    <div class="header">
        @if ($header && $header->image_path)
            <img src="{{ public_path('storage/' . $header->image_path) }}" alt="Header Image" style="width: 100%; height: auto;">
        @endif
    </div>

    <div class="content">
        <h3 class="center-title" style="margin-bottom: 10px;">FORMULIR/TANDA BUKTI PENDAFTARAN SANTRI BARU</h3>
        <table class="data-table">
            <tr>
                <td>Nomor Pendaftaran</td>
                <td>:</td>
                <td colspan="3">{{ $no_daftar ?? '-' }}</td>
            </tr>
            <tr>
                <td colspan="5"><strong class="judul">DATA PENDAFTAR</strong></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $biodata->name ?? '-' }}</td>
            </tr>
            <tr>
                <td>NISN</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $nisn ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tempat Tgl. Lahir</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $tanggalLahir ?? '-' }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $biodata->jenis_kelamin ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $biodata->alamat ?? '-' }}</td>
            </tr>
            <tr>
                <td><div style="margin-left: 50px;">RT/RW</div></td>
                <td>:</td>
                <td class="text-uppercase">{{ $biodata->rt ?? '-' }}/{{ $biodata->rw ?? '-' }}</td>
                <td>Kelurahan</td>
                <td class="text-uppercase">: {{ $village->name ?? '-' }}</td>
            </tr>
            <tr>
                <td><div style="margin-left: 50px;">Kecamatan</div></td>
                <td>:</td>
                <td class="text-uppercase">{{ $district->name ?? '-' }}</td>
                <td>Kabupaten</td>
                <td class="text-uppercase">: {{ $regency->name ?? '-' }}</td>
            </tr>
            <tr>
                <td><div style="margin-left: 50px;">Provinsi</div></td>
                <td>:</td>
                <td class="text-uppercase">{{ $province->name ?? '-' }}</td>
                <td>Kode Pos</td>
                <td class="text-uppercase">: {{ $biodata->kode_pos ?? '-' }}</td>
            </tr>
            <tr>
                <td>Sekolah Asal</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $nama_sekolah_asal ?? '-' }}</td>
            </tr>
            <tr>
                <td>Alamat Sekolah Asal</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $alamat_sekolah_asal ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nomor Telepon/WA</td>
                <td>:</td>
                <td colspan="3" class="text-uppercase">{{ $biodata->phone ?? '-' }}</td>
            </tr>
            <tr>
                @if($pendaftaran->jurusan_id) 
                    <td>Program Keahlian ({{ $instansi->judul ?? '-' }})</td>
                    <td>:</td>
                    <td colspan="3" class="text-uppercase">{{ $jurusan->name ?? '-' }}</td>
                @else 
                    <td>Lembaga</td>
                    <td>:</td>
                    <td colspan="3" class="text-uppercase">{{ $instansi->name ?? '-' }} </td>
                @endif
            </tr>
            <tr>
                <td colspan="5"><strong class="judul">DATA PENDUDUK</strong></td>
            </tr>

            <tr>
                <td>NIK</td>
                <td>:</td>
                <td class="text-uppercase">{{ $biodata->nik ?? '-' }}</td>
                <td>No. KK</td>
                <td class="text-uppercase">: {{ $orangTua->nomor_kk ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Ayah</td>
                <td>:</td>
                <td class="text-uppercase">{{ $orangTua->nama_ayah ?? '-' }}</td>
                <td>Telp Ayah</td>
                <td class="text-uppercase">: {{ $orangTua->phone_ayah ?? '-' }}</td>
            </tr>
            <tr>
                <td>Nama Ibu</td>
                <td>:</td>
                <td class="text-uppercase">{{ $orangTua->nama_ibu ?? '-' }}</td>
                <td>Telp Ibu</td>
                <td class="text-uppercase">: {{ $orangTua->phone_ibu ?? '-' }}</td>
            </tr>

            <tr>
                <td colspan="5"><strong class="judul">BERKAS DAN STATUS</strong></td>
            </tr>
            <tr>
                <td>Berkas Persyaratan</td>
                <td>:</td>
                <td colspan="3">{{ $pendaftaran->document ?? '' }} {{ $pendaftaran->daftar_ulang ?? 'Menunggu Validasi' }}</td>
            </tr>
            <tr>
                <td>Pembayaran</td>
                <td>:</td>
                <td colspan="3">{{ $pendaftaran->payment ?? 'Menunggu Verifikasi' }}</td>
            </tr>
            <tr>
                <td>Status</td>
                <td>:</td>
                <td colspan="3">
                    <b>{{ $pendaftaran->status }}</b>
                </td>
            </tr>
        </table>

        <table class="data-table signature-table" style="margin-top: 30px; width: 100%;">
            <tr>
                <td style="text-align: center;">Panitia PSB</td>
                <td></td>
                <td style="text-align: center;">
                {{ $tanggalFormat }}<br>
                Calon Santri Baru
                </td>
            </tr>
            <tr>
                <td style="width: 30%; text-align: center;">
                @if ($tandaTangan && $tandaTangan->image_path)
                    <img src="{{ public_path('storage/' . $tandaTangan->image_path) }}" alt="Tanda Tangan" style="width: 80px;">
                @else
                    -
                @endif
                <br>
                {{ $tandaTangan->judul ?? '-' }}
                </td>
                <td style="width: 40%; text-align: center;">
                    <div style="width: 80px; height: 100px; border: 1px solid #000; display: inline-block; position: relative; font-size: 10px;">
                        <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);">
                        FOTO<br>3X4
                        </div>
                    </div>
                </td>
                <td style="width: 30%; text-align: center;" class="text-uppercase">
                {{ $biodata->name ?? '-' }}
                </td>
            </tr>
        </table>

        @php
        // Fungsi untuk memeriksa dan mengganti kata "Diterima" dengan versi tebal
            function highlightDiterima($content) {
                return preg_replace('/(Diterima)/i', '<span style="font-weight: bold;">$1</span>', $content);
            }
        @endphp

        <ul style="margin-top: 30px; padding-left: 5px; list-style-type: none;">
            @foreach ($catatans as $catatan)
                <li style="position: relative; padding-left: 10px; padding-top: 10px;">
                    <span style="position: absolute; left: 0;">-</span>
                    {!! highlightDiterima($catatan->konten ?? '-') !!}

                    @php
                        $subItems = explode("\n", trim($catatan->sub_konten ?? ''));
                    @endphp

                    @if ($catatan->sub_konten && count(array_filter($subItems)))
                        <ol style="margin-left: 15px; padding-left: 0;">
                            @foreach ($subItems as $item)
                            <li>{!! highlightDiterima($item) !!}</li>
                            @endforeach
                        </ol>
                    @endif
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>
