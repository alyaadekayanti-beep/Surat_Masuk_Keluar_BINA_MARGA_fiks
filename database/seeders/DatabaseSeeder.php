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
        User::firstOrCreate(
            ['email' => 'admin@binamarga.go.id'],
            [
                'name'     => 'Administrator',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
            ]
        );

        // User contoh
        User::firstOrCreate(
            ['email' => 'pengguna@binamarga.go.id'],
            [
                'name'     => 'Pengguna Demo',
                'password' => Hash::make('pengguna12345'),
                'role'     => 'user',
            ]
        );

        // Seed data ruangan
        $this->call(RuanganSeeder::class);
    }
}

