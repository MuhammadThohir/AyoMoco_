<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Akun untuk demo lokal; ganti kata sandinya bila aplikasi di-online-kan.
        User::updateOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            ['name' => 'Admin', 'password' => 'admin12345', 'role' => 'admin']
        );
    }
}
