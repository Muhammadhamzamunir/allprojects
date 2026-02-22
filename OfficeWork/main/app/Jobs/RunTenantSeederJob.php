<?php

namespace App\Jobs;

use App\Http\Services\Api\ClientService;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessSettingService;
use App\Models\Admin\User;
use Database\Seeders\tenant\ActionsTableSeeder;
use Database\Seeders\tenant\DefaultOrderTypeSeeder;
use Database\Seeders\tenant\DefaultPricingGroupsSeeder;
use Database\Seeders\tenant\DefaultPrintTemplatesSeeder;
use Database\Seeders\tenant\DefaultRegisteriesSeeder;
use Database\Seeders\tenant\DefaultStatusesSeeder;
use Database\Seeders\tenant\DefaultInventoryUnitsSeeder;
use Database\Seeders\tenant\DefaultPaymentMethodsSeeder;
use Database\Seeders\tenant\RolesAndPermissionsSeeder;
use App\Mail\NewTenantCreatedNotification;
use App\Mail\TenantAccountReady;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class RunTenantSeederJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $tenantId;
    public $data;
    
    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 300; // 5 minutes

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * @param $tenantId
     * @param $data
     */
    public function __construct($tenantId, $data)
    {
        $this->tenantId = $tenantId;
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Get the tenant
            $tenant = \App\Models\Tenant::find($this->tenantId);
            
            if (!$tenant) {
                throw new \Exception('Tenant not found with ID: ' . $this->tenantId);
            }

            // Initialize tenancy context
            // Database and domain are already created by SetupTenantJob
            tenancy()->initialize($tenant);

        $seederClasses = [
            RolesAndPermissionsSeeder::class,
            DefaultRegisteriesSeeder::class,
            DefaultStatusesSeeder::class,
            ActionsTableSeeder::class,
            DefaultInventoryUnitsSeeder::class,
            DefaultPaymentMethodsSeeder::class,
            DefaultPricingGroupsSeeder::class,
            DefaultPrintTemplatesSeeder::class,
            DefaultOrderTypeSeeder::class,
        ];

        foreach ($seederClasses as $seederClass) {
            (new $seederClass)->run();
        }

        $tenantUser = User::create([
            'first_name' => $this->data['first_name'],
            'last_name' => $this->data['last_name'],
            'email' => $this->data['email'],
            'joining_date' => now()->toDateString(),
            'password' => $this->data['password'],
            'pin' => 2213,
            'is_active' => true
        ]);

        $tenantUser->assignRole(['business owner']);

        ClientService::build()->create([
            'type'             => 'employee',
            'clientable_id'    => $tenantUser->id,
            'clientable_type'  => $tenantUser->getMorphClass(),
            'client_business_id' => null,
        ]);

        $business_branch = BusinessBranchService::build()->createBusinessBranch((object)collect($this->data)->merge([
            'main' => true,
            'location_id' => null,
            'branch_name' => $this->data['branch_name'] ?? 'Main'
        ])->toArray());

        $tenantUser->business_branch_users()->attach($business_branch->id);

        BusinessSettingService::build()->create();

            // End tenancy context before sending emails (switch back to central DB)
            tenancy()->end();

            // Send confirmation emails
            $domain = $this->data['domain'] . '.' . config('app.domain');
            
            // Send email to customer with login link
            Mail::to($tenant->email)->send(new TenantAccountReady($tenant, $domain));
            
            // Send notification to admin
            $adminEmail = config('mail.admin_email', env('ADMIN_MAIL'));
            if ($adminEmail) {
                Mail::to($adminEmail)->send(new NewTenantCreatedNotification($tenant, $domain));
            }

            \Illuminate\Support\Facades\Log::info('Tenant setup emails sent successfully', [
                'tenant_id' => $this->tenantId,
                'domain' => $domain
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Tenant seeding failed', [
                'tenant_id' => $this->tenantId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        } finally {
            // Ensure tenancy context is ended (in case of exceptions before email sending)
            if (tenancy()->initialized) {
                tenancy()->end();
            }
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        \Illuminate\Support\Facades\Log::error('Tenant seeding job failed permanently', [
            'tenant_id' => $this->tenantId,
            'error' => $exception->getMessage(),
        ]);
        
        // Optionally mark tenant as failed or send notification
        // You could update tenant status, send email to admin, etc.
    }
}
