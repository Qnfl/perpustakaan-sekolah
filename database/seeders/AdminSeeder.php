<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nis' => 'ADMIN001',
            'name' => 'Administrator',
            'kelas' => 'ADMIN',
            'jurusan' => 'ADMIN',
            'email' => 'admin@gmail.com',
            'password' => 'admin123', // Model cast handles hashing
            'role' => 'admin',
        ]);
    }
}
