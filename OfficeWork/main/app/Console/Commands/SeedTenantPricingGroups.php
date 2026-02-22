<?php

namespace App\Console\Commands;

use App\Http\Services\Api\PricingGroupService;
use App\Models\Admin\BranchInventory;
use App\Models\Api\PricingGroup;
use App\Models\Tenant;
use Illuminate\Console\Command;

class SeedTenantPricingGroups extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pricing-group:seed-missing
                            {tenant_id? : The tenant ID to run the seeding for}
                            {--default-name=Retail : Name to use for the default pricing group}
                            {--type=% : Type of adjustment for the default pricing group (e.g. %, fixed)}
                            {--amount=0 : Amount of adjustment for the default pricing group}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Seed a default pricing group for branch inventories without any pricing groups in a specific tenant.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            $tenant = tenant();
            $needsToEndTenancy = false;

            if (!$tenant) {
                $tenantId = $this->argument('tenant_id');

                if (!$tenantId) {
                    $tenants = Tenant::select('id', 'business_name', 'email')->orderBy('business_name')->get();

                    if ($tenants->isEmpty()) {
                        $this->error('No tenants found.');
                        return self::FAILURE;
                    }

                    $this->table(
                        ['ID', 'Business Name', 'Email'],
                        $tenants->map(fn ($t) => [$t->id, $t->business_name, $t->email])->toArray()
                    );

                    $tenantId = $this->ask('Enter the tenant ID to seed pricing groups for');
                }

                /** @var Tenant|null $tenant */
                $tenant = Tenant::find($tenantId);

                if (!$tenant) {
                    $this->error("Tenant not found with ID: {$tenantId}");
                    return self::FAILURE;
                }

                tenancy()->initialize($tenant);
                $needsToEndTenancy = true;
            }

            $this->comment("Target tenant: {$tenant->business_name} ({$tenant->id})");

            $defaultPricingGroup = $this->ensureDefaultPricingGroupExists();

            if (!$defaultPricingGroup) {
                $this->error('Unable to create or retrieve a default pricing group.');

                if ($needsToEndTenancy) {
                    tenancy()->end();
                }

                return self::FAILURE;
            }

            $branchInventoryQuery = BranchInventory::query()->doesntHave('pricing_groups');
            $totalMissing = (clone $branchInventoryQuery)->count();

            if ($totalMissing === 0) {
                $this->info('All branch inventories already have pricing groups. Nothing to do.');

                if ($needsToEndTenancy) {
                    tenancy()->end();
                }

                return self::SUCCESS;
            }

            $this->info("Found {$totalMissing} branch inventories without pricing groups. Seeding...");

            $processed = 0;
            $errors = 0;

            $branchInventoryQuery
                ->with(['inventory_item'])
                ->orderBy('id')
                ->chunk(100, function ($branchInventories) use (&$processed, &$errors, $defaultPricingGroup) {
                    /** @var \Illuminate\Support\Collection<int, BranchInventory> $branchInventories */
                    $branchInventories->each(function (BranchInventory $branchInventory) use (&$processed, &$errors, $defaultPricingGroup) {
                        $inventoryItem = $branchInventory->inventory_item;

                        if (!$inventoryItem) {
                            $errors++;
                            $this->warn("Skipping branch inventory {$branchInventory->id}: missing related inventory item.");
                            return;
                        }

                        $cost = (float) $inventoryItem->cost;
                        $amount = (float) $defaultPricingGroup->amount;
                        $price = $cost * (1 + ($amount / 100));
                        $markup = $cost > 0 ? (($price - $cost) / $cost) * 100 : 0;
                        $margin = $price > 0 ? (($price - $cost) / $price) * 100 : 0;

                        $branchInventory->pricing_groups()->syncWithoutDetaching([
                            $defaultPricingGroup->id => [
                                'price' => round($price, 2),
                                'inclusive_price' => 0,
                                'markup' => round($markup, 2),
                                'margin' => round($margin, 2),
                            ],
                        ]);

                        $processed++;
                    });
                });

            $this->info("Seeded default pricing group for {$processed} branch inventories.");

            if ($errors > 0) {
                $this->warn("Encountered {$errors} branch inventories without an inventory item relation. They were skipped.");
            }

            if ($needsToEndTenancy) {
                tenancy()->end();
            }

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('An error occurred while seeding pricing groups: ' . $e->getMessage());
            $this->line($e->getTraceAsString());

            if (isset($needsToEndTenancy) && $needsToEndTenancy && tenancy()->initialized) {
                tenancy()->end();
            }

            return self::FAILURE;
        }
    }

    /**
     * Ensure the tenant has a default pricing group available.
     */
    protected function ensureDefaultPricingGroupExists(): ?PricingGroup
    {
        $defaultPricingGroup = PricingGroup::query()->where('default', true)->first();

        if ($defaultPricingGroup) {
            return $defaultPricingGroup;
        }

        $data = [
            'name' => $this->option('default-name'),
            'active' => true,
            'type' => $this->option('type'),
            'amount' => (float) $this->option('amount'),
            'default' => true,
        ];

        return PricingGroupService::create($data);
    }
}

