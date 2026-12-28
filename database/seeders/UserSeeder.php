<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // PENTING: ganti kedua password ini sebelum website online.
        // Menjalankan seeder lagi akan mengembalikan password ke nilai di bawah.
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Administrator',
            'email' => 'admin@yapimbalige.test',
            'password' => 'admin12345', // di-hash otomatis oleh cast di model User
            'role' => 'admin',
        ]);

        User::updateOrCreate(['username' => 'guest'], [
            'name' => 'Pengunjung',
            'email' => 'guest@yapimbalige.test',
            'password' => 'guest12345',
            'role' => 'guest',
        ]);
    }
}
