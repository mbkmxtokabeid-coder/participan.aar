<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat Akun Admin Default
        User::create([
            'name' => 'Super Admin',
            'email' => 'tokabeevent@gmail.com',
            'password' => Hash::make('password'), // Passwordnya: password
        ]);
    }
}