<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Create the demonstration admin account.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@qrmenu.test'],
            [
                'name' => 'Administrator',
                // Demo password: admin12345 (hashed, never stored as plain text)
                'password' => Hash::make('admin12345'),
                'email_verified_at' => now(),
            ]
        );
    }
}
