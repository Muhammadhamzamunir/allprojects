<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Business;
use App\Models\Admin\CheckOut;
use App\Models\Admin\FaultItem;
use App\Models\Admin\Note;
use App\Models\Admin\WorkRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class CheckoutService
{
    /**
     * @return CheckOut
     */
    public static function query(): CheckOut
    {
        return new CheckOut();
    }

    /**
     * @return CheckoutService
     */
    public static function build(): CheckoutService
    {
        return new self();
    }

    /**
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function get(): mixed
    {
        return $this->query()->where([
            ['business_branch_id', (isset(request()->business_branch_id) ? request()->business_branch_id: session()->get('business_branch')->id)],
            ['status', '!=', 'draft'],
        ])->orderBy('updated_at', 'desc')->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function updateOrCreate($request): mixed
    {
        DB::transaction(function() use (&$checkout, $request)  {
            $checkout = CheckOut::updateOrCreate(['id' => $request->checkout_id],[
                'status' => $request->delivery_status,
                'delivery' => $request->delivery,
                'courier_type' => $request->courier_type,
                'secondary_address' => $request->secondary_address,
                'business_branch_id' => ($request->business_branch_id ?? session()->get('business_branch')->id),
            ]);
        });
        return  $checkout->refresh();
    }

    public function adjustmentOnCheckout(){

    }
}
