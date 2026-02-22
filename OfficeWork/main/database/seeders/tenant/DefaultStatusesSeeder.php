<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\StatusGroupService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class DefaultStatusesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\Tenant\DefaultStatusesSeeder .................. RUNNING");

        // Define all status groups
        $statusGroups = [
            'work_order' => [
                [
                    'name' => 'new',
                    'color' => '#579dff',
                    'statuses' => [
                        ['name' => 'new', 'default' => true],
                        ['name' => 'checked in', 'default' => true],
                    ],
                ],
                [
                    'name' => 'in progress',
                    'color' => '#4bce97',
                    'statuses' => [
                        ['name' => 'in progress', 'default' => true]
                    ],
                ],
                [
                    'name' => 'pending',
                    'color' => '#f87462',
                    'statuses' => [
                        ['name' => 'pending', 'default' => true]
                    ],
                ],
                [
                    'name' => 'completed',
                    'color' => '#94c748',
                    'statuses' => [
                        ['name' => 'completed', 'default' => true]
                    ],
                ],
                [
                    'name' => 'delivery',
                    'color' => '#9f8fef',
                    'statuses' => [
                        ['name' => 'delivery', 'default' => true]
                    ],
                ],
                [
                    'name' => 'closed',
                    'color' => '#8590a2',
                    'statuses' => [
                        ['name' => 'closed', 'default' => true],
                        ['name' => 'cancelled', 'default' => true],
                        ['name' => 'archived', 'default' => true]
                    ],
                ]
            ],
            'sale' => [
                [
                    'name' => 'new',
                    'color' => '#579dff',
                    'statuses' => [
                        ['name' => 'saved', 'default' => true],
                    ],
                ],
                [
                    'name' => 'completed',
                    'color' => '#94c748',
                    'statuses' => [
                        ['name' => 'completed', 'default' => true]
                    ],
                ],
                [
                    'name' => 'closed',
                    'color' => '#8590a2',
                    'statuses' => [
                        ['name' => 'closed', 'default' => true],
                    ],
                ]
            ],
            'leads' => [
                [
                    'name' => 'new',
                    'color' => '#579dff',
                    'statuses' => [
                        ['name' => 'new lead', 'default' => true],
                        ['name' => 'new contact', 'default' => true],
                    ],
                ],
                [
                    'name' => 'in progress',
                    'color' => '#4bce97',
                    'statuses' => [
                        ['name' => 'work in progress', 'default' => true]
                    ],
                ],
                [
                    'name' => 'pending',
                    'color' => '#f87462',
                    'statuses' => [
                        ['name' => 'pending', 'default' => true]
                    ],
                ],
                [
                    'name' => 'won',
                    'color' => '#94c748',
                    'statuses' => [
                        ['name' => 'won', 'default' => true],
                    ],
                ],
                [
                    'name' => 'lost',
                    'color' => '#f87462',
                    'statuses' => [
                        ['name' => 'lost', 'default' => true],
                    ],
                ]
            ],
            'estimate' => [
                [
                    'name' => 'new',
                    'color' => '#579dff',
                    'statuses' => [
                        ['name' => 'estimate - new', 'default' => true],
                    ],
                ],
                [
                    'name' => 'pending',
                    'color' => '#f87462',
                    'statuses' => [
                        ['name' => 'estimate - awaiting approval', 'default' => true],
                        ['name' => 'estimate - pending', 'default' => true]
                    ],
                ],
                [
                    'name' => 'completed',
                    'color' => '#94c748',
                    'statuses' => [
                        ['name' => 'estimate - approved', 'default' => true]
                    ],
                ],
                [
                    'name' => 'closed',
                    'color' => '#8590a2',
                    'statuses' => [
                        ['name' => 'estimate - rejected', 'default' => true],
                        ['name' => 'estimate - converted', 'default' => true],
                    ],
                ]
            ],
            'invoice' => [
                [
                    'name' => 'new',
                    'color' => '#579dff',
                    'statuses' => [
                        ['name' => 'draft', 'default' => true],
                    ],
                ],
                [
                    'name' => 'pending',
                    'color' => '#f87462',
                    'statuses' => [
                        ['name' => 'sent', 'default' => true],
                        ['name' => 'awaiting payment', 'default' => true],
                    ],
                ],
                [
                    'name' => 'paid',
                    'color' => '#4bce97',
                    'statuses' => [
                        ['name' => 'paid', 'default' => true],
                    ],
                ],
                [
                    'name' => 'cancelled',
                    'color' => '#8590a2',
                    'statuses' => [
                        ['name' => 'cancelled', 'default' => true],
                    ],
                ],
            ]
        ];

        // Process each groupable type
        foreach ($statusGroups as $groupableType => $groups) {
            $this->seedStatusGroups($groupableType, $groups);
        }

        Log::info("Database\Seeders\\Tenant\DefaultStatusesSeeder .................. DONE");
    }

    /**
     * Reusable function to seed or update StatusGroups and their Statuses.
     *
     * @param string $groupableType
     * @param array $groups
     * @return void
     */
    protected function seedStatusGroups(string $groupableType, array $groups): void
    {
        foreach ($groups as $group) {
            $groupWithoutStatuses = Arr::except($group, ['statuses']);
            $groupData = array_merge($groupWithoutStatuses, [
                'default' => true,
                'groupable_type' => $groupableType
            ]);

            // Update or create StatusGroup
            $statusGroup = StatusGroupService::build()->updateOrCreate(
                [
                    'name' => $groupData['name'],
                    'groupable_type' => $groupableType,
                ],
                $groupData
            );

            // Update or create Statuses
            foreach ($group['statuses'] as $status) {
                $newStatus = $statusGroup->statuses()->updateOrCreate(
                    ['name' => $status['name']],
                    $status
                );
            }
        }
    }
}
