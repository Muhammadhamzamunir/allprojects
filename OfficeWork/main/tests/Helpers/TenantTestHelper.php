<?php

namespace Tests\Helpers;

use App\Models\Tenant;
use Illuminate\Support\Collection;

class TenantTestHelper
{
    protected static bool $tenantResolved = false;
    protected static ?string $tenantId = null;

    /**
     * Ensure that the tenancy connection is initialised for tests.
     */
    public static function ensureTenantConnection(): void
    {
        if (self::$tenantResolved && tenancy()->initialized) {
            return;
        }

        if (!app()->bound('tenancy')) {
            throw new \RuntimeException('Tenancy service is not bound in the container.');
        }

        $tenantId = static::resolveTenantId();
        static::initializeTenant($tenantId);

        self::$tenantResolved = true;
        self::$tenantId = $tenantId;
    }

    /**
     * Get the tenant id selected for the current process.
     */
    public static function selectedTenantId(): ?string
    {
        return self::$tenantId;
    }

    /**
     * Resolve the tenant id using environment variables or interactive prompt.
     * Public method for use in test cases.
     */
    public static function resolveTenantIdForTests(): string
    {
        return static::resolveTenantId();
    }

    /**
     * Resolve the tenant id using environment variables or interactive prompt.
     */
    protected static function resolveTenantId(): string
    {
        $envTenantId = self::getTenantIdFromEnvironment();
        if ($envTenantId) {
            return $envTenantId;
        }

        /** @var Collection<int, Tenant> $tenants */
        $tenants = Tenant::query()
            ->select(['id', 'business_name', 'email'])
            ->orderBy('business_name')
            ->get();

        if ($tenants->isEmpty()) {
            throw new \RuntimeException('No tenants found. Unable to resolve tenant connection for tests.');
        }

        static::printTenantTable($tenants);

        $handle = fopen('php://stdin', 'r');
        if (!$handle) {
            throw new \RuntimeException('Unable to open STDIN to read the tenant id.');
        }

        try {
            while (true) {
                echo PHP_EOL . 'Enter tenant ID to use for tests: ';
                $input = fgets($handle);

                if ($input === false) {
                    throw new \RuntimeException('No tenant id provided. Aborting test execution.');
                }

                $tenantId = trim($input);

                if ($tenantId === '') {
                    echo 'Tenant id cannot be empty. Please try again.' . PHP_EOL;
                    continue;
                }

                if ($tenants->doesntContain('id', $tenantId)) {
                    echo sprintf('Tenant [%s] not found. Please enter a valid tenant id.', $tenantId) . PHP_EOL;
                    continue;
                }

                return $tenantId;
            }
        } finally {
            fclose($handle);
        }
    }

    /**
     * Output tenant information so the user can choose.
     *
     * @param Collection<int, Tenant> $tenants
     */
    protected static function printTenantTable(Collection $tenants): void
    {
        echo PHP_EOL . 'Available Tenants:' . PHP_EOL;
        echo str_repeat('-', 90) . PHP_EOL;
        echo sprintf("| %-36s | %-25s | %-22s |", 'Tenant ID', 'Business Name', 'Email') . PHP_EOL;
        echo str_repeat('-', 90) . PHP_EOL;

        foreach ($tenants as $tenant) {
            $id = (string) $tenant->getTenantKey();
            $businessName = static::truncate((string) $tenant->business_name, 25);
            $email = static::truncate((string) $tenant->email, 22);

            echo sprintf("| %-36s | %-25s | %-22s |", $id, $businessName, $email) . PHP_EOL;
        }

        echo str_repeat('-', 90) . PHP_EOL;
    }

    /**
     * Simple ASCII-safe truncation helper.
     */
    protected static function truncate(string $value, int $length): string
    {
        if (strlen($value) <= $length) {
            return $value;
        }

        return substr($value, 0, $length - 3) . '...';
    }

    /**
     * Initialise tenancy for the given tenant id.
     */
    public static function initializeTenant(string $tenantId): void
    {
        $tenant = Tenant::query()->find($tenantId);

        if (! $tenant) {
            throw new \RuntimeException(sprintf('Tenant [%s] was not found.', $tenantId));
        }

        if (tenancy()->initialized) {
            $currentTenant = tenancy()->tenant;
            if ($currentTenant && $currentTenant->getTenantKey() === $tenant->getTenantKey()) {
                self::$tenantResolved = true;
                self::$tenantId = $tenant->getTenantKey();
                return;
            }

            tenancy()->end();
        }

        tenancy()->initialize($tenant);
    }

    /**
     * Resolve tenant id from environment/config without relying solely on env().
     */
    protected static function getTenantIdFromEnvironment(): ?string
    {
        $candidates = [
            $_ENV['TEST_TENANT_ID'] ?? null,
            $_SERVER['TEST_TENANT_ID'] ?? null,
            env('TEST_TENANT_ID'),
            config('tenancy.test_tenant_id'),
            $_ENV['TENANT_TEST_ID'] ?? null,
            $_SERVER['TENANT_TEST_ID'] ?? null,
            env('TENANT_TEST_ID'),
            config('tenancy.tenant_test_id'),
            $_ENV['TENANT_ID'] ?? null,
            $_SERVER['TENANT_ID'] ?? null,
            env('TENANT_ID'),
        ];

        foreach ($candidates as $value) {
            if (!empty($value)) {
                return (string) $value;
            }
        }

        return null;
    }
}


