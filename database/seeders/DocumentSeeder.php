<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Document;

class DocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Document::create([
            'name' => 'Pas Foto',
            'instansi_id' => 'Semua Instansi',
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'Kartu Keluarga',
            'instansi_id' => 'Semua Instansi',
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'KTP Orang Tua (Ayah)',
            'instansi_id' => 'Semua Instansi',
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'KTP Orang Tua (Ibu)',
            'instansi_id' => 'Semua Instansi',
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'Akte Kelahiran',
            'instansi_id' => 'Semua Instansi',
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'Ijazah/SKL/Raport Akhir/Undangan',
            'instansi_id' => 8,
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'KIP/PKH/KKS',
            'instansi_id' => 7,
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'Ijazah/SKL',
            'instansi_id' => 5,
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'Ijazah/SKL',
            'instansi_id' => 6,
            'tahun_ajaran_id' => 1,
        ]);

        Document::create([
            'name' => 'Ijazah',
            'instansi_id' => 9,
            'tahun_ajaran_id' => 1,
        ]);
    }
}
