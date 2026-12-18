<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash; 
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([ 
            'name' => 'GHEPTECH SOLUSINDO', 
            'email' => 'gheptech@gmail.com', 
            'phone' => '085201202582',
            'password' => Hash::make('331501Gp#psb'), 
            'type' => 'adminSystem', 
        ]);

        User::create([ 
            'name' => 'ADMIN SYSTEM', 
            'email' => 'adminsystem@gmail.com', 
            'phone' => '',
            'password' => Hash::make('password'), 
            'type' => 'adminSystem', 
        ]);
    }
}
