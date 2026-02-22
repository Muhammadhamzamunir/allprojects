<?php

namespace Tests\Unit;

use App\Jobs\RunTenantConfigJob;
use Illuminate\Support\Facades\Queue;
use Mockery;
use PHPUnit\Framework\TestCase;

class RunTenantConfigJobTest extends TestCase
{
    public function test_job_processes_successfully()
    {
        // Mock data
        $data = [
            'business_name' => 'Test Business',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => bcrypt('password123'),
            'domain' => 'testbusiness',
            'branch_name' => 'Main Branch',
        ];

        // Mock dependencies
        $mockBusinessService = Mockery::mock('overload:' . \App\Http\Services\Database\BusinessService::class);
        $mockBusinessService->shouldReceive('build->createBusiness')
            ->andReturn((object) ['name' => 'Test Business', 'id' => 1]);

        $mockBusinessBranchService = Mockery::mock('overload:' . \App\Http\Services\Database\BusinessBranchService::class);
        $mockBusinessBranchService->shouldReceive('build->createBusinessBranch')
            ->andReturn((object) ['id' => 1]);

        $mockTransactionRegisterService = Mockery::mock('overload:' . \App\Http\Services\Api\TransactionRegisterService::class);
        $mockTransactionRegisterService->shouldReceive('build->create')
            ->andReturn(true);

        $mockBusinessSettingService = Mockery::mock('overload:' . \App\Http\Services\Database\BusinessSettingService::class);
        $mockBusinessSettingService->shouldReceive('build->create')
            ->andReturn(true);

        // Mock Tenant Seeder Job Dispatch
        Queue::fake();

        // Dispatch the job
        $job = new RunTenantConfigJob($data);
        $job->handle();

        // Assertions
        $this->assertDatabaseHas('tenants', ['business_name' => 'Test Business']);
        $this->assertDatabaseHas('users', ['email' => 'john.doe@example.com']);
        $this->assertDatabaseHas('business_branches', ['branch_name' => 'Main Branch']);

//        Queue::assertPushed(\App\Jobs\RunTenantSeederJob::class);
    }
}
