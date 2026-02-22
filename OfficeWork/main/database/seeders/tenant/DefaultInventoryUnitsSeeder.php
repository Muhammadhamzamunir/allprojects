<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\InventoryUnitService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class DefaultInventoryUnitsSeeder extends Seeder
{

    /**
     * @return void
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\tenant\DefaultInventoryUnitsSeeder .................. RUNNING");

        $units = [
            ['name' => 'pcs', 'type' => 'product'],       // Pieces
            ['name' => 'set', 'type' => 'product'],       // Toolkits or cable sets
            ['name' => 'box', 'type' => 'product'],       // Boxed items
            ['name' => 'pair', 'type' => 'product'],      // Items like headphones or connectors
            ['name' => 'unit', 'type' => 'product'],      // General single items
            ['name' => 'mm', 'type' => 'product'],        // Small length measurements
            ['name' => 'cm', 'type' => 'product'],        // Medium length measurements
            ['name' => 'm', 'type' => 'product'],         // Large cables or wires
            ['name' => 'inch', 'type' => 'product'],      // Screens or devices
            ['name' => 'g', 'type' => 'product'],         // Lightweight parts
            ['name' => 'kg', 'type' => 'product'],        // Bulkier items
            ['name' => 'ml', 'type' => 'product'],        // Cleaning liquids
            ['name' => 'l', 'type' => 'product'],         // Bulk liquids
            ['name' => 'W', 'type' => 'product'],         // Power ratings
            ['name' => 'mAh', 'type' => 'product'],       // Battery capacity
            ['name' => 'sheet', 'type' => 'product'],     // Screen protectors or adhesives
            ['name' => 'roll', 'type' => 'product'],      // Cable or tape rolls
            ['name' => 'strip', 'type' => 'product'],     // LED strips or adhesive strips
            ['name' => 'hours', 'type' => 'service'],  
            ['name' => 'minutes', 'type' => 'service'],  
        ];

        foreach ($units as $unit) {
            InventoryUnitService::build()->create($unit);
        }

        Log::info("Database\Seeders\\tenant\DefaultInventoryUnitsSeeder .................. DONE");
    }
}
