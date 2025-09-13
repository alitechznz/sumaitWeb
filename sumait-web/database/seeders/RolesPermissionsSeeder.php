<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $contributor = Role::firstOrCreate(['name' => 'contributor']);

        // Create permissions
        $perms = [
            'manage pages',
            'manage news',
            'manage events',
            'manage programs',
            'manage staff',
            'manage publications',
            'manage downloads',
        ];

        foreach ($perms as $permName) {
            $perm = Permission::firstOrCreate(['name' => $permName]);
            // Give all to admin
            $admin->givePermissionTo($perm);
        }

        // Editors can manage common content
        $editor->syncPermissions([
            'manage pages',
            'manage news',
            'manage events',
            'manage programs',
            'manage staff',
            'manage publications',
        ]);

        // Contributors (optional): only news
        $contributor->syncPermissions(['manage news']);
    }
}
