<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\CustomFormService;
use App\Http\Services\Api\OrderTypeService;
use App\Http\Services\Database\BusinessBranchService;
use Illuminate\Database\Seeder;

class DefaultOrderTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $OrderTypes = ['Carry In / Walkin', 'Estimate'];
        $business_branch_id = BusinessBranchService::query()->first()?->id;

        $dynamic = [
            "assets" => [
                [
                    "catalog_id"                => 984,
                    "fileTypes"                 => "",
                    "is_single_select_catalog"  => true,
                    "isSystemField"             => true,
                    "label"                     => "Service Detail",
                    "not_delete_able"           => false,
                    "options"                   => [ "" ],
                    "position"                  => 2,
                    "required"                  => false,
                    "section"                   => "assets",
                    "type"                      => "service_detail",
                    "visible"                   => true,
                ],
                [
                    "fileTypes"     => "",
                    "isSystemField" => true,
                    "label"         => "Location",
                    "options"       => [ "" ],
                    "position"      => 1,
                    "required"      => false,
                    "type"          => "asset_location",
                    "visible"       => true,
                ],
                [
                    "fileTypes"     => "",
                    "isSystemField" => true,
                    "label"         => "Note(s)",
                    "options"       => [ "" ],
                    "position"      => 2,
                    "required"      => false,
                    "type"          => "textarea",
                    "visible"       => true,
                ],
            ],
            "customer"      => [],
            "order_details" => [],
        ];

        foreach ($OrderTypes as $OrderType) {
            $orderType = OrderTypeService::build()->create([
                'name' => $OrderType
            ]);


            CustomFormService::build()->create([
                'custom_form_name' => 'work_order',
                'order_type_id' => $orderType->id,
                'dynamic_attributes' => json_encode(
                    $dynamic,
                    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
                ),
                'business_branch_id' => $business_branch_id,
            ]);

        }

    }
}
