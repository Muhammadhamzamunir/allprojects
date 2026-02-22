<?php

namespace Database\Seeders;

use Database\Seeders\tenant\RolesAndPermissionsSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        if (!tenancy()->initialized) {
            // Seed the central database
            $this->call([
                AdminRolesAndPermissionsSeeder::class,
                AdminUserSeeder::class,
            ]);
        } else {
            // Seed tenant-specific data
            $this->call([
                RolesAndPermissionsSeeder::class,
            ]);
        }
    }
}
