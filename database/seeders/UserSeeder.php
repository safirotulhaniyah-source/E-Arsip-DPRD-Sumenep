<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
 use App\Models\User;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

    User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('admin123'),
        'role' => 'admin'
    ]);

    User::create([
        'name' => 'Sekretaris',
        'email' => 'sekretaris@gmail.com',
        'password' => Hash::make('sekretaris123'),
        'role' => 'sekretaris'
    ]);

    User::create([
        'name' => 'Anggota DPRD',
        'email' => 'anggota@gmail.com',
        'password' => Hash::make('anggota123'),
        'role' => 'anggota'
    ]);

    User::create([
        'name' => 'Pimpinan',
        'email' => 'pimpinan@gmail.com',
        'password' => Hash::make('pimpinan123'),
        'role' => 'pimpinan'
    ]);
}

    }
