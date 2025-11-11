<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Check if admin already exists
        $existingAdmin = User::where('email', 'admin@gmail.com')->first();

        if (!$existingAdmin) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'), // ✅ corrected password
                'role' => 'admin',
            ]);
        } else {
            // Update the password if admin already exists
            $existingAdmin->update([
                'password' => Hash::make('admin123'),
            ]);
        }
    }
}
