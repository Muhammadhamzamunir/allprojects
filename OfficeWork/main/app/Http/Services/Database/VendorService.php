<?php

namespace App\Http\Services\Database;

use App\Http\Services\Api\ClientService;
use App\Models\Admin\Customer;
use App\Models\Admin\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class VendorService
{
    public static int $COUNT = 10;

    /**
     * @return Vendor
     */
    public static function build(): Vendor
    {
        return new Vendor();
    }


    /**
     * @return VendorService
     */
    public static function query(): VendorService
    {
        return new self();
    }

    /**
     * @param $request
     * @return mixed
     */
    public static function get($data): mixed
    {
        $build = Vendor::query()->with([
            'client.business'
        ]);

        $build->when(!empty(data_get($data, 'query')), function ($query) use ($data) {
            $searchTerm = data_get($data, 'query');
            $query->where('first_name', 'like', '%'.$searchTerm.'%')
                ->orWhere('last_name', 'like', '%'.$searchTerm.'%')
                ->orWhereRaw("CONCAT(first_name, ' ', last_name) LIKE ?", ['%'.$searchTerm.'%'])
                ->orWhere('email', 'like', '%'.$searchTerm.'%')
                ->orWhere('business_name', 'like', '%'.$searchTerm.'%')
                ->orWhere('phone', 'like', '%'.$searchTerm.'%')
                ->orWhere('type', 'like', '%'.$searchTerm.'%')
                ->orWhere('address', 'like', '%'.$searchTerm.'%')
                ->orWhere('country', 'like', '%'.$searchTerm.'%')
                ->orWhere('city', 'like', '%'.$searchTerm.'%')
                ->orWhere('state', 'like', '%'.$searchTerm.'%')
                ->orWhere('post_code', 'like', '%'.$searchTerm.'%');

        })->latest();

        $count = (int) data_get($data, 'count');
        $type = data_get($data, 'paginate_type') ?? 'page';

        if ($type === 'cursor') {
            return $build->cursorPaginate($count);
        } else if ($type === 'none') {
            return $build->get();
        }

        return $build->paginate($count);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public static function store(Request $request): mixed
    {
       $vendor = Vendor::create($request->merge([
           'allow_net_payments' => $request->has('allow_net_payments'),
           'representative_receive_text' => $request->has('representative_receive_text')
       ])->all());

        ClientService::build()->create([
            'type'             => 'supplier',
            'clientable_id'    => $vendor->id,
            'clientable_type'  => $vendor->getMorphClass(),
            'client_business_id' => null,
        ]);

       return $vendor->refresh();
    }

    /**
     * @param Request $request
     * @param $vendor
     * @return mixed
     */
    public static function update(Request $request, $vendor): mixed
    {
        $vendor->update($request->merge([
            'allow_net_payments' => $request->has('allow_net_payments'),
            'representative_receive_text' => $request->has('representative_receive_text')
        ])->all());
        return $vendor->refresh();
    }

    /**
     * @param Vendor $vendor
     * @return bool
     */
    public static function destroy(Vendor $vendor): bool
    {
        $vendor->delete();
        return true;
    }
}
