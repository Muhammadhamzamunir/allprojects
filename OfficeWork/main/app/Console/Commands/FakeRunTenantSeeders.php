<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FakeRunTenantSeeders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenants:seed {seeder? : The name of the seeder class (optional)}';
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run seeders for all tenants';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenants = Tenant::all(); // Adjust based on your Tenant model

        foreach ($tenants as $tenant) {
            $this->info("Running seeders for tenant: {$tenant->name} (ID: {$tenant->id})");

            $seeder = $this->argument('seeder');
            if ($seeder && !Str::startsWith($seeder, 'Database\\')) {
                $seeder = 'Database\\Seeders\\Tenant\\' . str_replace('/', '\\', $seeder);
            } elseif (!$seeder) {
                $seeder = 'Database\\Seeders\\Tenant\\DefaultStatusesSeeder';
            }

            $this->info("Attempting to run seeder: {$seeder}");
            $command = "db:seed --class={$seeder}";
            // Switch to the tenant's context (database or schema)
            $this->switchToTenant($tenant);

            // Run the seeder
            $seeder = $this->argument('seeder');
            $command = $seeder ? "db:seed --class={$seeder}" : 'db:seed';

            try {
                Artisan::call($command);
                $this->info("Seeders executed successfully for tenant: {$tenant->name}");
            } catch (\Exception $e) {
                $this->error("Failed to seed tenant {$tenant->name}: {$e->getMessage()}");
            }
        }
    }

    protected function switchToTenant($tenant)
    {
        $database = 'tenant'.$tenant->id;
        // Example for separate databases
        config(['database.connections.mysql.database' => $database]); // Adjust based on your setup
        DB::purge('mysql'); // Clear the connection
        DB::reconnect('mysql'); // Reconnect to the tenant's database

        // If using a package like Spatie, you might do:
        // tenancy()->initialize($tenant);
    }
}
