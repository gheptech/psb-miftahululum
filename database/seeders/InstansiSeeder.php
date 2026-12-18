<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Instansi;

class InstansiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Instansi::create([
            'judul' => 'PONPES-PUTRA',
            'name' => 'Pondok Pesantren Miftahul Ulum Putra'
        ]);

        Instansi::create([
            'judul' => 'PONPES-PUTRI',
            'name' => 'Pondok Pesantren Miftahul Ulum Putri'
        ]);

        Instansi::create([
            'judul' => 'Mkh-PUTRA',
            'name' => 'Madrasah Khusus Putra'
        ]);

        Instansi::create([
            'judul' => 'Mkh-PUTRI',
            'name' => 'Madrasah Khusus Putri'
        ]);

        Instansi::create([
            'judul' => 'SPM-WUSTHA',
            'name' => 'SPM Miftahul Ulum Wustha'
        ]);

        Instansi::create([
            'judul' => 'SPM-ULYA',
            'name' => 'SPM Miftahul Ulum Ulya'
        ]);

        Instansi::create([
            'judul' => 'SMP',
            'name' => 'SMP Miftahul Ulum Boarding School'
        ]);

        Instansi::create([
            'judul' => 'SMK',
            'name' => 'SMK Miftahul Ulum Boarding School'
        ]);

        Instansi::create([
            'judul' => 'MAHAD-ALY',
            'name' => 'Mahad Aly Miftahul Ulum Demak'
        ]);
    }
}
