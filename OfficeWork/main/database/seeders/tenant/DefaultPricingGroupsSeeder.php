<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\PricingGroupService;
use Illuminate\Database\Seeder;

class DefaultPricingGroupsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pricingGroup =  [
            'name' => 'Retail',
            'active' => true,
            'type' => '%',
            'amount' => 0.0,
            'default' => true,
        ];
        PricingGroupService::create($pricingGroup);
    }
}
