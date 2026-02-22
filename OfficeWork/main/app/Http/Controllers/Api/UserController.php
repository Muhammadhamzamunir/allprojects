<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\StoreUserRequest;
use App\Http\Requests\Api\User\UpdateUserRequest;
use App\Http\Resources\Api\ExpenseResource;
use App\Http\Resources\Api\PayrollResource;
use App\Http\Resources\Api\UserResource;
use App\Http\Resources\Api\UserTablePreferenceResource;
use App\Http\Services\Api\PayrollService;
use App\Http\Services\Api\UserService;
use App\Http\Services\Api\UserTablePreferenceService;
use App\Models\Admin\Customer;
use App\Models\Admin\User;
use App\Models\Admin\Vendor;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Stripe\Service\TestHelpers\CustomerService;

class UserController extends Controller
{


    /**
     * @return AnonymousResourceCollection
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $users = UserService::get($request);
        return UserResource::collection($users);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function payrolls(Request $request): JsonResponse
    {
        $payrolls = PayrollService::getAllEmployeesPayroll($request);
        $preferences =  UserTablePreferenceService::get('payrolls');
        return response()->json([
            'data'        => $payrolls['data'],
            'meta'        => $payrolls['meta'],
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function userPayroll(Request $request, User $user): JsonResponse
    {
        $payrolls = PayrollService::getEmployeePayroll($request, $user);
        $preferences =  UserTablePreferenceService::get('payrolls');
        return response()->json([
            'data' => $payrolls,
            'preferences' => is_null($preferences) ? [] : UserTablePreferenceResource::make($preferences),
        ]);
    }

    /**
     * @return Collection
     */
    public function clients(): Collection
    {
        $users = User::all();
        $customers = Customer::all();
        $vendors = Vendor::all();

        $mergedCollection = $users->merge($customers)->merge($vendors);

        return $mergedCollection->map(function ($item) {
            $item->namespace = get_class($item);
            return $item;
        });
    }

    /**
     * @param StoreUserRequest $request
     * @return UserResource
     */
    public function store(StoreUserRequest $request): UserResource
    {
        $user = UserService::create($request);
        return UserResource::make($user);
    }


    /**
     * @param Request $request
     * @param User $user
     * @return UserResource
     */
    public function show(Request $request, User $user): UserResource
    {
        $with = json_decode($request->input('with'));
        $user = $user->load($with);
        return UserResource::make($user);
    }


    /**
     * @param UpdateUserRequest $request
     * @param User $user
     * @return UserResource
     */
    public function update(UpdateUserRequest $request, User $user): UserResource
    {
        $updated_user = UserService::update($request, $user);
        return UserResource::make($updated_user);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id): \Illuminate\Http\Response
    {
        return UserService::destroy($id);
    }
}
