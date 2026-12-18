<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Payment::create([
            'name' => 'BRI - 001601002927308  a.n SMK Miftahul Ulum Boarding School',
            'instansi_id' => 8,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'BRI - 001601127972505 a.n. Umi Latifah (setelah Transfer, Konfirmasi 0895383158174)',
            'instansi_id' => 7,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'Silahkan melakukan pembayaran ke lembaga formal',
            'instansi_id' => 1,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'BRI - 001601002954305 a.n. Madrasah Miftahul Ulum',
            'instansi_id' => 5,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'Silahkan melakukan pembayaran ke lembaga formal',
            'instansi_id' => 2,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'BRI - 001601002954305 a.n. Madrasah Miftahul Ulum',
            'instansi_id' => 6,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'Silahkan melakukan pembayaran ke lembaga formal',
            'instansi_id' => 3,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'Silahkan melakukan pembayaran ke lembaga formal',
            'instansi_id' => 4,
            'tahun_ajaran_id' => 1,
        ]);

        Payment::create([
            'name' => 'Pembayaran ke 2 BRI - 001601127972505',
            'instansi_id' => 7,
            'tahun_ajaran_id' => 1,
        ]);
    }
}
