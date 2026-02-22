<?php

namespace App\Console\Commands;

use App\Http\Services\Api\BaseSalaryService;
use App\Http\Services\Api\PayrollService;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Stancl\Tenancy\Exceptions\TenantCouldNotBeIdentifiedById;

class GeneratePayrollAccrual extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'payroll:generate:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate payroll accrual on the base salary calculation day';

    /**
     * @return void
     * @throws TenantCouldNotBeIdentifiedById
     */
    public function handle(): void
    {
        $now = Carbon::now();

        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            $this->info("No tenants found.");
            return;
        }

        foreach ($tenants as $tenant) {
            tenancy()->initialize($tenant);

            $this->info("Processing tenant: {$tenant->id}");

            $baseSalaries = BaseSalaryService::build()->get();

            if ($baseSalaries->isEmpty()) {
                $this->info("No base salary records found for tenant: {$tenant->id}");
            } else {
                foreach ($baseSalaries as $salary) {
                    $this->createAccrual($salary, $salary->base_salary);
                }
            }

            tenancy()->end();
        }
    }

    protected function createAccrual($salary, $baseSalary)
    {
        PayrollService::build()->create([
            'amount' => $baseSalary,
            'description' => 'Salary',
            'employee_id' => $salary->employee_id,
        ]);
    }
}
