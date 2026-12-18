<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jurusan;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Jurusan::create([
            'judul' => 'TKRO',
            'name' => 'TEKNIK KENDARAAN RINGAN OTOMOTIF',
            'instansi_id' => '8'
        ]);

        Jurusan::create([
            'judul' => 'BP',
            'name' => 'BROADCASTING DAN PERFILMAN',
            'instansi_id' => '8'
        ]);
    }
}
