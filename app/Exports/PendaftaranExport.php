<?php

namespace App\Exports;

use Carbon\Carbon;
use App\Models\Instansi;
use App\Models\Pendaftaran;
use App\Models\TahunAjaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PendaftaranExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle, WithCustomStartCell
{
    protected $tahunAjaranId;
    protected $tahunAjaranName;
    protected $instansiId;
    protected $instansiName;

    protected function generateColumnLabels($maxColumns = 50) {
        $columns = [];
        for ($i = 0; $i < $maxColumns; $i++) {
            $dividend = $i + 1;
            $columnLabel = '';
            while ($dividend > 0) {
                $modulo = ($dividend - 1) % 26;
                $columnLabel = chr(65 + $modulo) . $columnLabel;
                $dividend = floor(($dividend - $modulo) / 26);
            }
            $columns[] = $columnLabel;
        }
        return $columns;
    }

    public function __construct($tahunAjaranId, $instansiId)
    {
        $this->tahunAjaranId = $tahunAjaranId;
        $this->tahunAjaranName = $tahunAjaranId ? (TahunAjaran::find($tahunAjaranId)?->name ?? 'Semua Tahun Ajaran') : 'Semua Tahun Ajaran';
        $this->instansiId = $instansiId;
        $this->instansiName = $instansiId ? (Instansi::find($instansiId)?->name ?? '-') : 'Semua Lembaga';
    }

    public function collection()
    {
        $query = Pendaftaran::query()
            ->with([
                'jurusan',
                'instansi',
                'biodata.village',
                'biodata.district',
                'biodata.regency',
                'biodata.province',
                'akademik',
                'orangtua',
            ]);

        if ($this->tahunAjaranId) {
            $query->where('tahun_ajaran_id', $this->tahunAjaranId);
        }

        if ($this->instansiId) {
            $query->where('instansi_id', $this->instansiId);
        }

        $pendaftarans = $query->get();

        // Urutkan data setelah di-load dari database per instansi dan per abjad nama santri
        $pendaftarans = $pendaftarans->sortBy([
            ['instansi.name', 'asc'],
            ['no_daftar', 'asc']
        ]);

        // Tambahkan nomor urut pada setiap item
        $pendaftarans->values()->each(function ($pendaftaran, $index) {
            $pendaftaran->no = $index + 1;
        });

        return $pendaftarans->values(); // Menggunakan values() untuk mereset kunci array
    }

    public function headings(): array
    {
        if (!$this->instansiId) {
            return [
                'NO',
                'NO. DAFTAR',
                'NISN',
                'NAMA',
                'LEMBAGA',
                'JURUSAN',
                'TEMPAT LAHIR',
                'TANGGAL LAHIR',
                'JENIS KELAMIN',
                'ALAMAT',
                'ASAL SEKOLAH',
                'ALAMAT ASAL SEKOLAH',
                'NO. KK',
                'NIK ANAK',
                'ANAK KE',
                'NAMA AYAH',
                'NIK AYAH',
                'PEKERJAAN AYAH',
                'NAMA IBU',
                'NIK IBU', 
                'PEKERJAAN IBU',
                'NO HP AYAH',
                'NO HP IBU',
                'CABANG LOMBA',
                'PERINGKAT LOMBA',
                'TAHUN LOMBA',
                'GELOMBANG'
            ];
        }
        return [
            'NO',
            'NO. DAFTAR',
            'NISN',
            'NAMA',
            'JURUSAN',
            'TEMPAT LAHIR',
            'TANGGAL LAHIR',
            'JENIS KELAMIN',
            'ALAMAT',
            'ASAL SEKOLAH',
            'ALAMAT ASAL SEKOLAH',
            'NO. KK',
            'NIK ANAK',
            'ANAK KE',
            'NAMA AYAH',
            'NIK AYAH',
            'PEKERJAAN AYAH',
            'NAMA IBU',
            'NIK IBU', 
            'PEKERJAAN IBU',
            'NO HP AYAH',
            'NO HP IBU',
            'CABANG LOMBA',
            'PERINGKAT LOMBA',
            'TAHUN LOMBA',
            'GELOMBANG'
        ];
    }


    public function map($pendaftaran): array
    {
        $biodata = $pendaftaran->biodata;
        $akademik = $pendaftaran->akademik;
        $orangtua = $pendaftaran->orangtua;

        $tanggalLahir = $biodata?->tanggal_lahir
            ? strtoupper(Carbon::parse($biodata->tanggal_lahir)->locale('id')->translatedFormat('d F Y'))
            : '-';

        $alamatLengkap = $biodata
            ? trim(
                strtoupper($biodata->alamat ?? '')
                . ' RT ' . strtoupper($biodata->rt ?? '-')
                . ' RW ' . strtoupper($biodata->rw ?? '-')
                . ', ' . strtoupper($biodata->village?->name ?? '-')
                . ', ' . strtoupper($biodata->district?->name ?? '-')
                . ', ' . strtoupper($biodata->regency?->name ?? '-')
                . ', ' . strtoupper($biodata->province?->name ?? '-')
            )
            : '-';

        $row = [
            $pendaftaran->no,
            strtoupper($pendaftaran->no_daftar ?? '-'),
            !empty($akademik?->nisn) ? "'" . $akademik->nisn : '-',
            strtoupper($biodata?->name ?? '-'),
        ];

        if (!$this->instansiId) {
            $row[] = strtoupper($pendaftaran->instansi?->name ?? '-');
        }

        return array_merge($row, [
            !empty($pendaftaran->jurusan?->name) ? strtoupper($pendaftaran->jurusan->name) : '-',
            strtoupper($biodata?->tempat_lahir ?? '-'),
            $tanggalLahir,
            strtoupper($biodata?->jenis_kelamin ?? '-'),
            $alamatLengkap,
            strtoupper($akademik?->nama_sekolah_asal ?? '-'),
            strtoupper($akademik?->alamat_sekolah_asal ?? '-'),
            !empty($orangtua?->nomor_kk) ? "'" . $orangtua->nomor_kk : '-',
            !empty($biodata?->nik) ? "'" . $biodata->nik : '-',
            strtoupper($biodata?->anak_ke ?? '-'),
            !empty($orangtua?->nama_ayah) ? strtoupper($orangtua->nama_ayah) : '-',
            !empty($orangtua?->nik_ayah) ? "'" . $orangtua->nik_ayah : '-',
            !empty($orangtua?->pekerjaan_ayah) ? strtoupper($orangtua->pekerjaan_ayah) : '-',
            !empty($orangtua?->nama_ibu) ? strtoupper($orangtua->nama_ibu) : '-',
            !empty($orangtua?->nik_ibu) ? "'" . $orangtua->nik_ibu : '-',
            !empty($orangtua?->pekerjaan_ibu) ? strtoupper($orangtua->pekerjaan_ibu) : '-',
            !empty($orangtua?->phone_ayah) ? strtoupper($orangtua->phone_ayah) : '-',
            !empty($orangtua?->phone_ibu) ? strtoupper($orangtua->phone_ibu) : '-',
            strtoupper($akademik?->cabang_lomba ?? '-'),
            strtoupper($akademik?->peringkat_lomba ?? '-'),
            strtoupper($akademik?->tahun_lomba ?? '-'),
            strtoupper($pendaftaran->gelombang ?? '-'),
        ]);
    }


    public function styles(Worksheet $sheet)
    {
        // Mengatur lebar kolom agar menyesuaikan isinya
        foreach ($this->generateColumnLabels(count($this->headings())) as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Menambahkan judul di atas header
        $sheet->setCellValue('A1', 'CALON PESERTA DIDIK BARU');
        $sheet->mergeCells('A1:B1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(11);

        $tahunAjaranFormatted = str_replace('-', '/', strtoupper($this->tahunAjaranName)); 
        $sheet->setCellValue('A2', 'TAHUN AJARAN ' . $tahunAjaranFormatted);
        $sheet->mergeCells('A2:B2');
        $sheet->getStyle('A2')->getFont()->setBold(true)->setSize(11);

        $sheet->setCellValue('A3', strtoupper($this->instansiName));
        $sheet->mergeCells('A3:B3');
        $sheet->getStyle('A3')->getFont()->setBold(true)->setSize(11);

        $lastColumn = $this->generateColumnLabels(count($this->headings()));
        $finalColumnLetter = end($lastColumn); // misalnya 'AB'

        // Mengatur gaya header pada baris kedua
        $sheet->getStyle('A5:' . $finalColumnLetter . '5')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 11,
            ],
            'alignment' => [
                'vertical' => 'center',
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);

        // Mengatur tinggi baris untuk A5 agar lebih tinggi dari yang lain
        $sheet->getRowDimension(5)->setRowHeight(25); // Sesuaikan angka 30 untuk menentukan tinggi baris yang lebih tinggi dari lainnya

        // Mengatur format kolom D dan E sebagai teks sebelum memasukkan data 
        if (!$this->instansiId) { 
            $sheet->getStyle('E')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('M')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('N')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('O')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('Q')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('T')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('V')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('W')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
        } else { 
            $sheet->getStyle('C')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('L')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('M')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('N')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('P')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('S')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('U')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
            $sheet->getStyle('V')->getNumberFormat()->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_TEXT); 
        }
        
        // Menambahkan border ke seluruh tabel (dari A5 sampai sel terakhir)
        $highestRow = $sheet->getHighestRow();

        // Ambil total kolom dari jumlah headings
        $maxColumnCount = count($this->headings());

        // Ambil kolom terakhir yang benar (misalnya 'AA', 'AB', dsb)
        $lastColumnLetter = $this->generateColumnLabels($maxColumnCount)[$maxColumnCount - 1];

        // Terapkan border ke seluruh area tabel
        $sheet->getStyle('A5:' . $lastColumnLetter . $highestRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                ],
            ],
        ]);

        return [];
    }

    public function startCell(): string
    {
        return 'A5'; // Memulai header dari sel A5
    }

    public function title(): string
    {
        return 'DATA PENDAFTARAN';
    }
}