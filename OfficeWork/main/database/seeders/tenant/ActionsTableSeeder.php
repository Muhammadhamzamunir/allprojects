<?php

namespace Database\Seeders\tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ActionsTableSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\tenant\ActionsTableSeeder .................. RUNNING");

        DB::table('actions')->insert([
            [
                'action_group' => 'work order',
                'type'         => 'commission',
                'description'  => 'Work Order is completed'
            ],
            [
                'action_group' => 'sale',
                'type'         => 'commission',
                'description'  => 'Sale is completed'
            ],
            [
                'action_group' => 'work order',
                'type'         => 'notification',
                'description'  => 'Work Order is completed'
            ],
            [
                'action_group' => 'sale',
                'type'         => 'notification',
                'description'  => 'Sale is completed'
            ]
        ]);

        Log::info("Database\Seeders\\tenant\ActionsTableSeeder .................. DONE");
    }
}
