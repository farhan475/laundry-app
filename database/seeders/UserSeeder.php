<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Outlet;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat Outlet pertama
        $outlet = Outlet::create([
            'nama' => 'Outlet Pusat',
            'alamat' => 'Jl. Merdeka 1',
            'tlp' => '0811'
        ]);

        // Membuat User Admin, Kasir, dan Owner
        User::create([
            'nama' => 'Admin',      // <-- Menggunakan 'nama', bukan 'name'
            'username' => 'admin',      // <-- Menggunakan 'username', bukan 'email'
            'password' => Hash::make('password'),
            'id_outlet' => $outlet->id,
            'role' => 'admin'
        ]);

        User::create([
            'nama' => 'Kasir',
            'username' => 'kasir',
            'password' => Hash::make('password'),
            'id_outlet' => $outlet->id,
            'role' => 'kasir'
        ]);

        User::create([
            'nama' => 'Owner',
            'username' => 'owner',
            'password' => Hash::make('password'),
            'id_outlet' => $outlet->id,
            'role' => 'owner'
        ]);
    }
}