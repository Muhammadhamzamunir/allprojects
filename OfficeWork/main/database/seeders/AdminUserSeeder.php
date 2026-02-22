<?php

namespace Database\Seeders;

use App\Models\Admin\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Log::info("Database\Seeders\AdminUserSeeder .................. RUNNING");

        DB::transaction(function (){
           $user = User::create([
                "first_name" => "Nauman",
                "last_name" => "Azhar",
                "email" => "nomiazhar@gmail.com",
                "phone" => "+923050040047",
                "password" => 'Pa$$w0rd!',
            ]);

           $role = Role::findByName('super admin', 'web');

           $user->assignRole($role);
        });

        Log::info("Database\Seeders\AdminUserSeeder .................. DONE");
    }
}
