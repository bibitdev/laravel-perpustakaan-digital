<?php
// database/seeders/DatabaseSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@desaprigi.id',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
        ]);

        // Run other seeders
        $this->call([
            CategorySeeder::class,
            BookSeeder::class,
        ]);
    }
}
