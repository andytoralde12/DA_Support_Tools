<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permmissions = [
            'importables_lookup',
            'nsw_acc_deletion',
            'bai_one_time',
            'sps_rfi',
        ];

        foreach ($permmissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $sadRole = Role::where('name', 'sad')->first();
        $cslRole = Role::where('name', 'csl')->first();
        $csaRole = Role::where('name', 'csa')->first();

        $sadRole->syncPermissions(Permission::all());
        $cslRole->syncPermissions(Permission::all());
        $csaRole->syncPermissions(['importables_lookup', 'sps_rfi']);
    }
}
