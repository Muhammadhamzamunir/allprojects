<?php

namespace App\Console\Commands;

use App\Models\Admin\FaultItem;
use App\Models\Tenant;
use Illuminate\Console\Command;

class MigrateFaultItemClientId extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fault-items:migrate-client-id
                            {tenant_id? : Run the migration for a specific tenant}
                            {--chunk=100 : Number of fault items to process per chunk}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate fault_items.client_id using the related assets client_id';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $chunkSize = max((int) $this->option('chunk'), 1);

        if (tenancy()->initialized) {
            $tenant = tenant();
            [$updated, $skipped] = $this->migrateForTenant($chunkSize);

            $this->info("Tenant {$tenant->id}: Updated {$updated}, Skipped {$skipped}");

            return self::SUCCESS;
        }

        $tenantId = $this->argument('tenant_id');

        $tenants = Tenant::query()
            ->when($tenantId, fn ($query) => $query->where('id', $tenantId))
            ->orderBy('id')
            ->get();

        if ($tenants->isEmpty()) {
            $message = $tenantId
                ? "Tenant not found with ID: {$tenantId}"
                : 'No tenants found to process.';

            $this->warn($message);

            return self::FAILURE;
        }

        foreach ($tenants as $tenant) {
            $this->info("Processing tenant {$tenant->id} ({$tenant->business_name})");

            tenancy()->initialize($tenant);

            try {
                [$updated, $skipped] = $this->migrateForTenant($chunkSize);
                $this->info("Tenant {$tenant->id}: Updated {$updated}, Skipped {$skipped}");
            } finally {
                tenancy()->end();
            }
        }

        $this->info('Completed client_id migration for all targeted tenants.');

        return self::SUCCESS;
    }

    /**
     * @return array{int,int}
     */
    protected function migrateForTenant(int $chunkSize): array
    {
        $updated = 0;
        $skipped = 0;

        FaultItem::query()
            ->with('asset:id,client_id')
            ->whereNotNull('asset_id')
            ->orderBy('id')
            ->chunk($chunkSize, function ($faultItems) use (&$updated, &$skipped) {
                /** @var \App\Models\Admin\FaultItem $faultItem */
                foreach ($faultItems as $faultItem) {
                    $assetClientId = $faultItem->asset?->client_id;

                    if (!$assetClientId) {
                        $skipped++;
                        continue;
                    }

                    if ($faultItem->client_id === $assetClientId) {
                        $skipped++;
                        continue;
                    }

                    $faultItem->forceFill(['client_id' => $assetClientId])->saveQuietly();
                    $updated++;
                }
            });

        return [$updated, $skipped];
    }
}
