<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\RegistryService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class DefaultRegisteriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\tenant\DefaultRegisteriesSeeder .................. RUNNING");

        $registries = [
            [
                'id' => 10,
                'name' => 'Smartphone',
                'image' => null,
                'type' => 'group',
                'parent_id' => null,
                'children' => [
                    [
                        'id' => 1,
                        'name' => 'Apple',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 1031,
                                "name" => "iPhone 15 Pro Max",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 1030,
                                "name" => "iPhone 15 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 1029,
                                "name" => "iPhone 15 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 1028,
                                "name" => "iPhone 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 909,
                                "name" => "iPhone 14 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 910,
                                "name" => "iPhone 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 2,
                                "name" => "iPhone 13 Pro Max",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 3,
                                "name" => "iPhone 13 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 5,
                                "name" => "iPhone 13 Mini",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 4,
                                "name" => "iPhone 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 6,
                                "name" => "iPhone 12 Pro Max",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 7,
                                "name" => "iPhone 12 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 9,
                                "name" => "iPhone 12 Mini",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 8,
                                "name" => "iPhone 12",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 11,
                                "name" => "iPhone 11 Pro Max",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 12,
                                "name" => "iPhone 11 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 13,
                                "name" => "iPhone 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 14,
                                "name" => "iPhone XS Max",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 15,
                                "name" => "iPhone XS",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 16,
                                "name" => "iPhone XR",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 17,
                                "name" => "iPhone X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 18,
                                "name" => "iPhone 8 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 19,
                                "name" => "iPhone 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 20,
                                "name" => "iPhone 7 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 21,
                                "name" => "iPhone 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 23,
                                "name" => "iPhone 6S Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 24,
                                "name" => "iPhone 6S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 25,
                                "name" => "iPhone 6 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 26,
                                "name" => "iPhone 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 27,
                                "name" => "iPhone 5S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 1,
                                "name" => "iPhone SE (3rd generation)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 10,
                                "name" => "iPhone SE (2nd generation)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 22,
                                "name" => "iPhone SE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 2,
                        'name' => 'Samsung',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 28,
                                "name" => "Galaxy S22 Ultra",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 29,
                                "name" => "Galaxy S22 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 30,
                                "name" => "Galaxy S22",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 31,
                                "name" => "Galaxy S21 FE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 32,
                                "name" => "Galaxy S21 Ultra",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 33,
                                "name" => "Galaxy S21 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 34,
                                "name" => "Galaxy S21",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 35,
                                "name" => "Galaxy S20 FE 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 36,
                                "name" => "Galaxy S20 Ultra 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 37,
                                "name" => "Galaxy S10 Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 38,
                                "name" => "Galaxy S10 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 39,
                                "name" => "Galaxy S10 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 41,
                                "name" => "Galaxy S10e",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 40,
                                "name" => "Galaxy S10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 42,
                                "name" => "Galaxy S9 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 43,
                                "name" => "Galaxy S9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 44,
                                "name" => "Galaxy S8 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 45,
                                "name" => "Galaxy S8 Active",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 46,
                                "name" => "Galaxy S8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 47,
                                "name" => "Galaxy S7 Edge",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 48,
                                "name" => "Galaxy S7 Active",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 49,
                                "name" => "Galaxy S7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 50,
                                "name" => "Galaxy S6 Edge Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 51,
                                "name" => "Galaxy S6 Edge",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 52,
                                "name" => "Galaxy S6 Active",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 53,
                                "name" => "Galaxy S6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 55,
                                "name" => "Galaxy S5 Active",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 54,
                                "name" => "Galaxy S5 Neo",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 56,
                                "name" => "Galaxy S5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 57,
                                "name" => "Galaxy S4 Active",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 58,
                                "name" => "Galaxy S4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 60,
                                "name" => "Galaxy S3 Mini",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 59,
                                "name" => "Galaxy S3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 61,
                                "name" => "Galaxy Note 20 Ultra 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 62,
                                "name" => "Galaxy Note 20 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 63,
                                "name" => "Galaxy Note 10 Plus 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 64,
                                "name" => "Galaxy Note 10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 65,
                                "name" => "Galaxy Note 9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 66,
                                "name" => "Galaxy Note 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 67,
                                "name" => "Galaxy Note 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 68,
                                "name" => "Galaxy Note 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 69,
                                "name" => "Galaxy Note 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 71,
                                "name" => "Galaxy Note 3 Neo",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 70,
                                "name" => "Galaxy Note 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 72,
                                "name" => "Galaxy Note 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 109,
                                "name" => "Galaxy A13 2022",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 118,
                                "name" => "Galaxy A23 2022",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 127,
                                "name" => "Galaxy A33 5G 2022",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 141,
                                "name" => "Galaxy A53 5G 2022",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 152,
                                "name" => "Galaxy A73 2022",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 100,
                                "name" => "Galaxy A03 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 101,
                                "name" => "Galaxy A03 Core 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 102,
                                "name" => "Galaxy A03s 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 108,
                                "name" => "Galaxy A12 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 110,
                                "name" => "Galaxy A13 5G 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 116,
                                "name" => "Galaxy A22 4G 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 117,
                                "name" => "Galaxy A22 5G 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 125,
                                "name" => "Galaxy A32 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 126,
                                "name" => "Galaxy A32 5G 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 139,
                                "name" => "Galaxy A52 4G 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 140,
                                "name" => "Galaxy A52s 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 151,
                                "name" => "Galaxy A72 2021",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 96,
                                "name" => "Galaxy A01 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 97,
                                "name" => "Galaxy A01 Core 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 98,
                                "name" => "Galaxy A02 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 99,
                                "name" => "Galaxy A02s 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 106,
                                "name" => "Galaxy A11 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 107,
                                "name" => "Galaxy A12 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 114,
                                "name" => "Galaxy A21 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 115,
                                "name" => "Galaxy A21s 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 124,
                                "name" => "Galaxy A31 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 130,
                                "name" => "Galaxy A41 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 131,
                                "name" => "Galaxy A42 5G 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 138,
                                "name" => "Galaxy A51 5G 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 149,
                                "name" => "Galaxy A71 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 150,
                                "name" => "Galaxy A71 5G 2020",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 103,
                                "name" => "Galaxy A10 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 104,
                                "name" => "Galaxy A10e 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 105,
                                "name" => "Galaxy A10s 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 111,
                                "name" => "Galaxy A20 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 112,
                                "name" => "Galaxy A20e 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 113,
                                "name" => "Galaxy A20s 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 122,
                                "name" => "Galaxy A30 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 123,
                                "name" => "Galaxy A30s 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 128,
                                "name" => "Galaxy A40 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 129,
                                "name" => "Galaxy A40s 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 135,
                                "name" => "Galaxy A50 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 136,
                                "name" => "Galaxy A50s 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 137,
                                "name" => "Galaxy A51 4G 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 144,
                                "name" => "Galaxy A60 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 148,
                                "name" => "Galaxy A70 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 157,
                                "name" => "Galaxy A80 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 160,
                                "name" => "Galaxy A90 5G 2019",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 76,
                                "name" => "Galaxy J2 Core 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 79,
                                "name" => "Galaxy J3 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 81,
                                "name" => "Galaxy J4 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 86,
                                "name" => "Galaxy J6 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 87,
                                "name" => "Galaxy J6 Plus 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 93,
                                "name" => "Galaxy J7 Refine 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 94,
                                "name" => "Galaxy J8 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 95,
                                "name" => "Galaxy J8 Plus 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 78,
                                "name" => "Galaxy J3 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 80,
                                "name" => "Galaxy J3 Pro 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 85,
                                "name" => "Galaxy J5 Pro 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 90,
                                "name" => "Galaxy J7 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 92,
                                "name" => "Galaxy J7 Pro 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 73,
                                "name" => "Galaxy J1 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 74,
                                "name" => "Galaxy J1 Ace 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 77,
                                "name" => "Galaxy J3 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 83,
                                "name" => "Galaxy J5 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 84,
                                "name" => "Galaxy J5 Prime 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 89,
                                "name" => "Galaxy J7 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 91,
                                "name" => "Galaxy J7 Prime 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 75,
                                "name" => "Galaxy J2 2015",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 88,
                                "name" => "Galaxy J7 2015",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 119,
                                "name" => "Galaxy A3 2015",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 132,
                                "name" => "Galaxy A5 2015",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 120,
                                "name" => "Galaxy A3 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 133,
                                "name" => "Galaxy A5 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 145,
                                "name" => "Galaxy A7 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 159,
                                "name" => "Galaxy A9 Pro 2016",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 121,
                                "name" => "Galaxy A3 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 134,
                                "name" => "Galaxy A5 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 146,
                                "name" => "Galaxy A7 2017",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 142,
                                "name" => "Galaxy A6 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 143,
                                "name" => "Galaxy A6 Plus 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 147,
                                "name" => "Galaxy A7 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 155,
                                "name" => "Galaxy A8 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 156,
                                "name" => "Galaxy A8 Plus 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 158,
                                "name" => "Galaxy A9 2018",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 3,
                        'name' => 'Motorola',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 161,
                                "name" => "Moto Razr",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 162,
                                "name" => "Moto Edge 30 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 163,
                                "name" => "Moto Edge 20 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 164,
                                "name" => "Moto Edge 20",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 165,
                                "name" => "Moto Edge 20 Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 166,
                                "name" => "Moto G100",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 167,
                                "name" => "Moto G200 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 168,
                                "name" => "Moto G22",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 169,
                                "name" => "Moto G31",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 170,
                                "name" => "Moto G50 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 171,
                                "name" => "Moto G51 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 172,
                                "name" => "Moto G60",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 173,
                                "name" => "Moto G60 SE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 174,
                                "name" => "Moto E32",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 175,
                                "name" => "Moto E6S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 176,
                                "name" => "Moto Defy",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 177,
                                "name" => "Moto G20",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 178,
                                "name" => "Moto G9 Power",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 179,
                                "name" => "Moto G9 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 180,
                                "name" => "Moto G9 Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 181,
                                "name" => "Moto G8 Power Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 182,
                                "name" => "Moto G8 Power",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 183,
                                "name" => "Moto G8 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 184,
                                "name" => "Moto G7 Power",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 185,
                                "name" => "Moto G7 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 186,
                                "name" => "Moto G7 Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 187,
                                "name" => "Moto G6 Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 190,
                                "name" => "Moto Edge 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 191,
                                "name" => "Moto E7 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 192,
                                "name" => "Moto E7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 193,
                                "name" => "Moto E6 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 194,
                                "name" => "Moto E6 Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 195,
                                "name" => "Moto E5 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 196,
                                "name" => "Moto E5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 197,
                                "name" => "Moto Z3 Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 198,
                                "name" => "Moto Z2 Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 199,
                                "name" => "Moto Z Play",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 200,
                                "name" => "Moto One Fusion",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 201,
                                "name" => "Moto One Fusion Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 202,
                                "name" => "Moto One Hyper",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 203,
                                "name" => "Moto One Zoom",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 204,
                                "name" => "Moto One Macro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 205,
                                "name" => "Moto One Action",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 206,
                                "name" => "Morotola One",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 772,
                                "name" => "Moto One Vision",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 898,
                                "name" => "Moto G5 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ],
                            [
                                "id" => 1027,
                                "name" => "Moto G Power 2022",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 3,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 4,
                        'name' => 'LG',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 208,
                                "name" => "K71",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 209,
                                "name" => "K62",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 210,
                                "name" => "K61",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 211,
                                "name" => "K52",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 213,
                                "name" => "K51S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 214,
                                "name" => "K51",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 215,
                                "name" => "K50S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 216,
                                "name" => "K50",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 217,
                                "name" => "K42",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 218,
                                "name" => "K41S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 219,
                                "name" => "K41",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 220,
                                "name" => "K40S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 221,
                                "name" => "K40",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 222,
                                "name" => "K31",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 223,
                                "name" => "K30",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 224,
                                "name" => "K22",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 225,
                                "name" => "K20",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 226,
                                "name" => "K12 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 227,
                                "name" => "K10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 228,
                                "name" => "K9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 229,
                                "name" => "K8X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 230,
                                "name" => "K8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 231,
                                "name" => "Velvet",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 232,
                                "name" => "G8X ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 233,
                                "name" => "G8S ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 234,
                                "name" => "G8 ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 235,
                                "name" => "G7 ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 236,
                                "name" => "G7 One",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 237,
                                "name" => "G6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 238,
                                "name" => "G5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 239,
                                "name" => "G4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 240,
                                "name" => "G3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 241,
                                "name" => "G2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 242,
                                "name" => "Stylo 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 243,
                                "name" => "Stylo 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 244,
                                "name" => "Stylo 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 245,
                                "name" => "Stylo 4 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 246,
                                "name" => "Stylo 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 247,
                                "name" => "Stylo 3 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 248,
                                "name" => "V60 ThinQ 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 249,
                                "name" => "V50s ThinQ 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 250,
                                "name" => "V50 ThinQ 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 251,
                                "name" => "V40 ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 252,
                                "name" => "V35 ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 253,
                                "name" => "V30s ThinQ",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 254,
                                "name" => "V30",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 255,
                                "name" => "V20 Mini",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 256,
                                "name" => "V20",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 257,
                                "name" => "V10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 258,
                                "name" => "Q Series",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 259,
                                "name" => "Q92 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 260,
                                "name" => "Q70",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 261,
                                "name" => "Q60",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 262,
                                "name" => "Q52",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 263,
                                "name" => "Q51",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 264,
                                "name" => "Q31",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 265,
                                "name" => "Q8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 266,
                                "name" => "Q7 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 267,
                                "name" => "Q7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 268,
                                "name" => "Q6 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 269,
                                "name" => "Q6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 507,
                                "name" => "Android Kit Kat 4.4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 773,
                                "name" => "K92 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 774,
                                "name" => "K22 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 912,
                                "name" => "GPad 5 10.1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 913,
                                "name" => "GPad F2 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 914,
                                "name" => "GPad F 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 915,
                                "name" => "GPad X II Plus 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 916,
                                "name" => "GPad X 10.1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 917,
                                "name" => "GPad X 8.3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 918,
                                "name" => "GPad X 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 919,
                                "name" => "GPad 10.1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 920,
                                "name" => "GPad 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 921,
                                "name" => "GPad 7.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 5,
                        'name' => 'Google',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 270,
                                "name" => "Google Pixel 6 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 271,
                                "name" => "Google Pixel 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 272,
                                "name" => "Google Pixel 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 273,
                                "name" => "Google Pixel 5a 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 274,
                                "name" => "Google Pixel 3a",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 275,
                                "name" => "Google Pixel 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 276,
                                "name" => "Google Pixel 3a XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 277,
                                "name" => "Google Pixel 3 XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 278,
                                "name" => "Google Pixel 4 XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 279,
                                "name" => "Google Pixel 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 280,
                                "name" => "Google Pixel 4a 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 281,
                                "name" => "Google Pixel 2 XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 282,
                                "name" => "Google Pixel XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 283,
                                "name" => "Google Pixel",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 284,
                                "name" => "Google Nexus 6P",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 285,
                                "name" => "Google Nexus 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 966,
                                "name" => "Google Pixel 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 967,
                                "name" => "Google Pixel 7 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ],
                            [
                                "id" => 968,
                                "name" => "Google Pixel 7A",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 5,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 6,
                        'name' => 'One Plus',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 287,
                                "name" => "OnePlus 9 Pro 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 288,
                                "name" => "OnePlus 8T",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 289,
                                "name" => "OnePlus 8 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 290,
                                "name" => "OnePlus 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 291,
                                "name" => "OnePlus Nord N200 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 775,
                                "name" => "OnePlus 10 Pro 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 776,
                                "name" => "OnePlus Nord N100",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ],
                            [
                                "id" => 1035,
                                "name" => "OnePlus 6T",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 6,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 7,
                        'name' => 'Huawei',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id"  => 293,
                                "name"  => "Huawei P50 Pro",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 294,
                                "name"  => "Huawei P50",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 295,
                                "name"  => "Huawei P50 Pocket",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 297,
                                "name"  => "Huawei Nova Y70",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 299,
                                "name"  => "Huawei Nova 8i",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 300,
                                "name"  => "Huawei Nova Y60",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 301,
                                "name"  => "Huawei Y9a",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 302,
                                "name"  => "Huawei Y9s",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 303,
                                "name"  => "Huawei Y8p",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 304,
                                "name"  => "Huawei Y8s",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 305,
                                "name"  => "Huawei Y7a",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 306,
                                "name"  => "Huawei Y5p",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 307,
                                "name"  => "Huawei Y6p",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 308,
                                "name"  => "Huawei Mate 40 Pro",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 309,
                                "name"  => "Huawei P40 Lite",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 310,
                                "name"  => "Huawei Mate Xs",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 311,
                                "name"  => "Huawei Y9 Prime",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 312,
                                "name"  => "Huawei P30",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 313,
                                "name"  => "Huawei Y70",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 487,
                                "name"  => "Huawei MatePad Pro",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 488,
                                "name"  => "Huawei MatePad 11",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 489,
                                "name"  => "Huawei MatePad",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 490,
                                "name"  => "Huawei MatePad Paper",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 493,
                                "name"  => "Huawei MatePad T 8",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 494,
                                "name"  => "Huawei MatePad T 10 Kids",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 495,
                                "name"  => "Huawei MatePad T 8 Kids",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 693,
                                "name"  => "MateBook X Pro",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 694,
                                "name"  => "MateBook X",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 695,
                                "name"  => "MateBook 14s",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 696,
                                "name"  => "MateBook 13s",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 697,
                                "name"  => "MateBook 16",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 698,
                                "name"  => "MateBook 13",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 699,
                                "name"  => "MateBook 14",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 700,
                                "name"  => "MateBook D 16",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 701,
                                "name"  => "MateBook D 14",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 702,
                                "name"  => "MateBook D 15",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 703,
                                "name"  => "MateBook E",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 777,
                                "name"  => "Huawei Nova 9 SE",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ],
                            [
                                "id"  => 901,
                                "name"  => "HUAWEI MatePad T 10s",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 7,
                                "children"  => []
                            ]
                        ]
                    ],
                    [
                        'id' => 8,
                        'name' => 'ZTE',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id"  => 315,
                                "name"  => "AXON 30 ULTRA",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 316,
                                "name"  => "AXON 30",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 317,
                                "name"  => "AXON 20",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 318,
                                "name"  => "AXON 11",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 319,
                                "name"  => "AXON 10 Pro",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 320,
                                "name"  => "Blade V30",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 321,
                                "name"  => "Blade V30 Vita",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 322,
                                "name"  => "Blade V20 Smart",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 323,
                                "name"  => "Blade V2020",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 324,
                                "name"  => "Blade V2020 Vita",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 326,
                                "name"  => "Blade V10",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 328,
                                "name"  => "Blade V Smart",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 329,
                                "name"  => "Blade V10 Vita",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 330,
                                "name"  => "Blade V Ultra",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 331,
                                "name"  => "Blade V10 ULTRA Z982",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 332,
                                "name"  => "Blade V9",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 333,
                                "name"  => "Blade V8Q",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 334,
                                "name"  => "Blade V8 SE",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 335,
                                "name"  => "Blade V8 Mini",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 336,
                                "name"  => "Blade A71",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 337,
                                "name"  => "Blade A51",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 338,
                                "name"  => "Blade A7S",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 340,
                                "name"  => "Blade A3",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 341,
                                "name"  => "Blade A5",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 343,
                                "name"  => "Blade A5",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 344,
                                "name"  => "Blade L9",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 345,
                                "name"  => "Blade L210",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 346,
                                "name"  => "Blade L8",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 347,
                                "name"  => "Blade L7A",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 348,
                                "name"  => "Blade L7",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 349,
                                "name"  => "Blade L130",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 778,
                                "name"  => "AXON 30 5G",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ],
                            [
                                "id"  => 899,
                                "name"  => "Blade A7",
                                "image"  => null,
                                "type"  => "model",
                                "parent_id"  => 8,
                                "children"  => []
                            ]
                        ]
                    ],
                    [
                        'id' => 9,
                        'name' => 'Xiaomi',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 350,
                                "name" => "Redmi Note 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 351,
                                "name" => "Redmi Note 11 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 352,
                                "name" => "Redmi Note 11S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 353,
                                "name" => "Redmi Note 10 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 354,
                                "name" => "Xiaomi 11T Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 355,
                                "name" => "Xiaomi 11T",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 356,
                                "name" => "Xiaomi 11 Lite 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 357,
                                "name" => "Redmi 10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 358,
                                "name" => "Xiaomi Mi 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 359,
                                "name" => "Redmi 9C",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 360,
                                "name" => "Xiaomi 12",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 361,
                                "name" => "Redmi Note 10s",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 362,
                                "name" => "Redmi 9A",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 363,
                                "name" => "POCO F3 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 364,
                                "name" => "Redmi 9T",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 365,
                                "name" => "Xiaomi 12 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 366,
                                "name" => "Redmi Note 10 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 368,
                                "name" => "Redmi Note 9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 369,
                                "name" => "POCO X3 NFC",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 370,
                                "name" => "Mi 11 Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 371,
                                "name" => "Mi 11 Lite 4G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 372,
                                "name" => "Mi 11 Lite 5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ],
                            [
                                "id" => 779,
                                "name" => "Redmi Note 9S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 9,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 10,
                        'name' => 'Asus',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 373,
                                "name" => "Zenfone 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 374,
                                "name" => "Zenfone 8 Flip",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 375,
                                "name" => "Zenfone 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 376,
                                "name" => "Zenfone 7 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 377,
                                "name" => "ROG Phone 5s Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 378,
                                "name" => "ROG Phone 5s",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 379,
                                "name" => "ROG Phone 5 Ultimate",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 380,
                                "name" => "ROG Phone 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 508,
                                "name" => "Chromebook Tablet CT100PA",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 969,
                                "name" => "ZenBook Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 970,
                                "name" => "Zenbook Classic",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 971,
                                "name" => "VivoBook S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 972,
                                "name" => "VivoBook Classic",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 973,
                                "name" => "VivoBook Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 974,
                                "name" => "ROG Strix",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 975,
                                "name" => "ROG Zephyrus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 976,
                                "name" => "ROG Mothership",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 977,
                                "name" => "Asus Chromebook",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 11,
                        'name' => 'Nokia',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 381,
                                "name" => "Nokia G50",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 382,
                                "name" => "Nokia G21",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 383,
                                "name" => "Nokia G20",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 384,
                                "name" => "Nokia G10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 385,
                                "name" => "Nokia C30",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 386,
                                "name" => "Nokia C21 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 387,
                                "name" => "Nokia C21",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 388,
                                "name" => "Nokia C3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 389,
                                "name" => "Nokia C01 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 390,
                                "name" => "Nokia C1 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 391,
                                "name" => "Nokia 23 M",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 392,
                                "name" => "Nokia 7.2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 393,
                                "name" => "Nokia 6.2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 394,
                                "name" => "Nokia 5.4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 395,
                                "name" => "Nokia 3.4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 396,
                                "name" => "Nokia 2.4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 397,
                                "name" => "Nokia 2.3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 398,
                                "name" => "Nokia 1.4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ],
                            [
                                "id" => 780,
                                "name" => "Nokia 5.3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 11,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 12,
                        'name' => 'Alcatel',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 381,
                                "name" => "Alcatel 1S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                            [
                                "id" => 381,
                                "name" => "Alcatel 1SE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                            [
                                "id" => 381,
                                "name" => "Alcatel 1B",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                            [
                                "id" => 381,
                                "name" => "Alcatel 1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                            [
                                "id" => 381,
                                "name" => "Alcatel 3X 4CAM",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                            [
                                "id" => 381,
                                "name" => "Alcatel 3L",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                            [
                                "id" => 381,
                                "name" => "Alcatel 3X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 12,
                                "children" => []
                            ],
                        ]
                    ],
                    [
                        'id' => 13,
                        'name' => 'Blackberry',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 407,
                                "name" => "KEY 2E",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 408,
                                "name" => "Evolve X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 409,
                                "name" => "Evolve",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 410,
                                "name" => "KEY 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 411,
                                "name" => "Motion",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 412,
                                "name" => "Aurora",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 413,
                                "name" => "Keyone",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 414,
                                "name" => "DTEK60",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 415,
                                "name" => "DTEK50",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 416,
                                "name" => "Priv",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 417,
                                "name" => "Leap",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 418,
                                "name" => "Classic Non Camera",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 419,
                                "name" => "Porshe Design P'9983",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 420,
                                "name" => "Passport",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 421,
                                "name" => "Classic",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 422,
                                "name" => "Z3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 423,
                                "name" => "Porshe Design P'9982",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 424,
                                "name" => "Z30",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 425,
                                "name" => "9720",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 426,
                                "name" => "Q5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 427,
                                "name" => "Z10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 428,
                                "name" => "Q10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 429,
                                "name" => "Curve 9320",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ],
                            [
                                "id" => 781,
                                "name" => "Curve 9380",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 13,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 17,
                        'name' => 'HTC',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 922,
                                "name" => "One M10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 923,
                                "name" => "One M9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 924,
                                "name" => "One M9 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 925,
                                "name" => "One M8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 926,
                                "name" => "One M8 Mini",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 927,
                                "name" => "One M8 Mini 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 928,
                                "name" => "One M7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 929,
                                "name" => "One ST",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 930,
                                "name" => "One SV LTE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 931,
                                "name" => "One SV",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 932,
                                "name" => "One S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 933,
                                "name" => "One Max",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 934,
                                "name" => "One X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 935,
                                "name" => "One V",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 936,
                                "name" => "One A9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 937,
                                "name" => "One E9 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 938,
                                "name" => "One E8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 939,
                                "name" => "Desire 21 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 940,
                                "name" => "Desire 20 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 941,
                                "name" => "Desire 816",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 942,
                                "name" => "Desire 728",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 943,
                                "name" => "Desire 626",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 944,
                                "name" => "Desire 610",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 945,
                                "name" => "Desire 600",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 946,
                                "name" => "Desire 510",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 947,
                                "name" => "Desire 310",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 948,
                                "name" => "Desire Eye M910X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 949,
                                "name" => "Desire P",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 950,
                                "name" => "U12 Life (6.0)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 951,
                                "name" => "U12 Plus (6.0)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 952,
                                "name" => "U12 (5.9)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 953,
                                "name" => "U11 Plus (6.0)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ],
                            [
                                "id" => 954,
                                "name" => "U11 (5.5)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 17,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        'id' => 25,
                        'name' => 'T-Mobile Revvl',
                        'image' => null,
                        'type' => 'brand',
                        'parent_id' => 10,
                        'children' => [
                            [
                                "id" => 955,
                                "name" => "T-Mobile Revvl 6 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 956,
                                "name" => "T-Mobile Revvl 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 957,
                                "name" => "T-Mobile Revvl V+5G",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 958,
                                "name" => "T-Mobile Revvl V",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 959,
                                "name" => "T-Mobile Revvl 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 960,
                                "name" => "T-Mobile Revvl 4 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 961,
                                "name" => "T-Mobile Revvl 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 962,
                                "name" => "T-Mobile Revvl 2 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 963,
                                "name" => "T-Mobile Revvl",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 964,
                                "name" => "T-Mobile Revvlry Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ],
                            [
                                "id" => 965,
                                "name" => "T-Mobile Revvlry",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 25,
                                "children" => []
                            ]
                        ]
                    ]
                ],
            ],
            [
                'id' => 19,
                'name' => 'Tablet',
                'image' => null,
                'type' => 'group',
                'parent_id' => null,
                'children' => [
                    [
                        "id" => 1,
                        "name" => "Apple",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 431,
                                "name" => "iPad Pro 12.9\" 5th Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 432,
                                "name" => "iPad Pro 12.9\" 4th Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 433,
                                "name" => "iPad Pro 12.9\" 3rd Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 434,
                                "name" => "iPad Pro 12.9\" 2nd Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 435,
                                "name" => "iPad Pro 12.9\" 1st Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 436,
                                "name" => "iPad Pro 11\" 3rd Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 437,
                                "name" => "iPad Pro 11\" 2nd Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 438,
                                "name" => "iPad Pro 11\" 1st Gen",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 439,
                                "name" => "iPad Pro 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 440,
                                "name" => "iPad Pro 9.7\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 441,
                                "name" => "iPad 9",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 442,
                                "name" => "iPad 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 443,
                                "name" => "iPad 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 444,
                                "name" => "iPad 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 445,
                                "name" => "iPad 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 446,
                                "name" => "iPad 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 447,
                                "name" => "iPad 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 448,
                                "name" => "iPad 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 449,
                                "name" => "iPad Air 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 450,
                                "name" => "iPad Air 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 451,
                                "name" => "iPad Air 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 452,
                                "name" => "iPad Air 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 453,
                                "name" => "iPad Air",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 454,
                                "name" => "iPad Mini",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 455,
                                "name" => "iPad Mini 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 456,
                                "name" => "iPad Mini 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 457,
                                "name" => "iPad Mini 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 458,
                                "name" => "iPad Mini 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 459,
                                "name" => "iPad Mini 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 782,
                                "name" => "iPad",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 911,
                                "name" => "iPad 10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 2,
                        "name" => "Samsung",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 465,
                                "name" => "Galaxy Tab S8 Ultra",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 466,
                                "name" => "Galaxy Tab S8+",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 467,
                                "name" => "Galaxy Tab S8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 468,
                                "name" => "Galaxy Tab S7 FE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 469,
                                "name" => "Galaxy Tab S7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 470,
                                "name" => "Galaxy Tab S7+",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 471,
                                "name" => "Galaxy Tab S6 Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 472,
                                "name" => "Galaxy Tab S6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 473,
                                "name" => "Galaxy Tab S5e",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 474,
                                "name" => "Galaxy Tab S4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 475,
                                "name" => "Galaxy Tab S3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 783,
                                "name" => "Galaxy Tab A8 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 784,
                                "name" => "Galaxy Tab A7 10.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 785,
                                "name" => "Galaxy Tab A7 Lite 8.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 786,
                                "name" => "Galaxy Tab A 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 787,
                                "name" => "Galaxy Tab A 10.1\" (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 788,
                                "name" => "Galaxy Tab A 10.1\" (2016)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 789,
                                "name" => "Galaxy Tab A 9.7\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 790,
                                "name" => "Galaxy Tab A 8.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 791,
                                "name" => "Galaxy Tab A 8.0\" (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 792,
                                "name" => "Galaxy Tab A 8.0\" (2018)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 793,
                                "name" => "Galaxy Tab A 8.0\" (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 795,
                                "name" => "Galaxy Tab A 7.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 796,
                                "name" => "Galaxy Tab E 9.6\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 797,
                                "name" => "Galaxy Tab E 8.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 799,
                                "name" => "Galaxy Tab S7+ 12.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 800,
                                "name" => "Galaxy Tab S7 11\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 801,
                                "name" => "Galaxy Tab S6 Lite 10.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 802,
                                "name" => "Galaxy Tab S6 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 803,
                                "name" => "Galaxy Tab S5e 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 804,
                                "name" => "Galaxy Tab S4 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 805,
                                "name" => "Galaxy Tab S3 9.7\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 806,
                                "name" => "Galaxy Tab S2 9.7\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 807,
                                "name" => "Galaxy Tab S2 8.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 808,
                                "name" => "Galaxy Tab S 10.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 809,
                                "name" => "Galaxy Tab S 8.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 810,
                                "name" => "Galaxy Tab Active Pro 10.1\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 811,
                                "name" => "Galaxy Tab Active 3 8.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 812,
                                "name" => "Galaxy Tab Active 2 8.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 813,
                                "name" => "Galaxy Tab Active LTE 8.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 814,
                                "name" => "Galaxy Tab Pro 12.2\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 815,
                                "name" => "Galaxy Tab Pro 10.1\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 816,
                                "name" => "Galaxy Tab Pro 8.4\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 817,
                                "name" => "Galaxy Note 10.1\" (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 818,
                                "name" => "Galaxy Note 10.1\" (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 819,
                                "name" => "Galaxy Note 8.0\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ],
                            [
                                "id" => 900,
                                "name" => "Galaxy Tab A 8.0\" (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 2,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 4,
                        "name" => "LG",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 507,
                                "name" => "Android Kit Kat 4.4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 912,
                                "name" => "GPad 5 10.1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 913,
                                "name" => "GPad F2 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 914,
                                "name" => "GPad F 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 915,
                                "name" => "GPad X II Plus 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 916,
                                "name" => "GPad X 10.1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 917,
                                "name" => "GPad X 8.3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 918,
                                "name" => "GPad X 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 919,
                                "name" => "GPad 10.1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 920,
                                "name" => "GPad 8.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ],
                            [
                                "id" => 921,
                                "name" => "GPad 7.0",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 4,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 7,
                        "name" => "Huawei",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 487,
                                "name" => "Huawei MatePad Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 488,
                                "name" => "Huawei MatePad 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 489,
                                "name" => "Huawei MatePad",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 490,
                                "name" => "Huawei MatePad Paper",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 493,
                                "name" => "Huawei MatePad T 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 494,
                                "name" => "Huawei MatePad T 10 Kids",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 495,
                                "name" => "Huawei MatePad T 8 Kids",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 901,
                                "name" => "HUAWEI MatePad T 10s",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 14,
                        "name" => "Amazon",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 476,
                                "name" => "Fire 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 477,
                                "name" => "Fire HD 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 478,
                                "name" => "Fire HD 8 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 479,
                                "name" => "Fire HD 10",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 480,
                                "name" => "Fire HD 10 Plus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 481,
                                "name" => "Fire 7 Kids",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 482,
                                "name" => "Fire HD 8 Kids",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 483,
                                "name" => "Fire HD 10 Kids",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 484,
                                "name" => "Fire 7 Kids Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 485,
                                "name" => "Fire HD 8 Kids Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ],
                            [
                                "id" => 486,
                                "name" => "Fire HD 10 Kids Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 14,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 15,
                        "name" => "Lenovo",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 496,
                                "name" => "Lenovo Tab P12 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 15,
                                "children" => []
                            ],
                            [
                                "id" => 497,
                                "name" => "Yoga Tab 12",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 15,
                                "children" => []
                            ],
                            [
                                "id" => 498,
                                "name" => "Lenovo Tab P11 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 15,
                                "children" => []
                            ],
                            [
                                "id" => 499,
                                "name" => "Lenovo Tab P11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 15,
                                "children" => []
                            ],
                            [
                                "id" => 500,
                                "name" => "Yoga Tab 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 15,
                                "children" => []
                            ],
                            [
                                "id" => 501,
                                "name" => "Yoga Smart Tab",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 15,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 16,
                        "name" => "Microsoft",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 503,
                                "name" => "Surface Pro 8",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 505,
                                "name" => "Surface Pro 7+",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 506,
                                "name" => "Surface Go 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 823,
                                "name" => "Suface 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 824,
                                "name" => "Suface 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 825,
                                "name" => "Surface",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 826,
                                "name" => "Surface Go 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 827,
                                "name" => "Surface Go",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 828,
                                "name" => "Surface Pro 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 829,
                                "name" => "Surface Pro 6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 830,
                                "name" => "Surface Pro (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 831,
                                "name" => "Surface Pro 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 836,
                                "name" => "Surface Pro X (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 837,
                                "name" => "Surface Pro X (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 902,
                                "name" => "Surface Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 903,
                                "name" => "Surface Pro 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 904,
                                "name" => "Surface Pro 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 19,
                        "name" => "HP",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 502,
                                "name" => "11-inch pc 11 be0022ms",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ]
                        ]
                    ]
                ]
            ],
            [
                'id' => 1,
                'name' => 'Laptop',
                'image' => null,
                'type' => 'group',
                'parent_id' => null,
                'children' => [
                    [
                        "id" => 1,
                        "name" => "Apple",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 554,
                                "name" => "MacBook Pro 16\" (A2485) (2021)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 555,
                                "name" => "MacBook Pro 16\" (A2141) (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 556,
                                "name" => "MacBook Pro 15\" (A1260) (2008)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 557,
                                "name" => "MacBook Pro 14\" (A2442) (2021)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 558,
                                "name" => "MacBook Pro 13\" (A2338) (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 559,
                                "name" => "MacBook Pro 13\" (A2289) (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 560,
                                "name" => "MacBook Pro 13\" (A2251) (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 561,
                                "name" => "MacBook Pro 13\" (A2159) (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 562,
                                "name" => "MacBook Pro Touch Bar 15\" (A1990) (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 563,
                                "name" => "MacBook Pro Touch Bar 15\" (A1990) (2018)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 564,
                                "name" => "MacBook Pro Touch Bar 15\" (A1707) (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 565,
                                "name" => "MacBook Pro Touch Bar 15\" (A1707) (2016)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 566,
                                "name" => "MacBook Pro Touch Bar 13\" (A1989) (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 567,
                                "name" => "MacBook Pro Touch Bar 13\" (A1989) (2018)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 568,
                                "name" => "MacBook Pro Touch Bar 13\" (A1706) (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 569,
                                "name" => "MacBook Pro Touch Bar 13\" (A1706) (2016)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 570,
                                "name" => "MacBook Pro Retina 15\" (A1398) (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 571,
                                "name" => "MacBook Pro Retina 15\" (A1398) (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 572,
                                "name" => "MacBook Pro Retina 15\" (A1398) (Late 2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 573,
                                "name" => "MacBook Pro Retina 15\" (A1398) (Early 2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 574,
                                "name" => "MacBook Pro Retina 15\" (A1398) (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 575,
                                "name" => "MacBook Pro Retina 13\" (A1708) (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 576,
                                "name" => "MacBook Pro Retina 13\" (A1708) (2016)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 577,
                                "name" => "MacBook Pro Retina 13\" (A1502) (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 578,
                                "name" => "MacBook Pro Retina 13\" (A1502) (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 579,
                                "name" => "MacBook Pro Retina 13\" (A1502) (2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 580,
                                "name" => "MacBook Pro Retina 13\" (A1425) (2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 581,
                                "name" => "MacBook Pro Retina 13\" (A1425) (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 582,
                                "name" => "MacBook Pro Unibody 17\" (A1297) (Late 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 583,
                                "name" => "MacBook Pro Unibody 17\" (A1297) (Early 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 584,
                                "name" => "MacBook Pro Unibody 17\" (A1297) (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 585,
                                "name" => "MacBook Pro Unibody 17\" (A1297) (Mid 2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 586,
                                "name" => "MacBook Pro Unibody 17\" (A1297) (Early 2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 587,
                                "name" => "MacBook Pro Unibody 15\" (A1286) (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 588,
                                "name" => "MacBook Pro Unibody 15\" (A1286) (Late 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 589,
                                "name" => "MacBook Pro Unibody 15\" (A1286) (Early 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 590,
                                "name" => "MacBook Pro Unibody 15\" (A1286) (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 591,
                                "name" => "MacBook Pro Unibody 15\" (A1286) (2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 592,
                                "name" => "MacBook Pro Unibody 15\" (A1286) (2008)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 593,
                                "name" => "MacBook Pro Unibody 13\" (A1278) (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 594,
                                "name" => "MacBook Pro Unibody 13\" (A1278) (Late 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 595,
                                "name" => "MacBook Pro Unibody 13\" (A1278) (Early 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 596,
                                "name" => "MacBook Pro Unibody 13\" (A1278) (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 597,
                                "name" => "MacBook Pro Unibody 13\" (A1278) (2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 598,
                                "name" => "MacBook Air 13\" (A2337) (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 599,
                                "name" => "MacBook Air 13\" (A2179) (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 600,
                                "name" => "MacBook Air 13\" (A1932) (Mid 2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 601,
                                "name" => "MacBook Air 13\" (A1932) (Early 2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 602,
                                "name" => "MacBook Air 13\" (A1932) (2018)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 603,
                                "name" => "MacBook Air 13\" (A1466) (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 604,
                                "name" => "MacBook Air 13\" (A1466) (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 605,
                                "name" => "MacBook Air 13\" (A1466) (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 606,
                                "name" => "MacBook Air 13\" (A1466) (2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 607,
                                "name" => "MacBook Air 13\" (A1466) (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 608,
                                "name" => "MacBook Air 13\" (A1369) (2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 609,
                                "name" => "MacBook Air 13\" (A1369) (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 610,
                                "name" => "MacBook Air 13\" (A1304) (2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 611,
                                "name" => "MacBook Air 13\" (A1304) (2008)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 612,
                                "name" => "MacBook Air 13\" (A1237) (2008)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 613,
                                "name" => "MacBook Air 11\" (A1465) (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 614,
                                "name" => "MacBook Air 11\" (A1465) (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 615,
                                "name" => "MacBook Air 11\" (A1465) (2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 616,
                                "name" => "MacBook Air 11\" (A1465) (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 617,
                                "name" => "MacBook Air 11\" (A1370) (2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 618,
                                "name" => "MacBook Air 11\" (A1370) (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 619,
                                "name" => "MacBook 13\" (A1181) (Mid 2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 620,
                                "name" => "MacBook 13\" (A1181) (Early 2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 621,
                                "name" => "MacBook 13\" (A1181) (2008)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 622,
                                "name" => "MacBook 13\" (A1181) (Late 2007)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 623,
                                "name" => "MacBook 13\" (A1181) (Mid 2007)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 624,
                                "name" => "MacBook 13\" (A1181) (2006)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 625,
                                "name" => "MacBook Retina 12\" (A1534) (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 626,
                                "name" => "MacBook Retina 12\" (A1534) (2016)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 627,
                                "name" => "MacBook Retina 12\" (A1534) (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 628,
                                "name" => "MacBook Unibody 13\" (A1342) (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 629,
                                "name" => "MacBook Unibody 13\" (A1342) (2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 630,
                                "name" => "MacBook Unibody 13\" (A1278) (2008)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 7,
                        "name" => "Huawei",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 693,
                                "name" => "MateBook X Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 694,
                                "name" => "MateBook X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 695,
                                "name" => "MateBook 14s",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 696,
                                "name" => "MateBook 13s",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 697,
                                "name" => "MateBook 16",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 698,
                                "name" => "MateBook 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 699,
                                "name" => "MateBook 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 700,
                                "name" => "MateBook D 16",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 701,
                                "name" => "MateBook D 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 702,
                                "name" => "MateBook D 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ],
                            [
                                "id" => 703,
                                "name" => "MateBook E",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 7,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 10,
                        "name" => "Asus",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 969,
                                "name" => "ZenBook Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 970,
                                "name" => "Zenbook Classic",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 971,
                                "name" => "VivoBook S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 972,
                                "name" => "VivoBook Classic",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 973,
                                "name" => "VivoBook Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 974,
                                "name" => "ROG Strix",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 975,
                                "name" => "ROG Zephyrus",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 976,
                                "name" => "ROG Mothership",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ],
                            [
                                "id" => 977,
                                "name" => "Asus Chromebook",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 10,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 16,
                        "name" => "Microsoft",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 631,
                                "name" => "Surface Laptop Go 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 632,
                                "name" => "Surface Laptop Go",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 633,
                                "name" => "Surface Laptop Studio",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 634,
                                "name" => "Surface Laptop 4 15\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 635,
                                "name" => "Surface Laptop 4 13.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 636,
                                "name" => "Surface Laptop 3 15\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 637,
                                "name" => "Surface Laptop 3 13.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 638,
                                "name" => "Surface Laptop 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 639,
                                "name" => "Surface Laptop",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 640,
                                "name" => "Surface Book 3 15\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 641,
                                "name" => "Surface Book 3 13.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 642,
                                "name" => "Surface Book 2 15\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 643,
                                "name" => "Surface Book 2 13.5\"",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 644,
                                "name" => "Surface Book",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 645,
                                "name" => "Surface Laptop SE",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 18,
                        "name" => "Acer",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 1018,
                                "name" => "Aspire E",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1019,
                                "name" => "Aspire S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1020,
                                "name" => "Aspire One",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1021,
                                "name" => "Nitro 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1022,
                                "name" => "Nitro 7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1023,
                                "name" => "Acer Chromebook 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1024,
                                "name" => "Acer Chromebook 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1025,
                                "name" => "Acer Chromebook 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ],
                            [
                                "id" => 1026,
                                "name" => "Acer Chromebook 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 18,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 19,
                        "name" => "HP",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 993,
                                "name" => "ZBook Studio",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 994,
                                "name" => "ZBook 14u",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 995,
                                "name" => "ZBook 15u",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 996,
                                "name" => "ZBook 15v",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 997,
                                "name" => "ZBook x2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 998,
                                "name" => "ProBook 430",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 999,
                                "name" => "ProBook 440",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1000,
                                "name" => "ProBook 445",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1001,
                                "name" => "ProBook 640",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1002,
                                "name" => "ProBook 645",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1003,
                                "name" => "Essential 240",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1004,
                                "name" => "Essential 245",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1005,
                                "name" => "Envy 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1006,
                                "name" => "Envy x360",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1007,
                                "name" => "Omen 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1008,
                                "name" => "Omen 17",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1009,
                                "name" => "Pavilion 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1010,
                                "name" => "Pavilion 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1011,
                                "name" => "Pavilion 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1012,
                                "name" => "Pavilion Gaming",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1013,
                                "name" => "Pavilion 17",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1014,
                                "name" => "Notebook 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1015,
                                "name" => "Notebook 17",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1016,
                                "name" => "Notebook 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ],
                            [
                                "id" => 1017,
                                "name" => "HP Chromebook 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 19,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 20,
                        "name" => "Dell",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 978,
                                "name" => "Latitude 3000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 979,
                                "name" => "Latitude 5000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 980,
                                "name" => "Latitude 7000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 981,
                                "name" => "Vostro 3000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 982,
                                "name" => "Vostro 5000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 983,
                                "name" => "Inspiron 3000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 984,
                                "name" => "Inspiron 5000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 985,
                                "name" => "Inspiron 7000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 986,
                                "name" => "XPS 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 987,
                                "name" => "XPS 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 988,
                                "name" => "Chromebook 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 989,
                                "name" => "Chromebook 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 990,
                                "name" => "G3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 991,
                                "name" => "G5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 992,
                                "name" => "G7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 21,
                        "name" => "Alienware",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 646,
                                "name" => "Alienware X17 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 647,
                                "name" => "Alienware X17",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 648,
                                "name" => "Alienware X15 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 649,
                                "name" => "Alienware X15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 650,
                                "name" => "Alienware X14 R1",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 651,
                                "name" => "Alienware X14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 652,
                                "name" => "Alienware M18x R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 653,
                                "name" => "Alienware M18x",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 654,
                                "name" => "Alienware M17 R5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 655,
                                "name" => "Alienware M17 R4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 656,
                                "name" => "Alienware M17 R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 657,
                                "name" => "Alienware M17 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 658,
                                "name" => "Alienware M17",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 659,
                                "name" => "Alienware M17x R4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 660,
                                "name" => "Alienware M17x R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 661,
                                "name" => "Alienware M17x R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 662,
                                "name" => "Alienware M17x",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 663,
                                "name" => "Alienware M15 R7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 664,
                                "name" => "Alienware M15 R6",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 665,
                                "name" => "Alienware M15 R5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 666,
                                "name" => "Alienware M15 R4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 667,
                                "name" => "Alienware M15 R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 668,
                                "name" => "Alienware M15 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 669,
                                "name" => "Alienware M15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 670,
                                "name" => "Alienware M15x",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 671,
                                "name" => "Alienware M14x R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 672,
                                "name" => "Alienware M14x",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 673,
                                "name" => "Alienware M11x R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 674,
                                "name" => "Alienware M11x R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 675,
                                "name" => "Alienware M11x",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 676,
                                "name" => "Alienware 18 2015",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 677,
                                "name" => "Alienware 18 2014",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 678,
                                "name" => "Alienware 18 2013",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 679,
                                "name" => "Alienware 17 R5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 680,
                                "name" => "Alienware 17 R4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 681,
                                "name" => "Alienware 17 R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 682,
                                "name" => "Alienware 17 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 683,
                                "name" => "Alienware 17",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 684,
                                "name" => "Alienware 15 R4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 685,
                                "name" => "Alienware 15 R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 686,
                                "name" => "Alienware 15 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 687,
                                "name" => "Alienware 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 688,
                                "name" => "Alienware 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 689,
                                "name" => "Alienware 13 R3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 690,
                                "name" => "Alienware 13 R2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 691,
                                "name" => "Alienware 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ],
                            [
                                "id" => 692,
                                "name" => "Area-51m",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 21,
                                "children" => []
                            ]
                        ]
                    ]
                ]
            ],
            [
                'id' => 1,
                'name' => 'Computer',
                'image' => null,
                'type' => 'group',
                'parent_id' => null,
                'children' => [
                    [
                        "id" => 1,
                        "name" => "Apple",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 742,
                                "name" => "iMac M1 24\" (2021)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 743,
                                "name" => "iMac Pro (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 744,
                                "name" => "iMac Retina 27\" (2020)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 745,
                                "name" => "iMac Retina 27\" (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 746,
                                "name" => "iMac Retina 27\" (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 747,
                                "name" => "iMac Retina 27\" (Late 2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 748,
                                "name" => "iMac Retina 27\" (Mid 2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 749,
                                "name" => "iMac Retina 27\" (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 750,
                                "name" => "iMac Retina 27\" (2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 751,
                                "name" => "iMac Retina 21.5\" (2019)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 752,
                                "name" => "iMac Retina 21.5\" (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 753,
                                "name" => "iMac Retina 21.5\" (2015)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 754,
                                "name" => "iMac 27\" (2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 755,
                                "name" => "iMac 27\" (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 756,
                                "name" => "iMac 27\" (2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 757,
                                "name" => "iMac 27\" (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 758,
                                "name" => "iMac 27\" (2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 759,
                                "name" => "iMac 21.5\" (2017)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 760,
                                "name" => "iMac 21.5\" (2014)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 761,
                                "name" => "iMac 21.5\" (Late 2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 762,
                                "name" => "iMac 21.5\" (2012)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 763,
                                "name" => "iMac 21.5\" (Late 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 764,
                                "name" => "iMac 21.5\" (Mid 2011)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 765,
                                "name" => "iMac 21.5\" (2010)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 766,
                                "name" => "iMac 21.5\" (2009)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ],
                            [
                                "id" => 838,
                                "name" => "iMac 21.5\" (Early 2013)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 1,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 20,
                        "name" => "Dell",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 978,
                                "name" => "Latitude 3000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 979,
                                "name" => "Latitude 5000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 980,
                                "name" => "Latitude 7000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 981,
                                "name" => "Vostro 3000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 982,
                                "name" => "Vostro 5000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 983,
                                "name" => "Inspiron 3000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 984,
                                "name" => "Inspiron 5000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 985,
                                "name" => "Inspiron 7000",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 986,
                                "name" => "XPS 13",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 987,
                                "name" => "XPS 15",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 988,
                                "name" => "Chromebook 11",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 989,
                                "name" => "Chromebook 14",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 990,
                                "name" => "G3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 991,
                                "name" => "G5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ],
                            [
                                "id" => 992,
                                "name" => "G7",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 20,
                                "children" => []
                            ]
                        ]
                    ]
                ]
            ],
            [
                'id' => 1,
                'name' => 'Watch',
                'image' => null,
                'type' => 'group',
                'parent_id' => null,
                'children' => []
            ],
            [
                'id' => 1,
                'name' => 'Console',
                'image' => null,
                'type' => 'group',
                'parent_id' => null,
                'children' => [
                    [
                        "id" => 16,
                        "name" => "Microsoft",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 732,
                                "name" => "Xbox Series X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 733,
                                "name" => "Xbox Series S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 734,
                                "name" => "Xbox One S",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 735,
                                "name" => "Xbox One X",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 736,
                                "name" => "Xbox One S All-Digital Edition",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 737,
                                "name" => "Xbox One",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 738,
                                "name" => "Xbox 360 Slim",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 739,
                                "name" => "Xbox 360 Elite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 740,
                                "name" => "Xbox",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ],
                            [
                                "id" => 741,
                                "name" => "Xbox 360",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 16,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 22,
                        "name" => "Sony",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 718,
                                "name" => "PlayStation 5",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 719,
                                "name" => "PlayStation 4",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 720,
                                "name" => "PlayStation VR",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 721,
                                "name" => "PlayStation 4 Pro",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 722,
                                "name" => "PlayStation 4 Slim",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 724,
                                "name" => "PlayStation 2",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 725,
                                "name" => "PlayStation 3 Slim",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 726,
                                "name" => "PlayStation 3",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 727,
                                "name" => "PlayStation 2 Slim",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 728,
                                "name" => "PlayStation Vita",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 729,
                                "name" => "PlayStation Portable Go (PSP Go)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 730,
                                "name" => "PlayStation Portable Slim (PSP Slim)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ],
                            [
                                "id" => 905,
                                "name" => "PlayStation Portable (PSP)",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 22,
                                "children" => []
                            ]
                        ]
                    ],
                    [
                        "id" => 24,
                        "name" => "Nintendo",
                        "image" => null,
                        "type" => "brand",
                        "children" => [
                            [
                                "id" => 704,
                                "name" => "Nintendo Switch",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 705,
                                "name" => "Nintendo Switch - OLED",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 706,
                                "name" => "Nintendo Switch Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 707,
                                "name" => "Wii U",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 708,
                                "name" => "Wii",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 709,
                                "name" => "GameCube",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 710,
                                "name" => "3DS XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 711,
                                "name" => "3DS",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 712,
                                "name" => "2DS XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 713,
                                "name" => "2DS",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 714,
                                "name" => "DSi XL",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 715,
                                "name" => "DSi",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 716,
                                "name" => "DS Lite",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ],
                            [
                                "id" => 717,
                                "name" => "DS",
                                "image" => null,
                                "type" => "model",
                                "parent_id" => 24,
                                "children" => []
                            ]
                        ]
                    ]
                ]
            ],
        ];

        RegistryService::create($registries,null);

        Log::info("Database\Seeders\\tenant\DefaultRegisteriesSeeder .................. DONE");
    }
}
