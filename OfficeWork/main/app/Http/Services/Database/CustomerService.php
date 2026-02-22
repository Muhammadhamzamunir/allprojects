<?php

namespace App\Http\Services\Database;

use App\Http\Services\Api\CustomerBusinessService;
use App\Models\Admin\Customer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use ZipStream\Test\DataDescriptorTest;

class CustomerService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Customer::query();
    }

    public static function query(): Customer
    {
        return new Customer();
    }

    /**
     * @return mixed
     */
    public static function get($request): mixed
    {
        $build = self::query()->with([
            'business',
            'leads',
            'leads.status.status_group',
            'balances',
            'leads.employee',
            'leads.customer',
        ]);

        $build->when($request->filled('query'), function($query) use ($request) {
            $searchTerm = $request->input('query');
            $query->where(function($q) use ($searchTerm) {
                $q->where('uid', 'like', '%'.$searchTerm.'%')
                    ->orWhere('first_name', 'like', '%'.$searchTerm.'%')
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
            });
        })->when(!empty(json_decode($request->input('date_range'))), function($query) use ($request) {
            $dateRange = json_decode($request->get('date_range'), true);
            if (count($dateRange) == 2) {
                $query->whereBetween('created_at', $dateRange);
            }
        })->when($request->filled('filters'), function($query) use ($request) {
            $filters = json_decode($request->get('filters'), true);
            foreach ($filters as $filter) {
                if(!empty($filter['selected'])){
                    $query->whereIn($filter['id'], $filter['selected']);
                }
            }
        })->with(['leads.status.status_group'])->latest();

        $count = (int) $request->input('count', self::$COUNT);

        $type = $request->input('paginate_type', 'page');

        if ($type === 'cursor') {
            return $build->cursorPaginate($count);
        }

        return $build->paginate($count);
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function() use (&$customer, $data)  {
            $customer = self::query()->create($data);
            self::handleBusiness($customer, $data['business_name'] ?? '');
        });
        return $customer->refresh();
    }
    /**
     * @param $data
     * @param $customer
     * @return mixed
     */
    public static function update($data, $customer): mixed
    {
        DB::transaction(function() use ($customer, $data)  {
            $customer->update($data);
            self::handleBusiness($customer, $data['business_name'] ?? '');
        });
        return $customer->refresh();
    }


    /**
     * @param $request
     * @param $customer
     * @return void
     */
    public function updateCustomer($request, $customer): void
    {
        $customer->update($request->merge([
            'receive_texts' => $request->has('receive_texts'),
            'store_credits' => $request->has('store_credits'),
        ])->all());
    }

    /**
     * @param $customer
     * @return void
     */
    public function deleteCustomer($customer): void
    {
        $customer->delete();
    }

    /**
     * @param $customer
     * @param string $businessName
     * @return void
     */
    protected static function handleBusiness($customer, string $businessName): void
    {
        $business = CustomerBusinessService::build()->createOrFirst(['name' => $businessName], ['name' => $businessName]);
        $customer->update([
            'customer_business_id' => $business->id,
        ]);
    }
}
