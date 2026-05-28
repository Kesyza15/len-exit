<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin HCS',
            'email' => 'hcs@len.com',
            'password' => Hash::make('12345678'),
            'role' => 'hcs',
        ]);

        $mentor = User::create([
            'name' => 'Mentor 1',
            'email' => 'mentor1@len.com',
            'password' => Hash::make('12345678'),
            'role' => 'mentor',
        ]);

        User::create([
            'name' => 'Peserta 1',
            'email' => 'peserta1@len.com',
            'password' => Hash::make('12345678'),
            'role' => 'peserta',
            'nomor_absensi' => 'P00001',
            'mentor_id' => $mentor->id,
            'instansi' => 'Universitas Telkom',
        ]);

        User::create([
            'name' => 'Satpam 1',
            'email' => 'satpam1@len.com',
            'password' => Hash::make('12345678'),
            'role' => 'satpam',
        ]);
    }
}