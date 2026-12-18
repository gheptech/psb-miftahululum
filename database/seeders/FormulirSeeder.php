<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FormulirHeader;
use App\Models\FormulirTandaTangan;

class FormulirSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FormulirHeader::create([
            'judul' => 'HEADER FORMULIR',
            'image_path' => 'headers/Qg7eV18LZ6Srh0vdxrXPNiUqD3ibBhw7VfxadzOI.png'
        ]);

        FormulirTandaTangan::create([
            'judul' => 'ARIF LUTHFIL HAKIM, S.T.',
            'image_path' => 'tandaTangans/MedxY0Nxob9iLajbkYo1giQ92BahGp1yvntipvLI.png'
        ]);
    }
}
