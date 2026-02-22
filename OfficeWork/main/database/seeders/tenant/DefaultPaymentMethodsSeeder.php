<?php

namespace Database\Seeders\tenant;

use App\Http\Services\Api\PaymentMethodService;
use App\Http\Services\Database\BusinessBranchService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class DefaultPaymentMethodsSeeder extends Seeder
{

    /**
     * @return void
     */
    public function run(): void
    {
        Log::info("Database\Seeders\\tenant\DefaultPaymentMethodsSeeder .................. RUNNING");

        $paymentMethods = [
            'cash',
        ];

        foreach ($paymentMethods as $paymentMethod) {
            PaymentMethodService::build()->create([
                'name' => $paymentMethod,
            ]);
        }

        Log::info("Database\Seeders\\tenant\DefaultPaymentMethodsSeeder .................. DONE");
    }
}
