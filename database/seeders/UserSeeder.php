<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // Petugas (2 orang)
        User::create([
            'name' => 'Petugas 1',
            'email' => 'petugas1@example.com',
            'password' => Hash::make('password123'),
            'role' => 'officer',
            'phone' => '081234567891',
        ]);

        User::create([
            'name' => 'Petugas 2',
            'email' => 'petugas2@example.com',
            'password' => Hash::make('password123'),
            'role' => 'officer',
            'phone' => '081234567892',
        ]);

        // Peminjam (5 orang)
        $borrowers = [
            ['name' => 'Andi Santoso', 'email' => 'andi@example.com', 'phone' => '081234567893'],
            ['name' => 'Budi Wijaya', 'email' => 'budi@example.com', 'phone' => '081234567894'],
            ['name' => 'Citra Lestari', 'email' => 'citra@example.com', 'phone' => '081234567895'],
            ['name' => 'Dewi Anggraeni', 'email' => 'dewi@example.com', 'phone' => '081234567896'],
            ['name' => 'Eko Prasetyo', 'email' => 'eko@example.com', 'phone' => '081234567897'],
        ];

        foreach ($borrowers as $borrower) {
            User::create([
                'name' => $borrower['name'],
                'email' => $borrower['email'],
                'password' => Hash::make('password123'),
                'role' => 'borrower',
                'phone' => $borrower['phone'],
            ]);
        }

        echo "UserSeeder berhasil dijalankan! (8 user created)\n";
    }
}