<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\StoreCustomerRequest;
use App\Http\Requests\Api\Customer\UpdateCustomerRequest;
use App\Http\Resources\Api\CustomerResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Http\Services\Database\CustomerService;
use App\Models\Admin\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CustomerController extends Controller
{

    /**
     * @param Request $request
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $customers = CustomerService::get($request);
        $preferences =  UserTablePreferenceService::get('customers');
        return CustomerResource::collection($customers)->additional([
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param Customer $customer
     * @return CustomerResource
     */
    public function show(Customer $customer): CustomerResource
    {
        return CustomerResource::make($customer);
    }

    /**
     * @param StoreCustomerRequest $request
     * @return CustomerResource
     */
    public function store(StoreCustomerRequest $request): CustomerResource
    {
        $data = array_merge($request->validated());
        $customer = CustomerService::create($data);
        return CustomerResource::make($customer);
    }

    /**
     * @param UpdateCustomerRequest $request
     * @param Customer $customer
     * @return CustomerResource
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): CustomerResource
    {
        $data = array_merge($request->validated());
        $customer = CustomerService::update($data, $customer);
        return CustomerResource::make($customer);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
