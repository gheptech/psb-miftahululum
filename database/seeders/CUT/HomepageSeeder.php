<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\HomepageInfo;
use App\Models\HomepageJadwal;
use App\Models\HomepageTempat;
use App\Models\HomepageVideo;

class HomepageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HomepageInfo::create([
            'judul' => 'PANITIA PSB',
            'konten' => '085325121910'
        ]);

        HomepageJadwal::create([
            'judul' => 'Gelombang I (online / offline)',
            'konten' => '27 DESEMBER 2024 - 20 JANUARI 2025'
        ]);

        HomepageTempat::create([
            'judul' => 'SEKRETARIAT',
            'konten' => 'Jl.P.Diponegoro No.17 Jogoloyo Wonosalam Demak Jawa Tengah | Kode Pos : 59571'
        ]);

        HomepageVideo::create([
            'judul' => 'PROFIL SMK MIFTAHUL ULUM BOARDING SCHOOL',
            'url' => 'https://www.youtube.com/embed/ssToNT5l_Lg?si=-GjI_ZOa7rumJoqO'
        ]);
    }
}
