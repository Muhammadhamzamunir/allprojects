<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\BusinessResource;
use App\Http\Resources\Api\PaymentMethodResource;
use App\Http\Resources\Api\TaxResource;
use App\Http\Resources\Api\UserResource;
use App\Http\Services\Api\PaymentMethodService;
use App\Http\Services\Api\TaxService;
use App\Http\Services\Database\BusinessBranchService;
use App\Http\Services\Database\BusinessSettingService;
use App\Models\Api\PackagePrice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Cashier\Cashier;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Stevebauman\Location\Facades\Location;

class AppController extends Controller
{

    /**
     * @return JsonResponse
     */
    public function app(): JsonResponse
    {
        $user = Auth::user()->load('roles');
        $business_settings = BusinessSettingService::query()->first();

        return response()->json([
            'user' => UserResource::make($user),
            'business' => BusinessResource::make(tenant()->business),
            'business_setting' => $business_settings,
            'current_branch' => $user->selectedBranch,
            'register' => $user->selectedRegister,
            'is_locked' => $user->is_locked,
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function postApp(Request $request): JsonResponse
    {
        $ip = $request->ip();
        $position = Location::get($ip);

        $price = tenant()->subscriptions()->active()->get()->last();
        $packageFeatures = ["tasks", "widgets"];
        if(!is_null($price)){
            $packageFeatures = PackagePrice::where('stripe_price_id', $price->stripe_price)
                ->first()
                ->package
                ->features()
                ->pluck('name')
                ->values();
        }
        return response()->json([
            'access' => [
                'country' => $position->countryName ?? 'Unknown',
                'countryCode' => $position->countryCode ?? 'Unknown',
            ],
            'business_branches' => Auth::user()->business_branch_users->load('transactionRegisters'),
            'roles' => Role::with('permissions')->get(),
            'taxes' => TaxResource::collection(TaxService::get($request)),
            'payment_methods' => PaymentMethodResource::collection(PaymentMethodService::query()->get()),
            'permissions' =>  Permission::all(),
            'timezones' => \DateTimeZone::listIdentifiers(),
            'stripe' => Cashier::findBillable(tenant()->stripe_id),
            'subscription' => $price,
            'features' => $packageFeatures
        ]);
    }
}
