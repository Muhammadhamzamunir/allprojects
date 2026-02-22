<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Discount;
use App\Models\Admin\EmployeeShift;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DiscountService
{

    /**
     * @return Discount
     */
    public static function build(): Discount
    {
        return new Discount;
    }

    /**
     * @return DiscountService
     */
    public static function query(): DiscountService
    {
        return new self();
    }

    public function getInventoryDiscount($type=null, $active=false)
    {
       $query = $this->build()->when($active, function ($query){
            $query->where('active', '=',true);
           });
       return $query->get();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function updateOrCreate($request): mixed
    {
        DB::transaction(function() use ($request, &$discount)  {
            $discount = $this->build()->updateOrCreate([ 'id' => $request->discount_id],[
                'name' => $request->name,
                'active' => $request->has('active'),
                'default' => $request->has('default'),
                'type' => $request->type,
                'amount' => $request->amount,
                'discount_type' => $request->discount_type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date
            ]);
        });
        return $discount->refresh();
    }
}
