<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class JadwalPendaftaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('jadwal_pendaftaran')->insert([
            [
                'gelombang' => 'Gelombang I',
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-03-31',
                'mode' => 'online/offline',
                'status' => 'selesai',
                'catatan' => 'Periode pendaftaran Gelombang I telah berakhir.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gelombang' => 'Gelombang II',
                'tanggal_mulai' => '2026-04-01',
                'tanggal_selesai' => '2026-06-20',
                'mode' => 'online/offline',
                'status' => 'aktif',
                'catatan' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'gelombang' => 'Gelombang III',
                'tanggal_mulai' => '2026-06-21',
                'tanggal_selesai' => '2026-07-13',
                'mode' => 'online/offline',
                'status' => 'belum_dibuka',
                'catatan' => 'Hanya dibuka jika kuota masih tersedia.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}