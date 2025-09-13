<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seed base data first
        $this->call([
            InitialSeeder::class,
            RolesPermissionsSeeder::class,
        ]);

        // Assign admin role to the seeded admin user
        $admin = \App\Models\User::where('email', 'admin@sumait.ac.tz')->first();
        if ($admin && !$admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        // Clear permission cache (important after seeding roles/perms)
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
