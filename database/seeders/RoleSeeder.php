<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Role::create(['name' => 'sad', 'role_description' => 'Super Admin']);
        Role::create(['name' => 'csl', 'role_description' => 'Customer Service Team Lead']);
        Role::create(['name' => 'csa', 'role_description' => 'Customer Service Assistant']);
    }
}
