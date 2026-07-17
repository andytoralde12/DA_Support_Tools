<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create SAD admin with correct email
        $sadUser = User::firstOrCreate(
            ['email' => 'csuico@intercommerce.com.ph'], // Fixed email
            [
                'name' => null,
                'password' => null,
                'google_id' => null,
                'email_verified_at' => now(),
            ]
        );
        
        // Only assign role if user doesn't have one
        if (!$sadUser->hasAnyRole(['sad', 'csl', 'csa'])) {
            $sadUser->assignRole('sad');
        }
    }
}
