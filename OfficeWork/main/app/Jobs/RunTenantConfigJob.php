<?php

namespace App\Jobs;

use App\Http\Services\Api\TransactionRegisterService;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessService;
use App\Http\Services\Database\BusinessSettingService;
use App\Models\Admin\User;
use App\Models\Tenant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RunTenantConfigJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $data;
    /**
     * Create a new job instance.
     *
     * @param mixed $data
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $business = BusinessService::build()->createBusiness( (object) collect($this->data)->toArray());

        $tenant = Tenant::create([
            'business_name' => $business->name,
            'first_name' => $this->data['first_name'],
            'last_name' => $this->data['last_name'],
            'email' => $this->data['email'],
            'is_active' => true,
            'business_id' => $business->id,
        ]);

        $tenant->createDomain($this->data['domain'].'.'.config('app.domain'));

        tenancy()->initialize($tenant);

        RunTenantSeederJob::dispatch($tenant);

        $tenantUser = User::create([
            'first_name' => $this->data['first_name'],
            'last_name' => $this->data['last_name'],
            'email' => $this->data['email'],
            'joining_date' => now()->toDateString(),
            'password' => $this->data['password'],
            'pin' => 2213,
        ]);

        $tenantUser->assignRole(['business owner']);

        $business_branch = BusinessBranchService::build()->createBusinessBranch((object) collect($this->data)->merge([
            'main' => true,
            'location_id' => null,
            'branch_name' => $this->data['branch_name'] ?? 'Main'
        ])->toArray());

        $tenantUser->business_branch_users()->attach($business_branch->id);

        \App\Http\Services\Api\TransactionRegisterService::build()->create([
            'name' =>  'Register 1',
            'business_branch_id' => $business_branch->id,
        ]);

        BusinessSettingService::build()->create();

        tenancy()->end();

    }
}
