<?php

namespace App\Console\Commands;

use App\Http\Services\Api\ClientService;
use App\Models\Admin\BusinessBranch;
use App\Models\Admin\User;
use App\Models\Tenant;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class CreateTestUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:create-test
                            {tenant_id? : The tenant ID (optional, will prompt if not provided)}
                            {--first_name= : User first name}
                            {--last_name= : User last name}
                            {--email= : User email}
                            {--password= : User password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a test user with all necessary relationships (role, client, branch) like the RegisterUser process';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        try {
            // Check if we're already in a tenant context
            $tenant = tenant();
            $needsToEndTenancy = false;
            
            // If not in tenant context, initialize one
            if (!$tenant) {
                $tenantId = $this->argument('tenant_id');
                
                // If no tenant ID provided, show list and ask
                if (!$tenantId) {
                    $tenants = Tenant::select('id', 'business_name', 'email')->get();
                    
                    if ($tenants->isEmpty()) {
                        $this->error('No tenants found in the database.');
                        return 1;
                    }
                    
                    $this->table(['ID', 'Business Name', 'Email'], $tenants->map(function ($t) {
                        return [$t->id, $t->business_name, $t->email];
                    })->toArray());
                    
                    $tenantId = $this->ask('Enter the tenant ID');
                }
                
                // Find and initialize tenant 6c95faa1-9002-4ea6-88db-9201a356336c
                $tenant = Tenant::find($tenantId);
                
                if (!$tenant) {
                    $this->error("Tenant not found with ID: {$tenantId}");
                    return 1;
                }
                
                tenancy()->initialize($tenant);
                $needsToEndTenancy = true;
            }
            
            $this->info("Creating user for tenant: {$tenant->business_name}");
            
            // Get user details - only ask for essentials
            $firstName = $this->option('first_name') ?: $this->ask('First name', 'Test');
            $lastName = $this->option('last_name') ?: $this->ask('Last name', 'User');
            $email = $this->option('email') ?: $this->ask('Email', 'test@yahoo.com');
            $password = $this->option('password') ?: $this->secret('Password (leave blank for "Pa$$w0rd!")') ?: 'Pa$$w0rd!';
            
            // Get first role from roles table
            $role = Role::first();
            
            if (!$role) {
                $this->error('No roles found in the database. Please create roles first.');
                if ($needsToEndTenancy) {
                    tenancy()->end();
                }
                return 1;
            }
            
            // Check if user already exists
            if (User::where('email', $email)->exists()) {
                $this->error("User with email {$email} already exists in this tenant.");
                return 1;
            }
            
            // Create user
            $user = User::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'joining_date' => now()->toDateString(),
                'password' => $password,
                'pin' => rand(1000, 9999),
                'is_active' => true,
            ]);
            
            $this->info("✓ User created with ID: {$user->id}");
            
            // Assign role
            $user->assignRole($role);
            $this->info("✓ Role '{$role->name}' assigned to user");
            
            // Create client record
            ClientService::build()->create([
                'type' => 'employee',
                'clientable_id' => $user->id,
                'clientable_type' => $user->getMorphClass(),
                'client_business_id' => null,
            ]);
            $this->info("✓ Client record created");
            
            // Attach to current branch
            $currentBranchId = branch() ? branch()->id : null;
            
            if ($currentBranchId) {
                $branch = BusinessBranch::find($currentBranchId);
                if ($branch) {
                    $user->business_branch_users()->attach($branch->id);
                    $this->info("✓ User attached to current branch: {$branch->name}");
                }
            } else {
                // If no current branch, use first available branch
                $branch = BusinessBranch::first();
                if ($branch) {
                    $user->business_branch_users()->attach($branch->id);
                    $this->info("✓ User attached to branch: {$branch->name}");
                } else {
                    $this->warn('No business branches found. User created but not attached to any branch.');
                }
            }
            
            // Display summary
            $this->newLine();
            $this->info('═══════════════════════════════════════════════════');
            $this->info('         Test User Created Successfully!          ');
            $this->info('═══════════════════════════════════════════════════');
            $this->table(
                ['Field', 'Value'],
                [
                    ['Tenant', $tenant->business_name],
                    ['User ID', $user->id],
                    ['Name', $user->full_name],
                    ['Email', $user->email],
                    ['Password', '••••••••'],
                    ['PIN', $user->pin],
                    ['Role', $role->name],
                    ['Active', $user->is_active ? 'Yes' : 'No'],
                ]
            );
            
            $this->newLine();
            $this->info('You can now login with:');
            $this->line("  Email: {$email}");
            $this->line("  Password: {$password}");
            $this->line("  PIN: {$user->pin}");
            
            // End tenancy if we initialized it
            if ($needsToEndTenancy) {
                tenancy()->end();
            }
            
            return 0;
            
        } catch (\Exception $e) {
            $this->error("Error creating test user: {$e->getMessage()}");
            $this->line($e->getTraceAsString());
            
            // End tenancy on error if we initialized it
            if (isset($needsToEndTenancy) && $needsToEndTenancy && tenancy()->initialized) {
                tenancy()->end();
            }
            
            return 1;
        }
    }
}

