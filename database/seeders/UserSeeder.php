<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{


    public function run()
    {
        // Pengawas
        User::create([
            'name' => 'Pengawas',
            'email' => 'pengawas@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'pengawas',
        ]);

        // Daftar kelas lengkap
        $kelasList = [
            'X RPL 1', 'X RPL 2',
            'XI RPL 1', 'XI RPL 2',
            'XII RPL 1', 'XII RPL 2',
            'X TKJ 1', 'X TKJ 2',
            'XI TKJ 1', 'XI TKJ 2',
            'XII TKJ 1', 'XII TKJ 2',
        ];

        foreach ($kelasList as $kelas) {
            User::create([
                'name' => $kelas,
                'email' => strtolower(str_replace([' ', 'RPL', 'TKJ'], ['', 'rpl', 'tkj'], $kelas)) . '@gmail.com',
                'password' => Hash::make('password'),
                'role' => 'kelas',
                'kelas' => $kelas,
            ]);
        }
    }

}
