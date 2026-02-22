<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AdminRolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Log::info("Database\Seeders\AdminRolesAndPermissionsSeeder .................. RUNNING");

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $roles = [
            'super admin',
            'admin',
            'author',
        ];

        foreach ($roles as $role) {
            Role::create(['guard_name' => 'web', 'name' => $role]);
        }

        $permissions = ['full-access', 'no-access'];

        foreach ($permissions as $permission) {
            Permission::create(['guard_name' => 'web', 'name' => $permission]);
        }

        $role = Role::findByName('super admin', 'web');
        $permission = Permission::findByName('full-access', 'web');
        $role->givePermissionTo($permission);

        Log::info("Database\Seeders\AdminRolesAndPermissionsSeeder .................. DONE");
    }
}
