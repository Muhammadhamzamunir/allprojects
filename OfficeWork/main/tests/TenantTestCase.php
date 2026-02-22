<?php

namespace Tests;

use Tests\Helpers\TenantTestHelper;

abstract class TenantTestCase extends TestCase
{
    protected static ?string $resolvedTenantId = null;

    protected function setUp(): void
    {
        parent::setUp();

        $this->ensureTenantInitialized();
    }

    protected function ensureTenantInitialized(): void
    {
        if (tenancy()->initialized) {
            return;
        }

        if (! static::$resolvedTenantId) {
            static::$resolvedTenantId = TenantTestHelper::resolveTenantIdForTests();
        }

        TenantTestHelper::initializeTenant(static::$resolvedTenantId);
    }
}

