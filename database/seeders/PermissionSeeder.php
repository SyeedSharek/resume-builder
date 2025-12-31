<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'dashboard',
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'roles.view',
            'roles.create',
            'roles.edit',
            'roles.delete',
            'courses.view',
            'courses.create',
            'courses.edit',
            'courses.delete',
            'jobs.view',
            'jobs.create',
            'jobs.edit',
            'jobs.delete',
            'settings.view',
            'settings.edit',
            'analytics.view',
            'reports.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
