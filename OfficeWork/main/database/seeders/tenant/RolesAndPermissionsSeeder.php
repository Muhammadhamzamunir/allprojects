<?php

namespace Database\Seeders\tenant;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Log::info("Database\Seeders\\tenant\RolesAndPermissionsSeeder .................. RUNNING");

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            ['name' => 'make-payments-against-balance', 'group_name' => 'general'],

            ['name' => 'create-tasks', 'group_name' => 'tasks'],
            ['name' => 'edit-tasks', 'group_name' => 'tasks'],
            ['name' => 'delete-tasks', 'group_name' => 'tasks'],
            ['name' => 'assign-tasks', 'group_name' => 'tasks'],

            ['name' => 'create-leads', 'group_name' => 'leads'],
            ['name' => 'edit-leads', 'group_name' => 'leads'],

            ['name' => 'create-customers', 'group_name' => 'customers'],
            ['name' => 'edit-customers', 'group_name' => 'customers'],

            ['name' => 'cancel-work-orders', 'group_name' => 'work-orders'],
            ['name' => 'archive-work-orders', 'group_name' => 'work-orders'],
            ['name' => 'add-new-or-misc-inventory-item', 'group_name' => 'work-orders'],

            ['name' => 'add-new-or-misc-service', 'group_name' => 'work-orders'],
            ['name' => 'edit-closed-work-orders', 'group_name' => 'work-orders'],

            ['name' => 'create-sales', 'group_name' => 'sales'],
            ['name' => 'edit-sales', 'group_name' => 'sales'],
            ['name' => 'sales-refund', 'group_name' => 'sales'],

            ['name' => 'allow-refunds', 'group_name' => 'payments'],
            ['name' => 'allow-on-account-payments', 'group_name' => 'payments'],

            ['name' => 'open-register', 'group_name' => 'register'],
            ['name' => 'payin-register', 'group_name' => 'register'],
            ['name' => 'payout-register', 'group_name' => 'register'],
            ['name' => 'close-register', 'group_name' => 'register'],
            ['name' => 'view-history', 'group_name' => 'register'],

            ['name' => 'create-inventory', 'group_name' => 'inventory'],
            ['name' => 'edit-inventory', 'group_name' => 'inventory'],
            ['name' => 'allow-discount', 'group_name' => 'inventory'],
            ['name' => 'allow-tax', 'group_name' => 'inventory'],
            ['name' => 'view-stock', 'group_name' => 'inventory'],
            ['name' => 'enable-serial-tracking', 'group_name' => 'inventory'],
            ['name' => 'import-inventory', 'group_name' => 'inventory'],
            ['name' => 'set-cost', 'group_name' => 'inventory'],
            ['name' => 'set-pricing', 'group_name' => 'inventory'],
            ['name' => 'set-quantity', 'group_name' => 'inventory'],

            ['name' => 'create-inventory-categories', 'group_name' => 'inventory-categories'],
            ['name' => 'edit-inventory-categories', 'group_name' => 'inventory-categories'],

            ['name' => 'create-inventory-brands', 'group_name' => 'inventory-brands'],
            ['name' => 'edit-inventory-brands', 'group_name' => 'inventory-brands'],

            ['name' => 'create-vendors', 'group_name' => 'vendors'],
            ['name' => 'edit-vendors', 'group_name' => 'vendors'],

            ['name' => 'create-purchase-orders', 'group_name' => 'purchase-orders'],
            ['name' => 'edit-purchase-orders', 'group_name' => 'purchase-orders'],

            ['name' => 'create-special-orders', 'group_name' => 'special-orders'],

            ['name' => 'create-schedule-work-order', 'group_name' => 'schedule-work-order'],
            ['name' => 'edit-schedule-work-order', 'group_name' => 'schedule-work-order'],

            ['name' => 'run-reports', 'group_name' => 'reports'],

            ['name' => 'create-employees', 'group_name' => 'employees'],
            ['name' => 'edit-employees', 'group_name' => 'employees'],
            ['name' => 'set-employee-payroll', 'group_name' => 'employees'],
            ['name' => 'assign-employee', 'group_name' => 'employees'],

            ['name' => 'create-employee-schedules', 'group_name' => 'employee-schedules'],
            ['name' => 'edit-employee-schedules', 'group_name' => 'employee-schedules'],

            ['name' => 'create-roles', 'group_name' => 'roles-permissions'],
            ['name' => 'edit-roles', 'group_name' => 'roles-permissions'],

            ['name' => 'create-payroll-and-commissions', 'group_name' => 'payroll-and-commissions'],
            ['name' => 'edit-payroll-and-commissions', 'group_name' => 'payroll-and-commissions'],

            ['name' => 'create-discounts', 'group_name' => 'discounts'],
            ['name' => 'edit-discounts', 'group_name' => 'discounts'],
            ['name' => 'give-discount', 'group_name' => 'discounts'],

            ['name' => 'create-taxes', 'group_name' => 'taxes'],
            ['name' => 'edit-taxes', 'group_name' => 'taxes'],
            ['name' => 'change-tax-class', 'group_name' => 'taxes'],

            ['name' => 'create-checklists', 'group_name' => 'checklists'],
            ['name' => 'edit-checklists', 'group_name' => 'checklists'],

            ['name' => 'create-status-groups', 'group_name' => 'statuses'],
            ['name' => 'create-statuses', 'group_name' => 'statuses'],
            ['name' => 'edit-statuses', 'group_name' => 'statuses'],

            ['name' => 'create-catalog-items', 'group_name' => 'resource-catalog'],
            ['name' => 'edit-catalog-items', 'group_name' => 'resource-catalog'],

            ['name' => 'create-feedback', 'group_name' => 'feedback'],
            ['name' => 'edit-feedback', 'group_name' => 'feedback'],
        ];

        foreach ($permissions as $permission) {
            Permission::create([
                'name' => $permission['name'],
                'group_name' => $permission['group_name'],
                'guard_name' => 'web'
            ]);
        }

        $permissions = collect($permissions)->pluck('name')->toArray();

        $roles = [
            'business owner',
            'store manager',
            'sale person',
            'technician'
        ];

        foreach ($roles as $role) {
            $role = Role::create(['name' => $role]);
            $role->syncPermissions($permissions);
        }

        Log::info("Database\Seeders\\tenant\RolesAndPermissionsSeeder .................. DONE");
    }
}
