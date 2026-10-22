<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin default
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@binamarga.go.id',
            'password' => Hash::make('admin12345'),
            'role'     => 'admin',
        ]);

        // User contoh
        User::create([
            'name'     => 'Pengguna Demo',
            'email'    => 'pengguna@binamarga.go.id',
            'password' => Hash::make('pengguna12345'),
            'role'     => 'user',
        ]);
    }
}
