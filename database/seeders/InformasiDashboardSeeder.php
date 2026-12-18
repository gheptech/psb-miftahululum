<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\InformasiDashboard;
use App\Models\InformasiDashboardTambahan;


class InformasiDashboardSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        InformasiDashboard::create([
            'judul' => 'INFO PENDAFTARAN',
            'konten' => 'Silahkan melengkapi data dibawah untuk melanjutkan Pendaftaran Santri Baru Tahun 2025 Miftahul Ulum Jogoloyo Demak'
        ]);

        InformasiDashboardTambahan::create([
            'judul' => 'PENGUMUMAN',
            'konten' => 'Uji Potensi Akademik, Pelunasan Daftar Ulang dan Pembekalan MPLS dilaksanakan : Senin, 7 Juli 2025 | 08.00 WIB'
        ]);
    }
}
