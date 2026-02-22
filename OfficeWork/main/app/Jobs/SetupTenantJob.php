<?php

namespace App\Jobs;

use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Stancl\Tenancy\Database\DatabaseManager;
use Stancl\Tenancy\Database\Models\Domain;

class SetupTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tenantId;
    public $registrationData;
    
    public $timeout = 600; // 10 minutes
    public $tries = 1;

    /**
     * Create a new job instance.
     */
    public function __construct($tenantId, array $registrationData)
    {
        $this->tenantId = $tenantId;
        $this->registrationData = $registrationData;
    }

    /**
     * Execute the job.
     */
    public function handle(DatabaseManager $databaseManager): void
    {
        try {
            Log::info('Starting tenant setup', ['tenant_id' => $this->tenantId]);
            
            // Get the tenant
            $tenant = Tenant::find($this->tenantId);
            
            if (!$tenant) {
                throw new \Exception('Tenant not found with ID: ' . $this->tenantId);
            }

            // Step 1: Create Database (synchronously within this job)
            Log::info('Creating tenant database', ['tenant_id' => $this->tenantId]);
            $tenant->database()->makeCredentials();
            $databaseManager->ensureTenantCanBeCreated($tenant);
            $tenant->database()->manager()->createDatabase($tenant);

            // Step 2: Run Migrations (synchronously within this job)
            Log::info('Running tenant migrations', ['tenant_id' => $this->tenantId]);
            Artisan::call('tenants:migrate', [
                '--tenants' => [$tenant->getTenantKey()],
            ]);

            // Step 3: Create Domain (in central DB, before switching context)
            Log::info('Creating tenant domain', ['tenant_id' => $this->tenantId]);
            $domainName = $this->registrationData['domain'] . '.' . config('app.domain');
            Domain::create([
                'domain' => $domainName,
                'tenant_id' => $tenant->id,
            ]);

            // Step 4: Dispatch the seeder job
            Log::info('Dispatching tenant seeder job', ['tenant_id' => $this->tenantId]);
            RunTenantSeederJob::dispatch($this->tenantId, $this->registrationData)
                ->onQueue('registrations')
                ->onConnection('database');

            Log::info('Tenant setup completed successfully', ['tenant_id' => $this->tenantId]);

        } catch (\Exception $e) {
            Log::error('Tenant setup failed', [
                'tenant_id' => $this->tenantId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('Tenant setup job failed permanently', [
            'tenant_id' => $this->tenantId,
            'error' => $exception->getMessage(),
        ]);
    }
}

