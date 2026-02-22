<?php

namespace App\Http\Services\Database;

use App\Jobs\CreateBranchInventory;
use App\Models\Admin\Business;
use App\Models\Admin\BusinessBranch;
use App\Models\Admin\WorkOrder;
use Dflydev\DotAccessData\Data;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class BusinessBranchService
{

    /**
     * @return BusinessBranch|Business
     */
    public static function query(): BusinessBranch|Business
    {
        return new BusinessBranch();
    }

    /**
     * @return BusinessBranchService
     */
    public static function build(): BusinessBranchService
    {
        return new self();
    }

    /**
     * @return mixed
     */
    public static function get(): mixed
    {
        return self::query()->with(['transactionRegisters'])->orderBy('created_at', 'desc')->get();
    }

    /**
     * @return null
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getCurrentBusinessBranches($branch = null){
        if(is_null(request()->branch)){
           return null;
        }

        return $this->query()->get();
    }

    public function getMainBusinessBranch()
    {
        return $this->query()->where('main', '=', true)->first();
    }

    public function getBranchName($id){
        return $this->query()->where('id', '=',$id)->first()->branch_name;
    }

    /**
     * @return mixed
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public function getCurrentBusinessUsers(): mixed
    {
        return app('branch')->users;
    }

    public function getUserByRole($role){
        $roleToCheck = $role ?? null;
        $filteredUser = app('branch')->users->filter(function ($user) use ($roleToCheck) {
            $userRole = $user->roles->pluck('name')->first();
            return $roleToCheck ? $userRole == $roleToCheck : true;
        })->first();

        if(is_null($filteredUser)) {
            return app('branch')->users->filter(function ($user) {
                return $user->roles->pluck('name')->first() == 'business owner';
            })->first();
        }

    }

    /**
     * @param $request
     * @return mixed
     */
    public function createBusinessBranch($request): mixed
    {
        DB::transaction(function() use ($request, &$business_branch)  {
            $business_branch = BusinessBranch::updateOrCreate(['id' => $request->location_id], (array) $request);
        });
        if ($business_branch->isDirty('branch_name')) {
            request()->session()->regenerate();
        }
        return $business_branch->refresh();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function create($data): mixed
    {
        DB::transaction(function() use ($data, &$business_branch)  {
            $business_branch = BusinessBranch::create($data);
            auth()->user()->business_branch_users()->attach($business_branch);
            CreateBranchInventory::dispatch($business_branch);
        });
        return $business_branch->refresh();
    }

    /**
     * @param $data
     * @return mixed
     */
    public static function update($data, $business_branch): mixed
    {
        DB::transaction(function() use ($data, $business_branch)  {
            $business_branch->update($data);
        });
        return $business_branch->refresh();
    }

    /**
     * @param $id
     * @return void
     */
    public function deleteBusiness($id): void
    {
        DB::transaction( function () use ($id){
            $this->query()->find($id)->delete();
        });
    }
}
