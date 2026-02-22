<?php

namespace App\Http\Services\Database;

use App\Models\Admin\Category;
use App\Models\Admin\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class UserService
{
    /**
     * @return User
     */
    public static function query(): User
    {
        return new User();
    }

    /**
     * @return UserService
     */
    public static function build(): UserService
    {
        return new self();
    }

    /**
     * @param $id
     * @return mixed
     */
    public function getUserById($id): mixed
    {
        return $this->query()->find($id) ?? CustomerService::query()->find($id);
    }

    /**
     * @param $request
     * @return mixed
     */
    public function getEmployees($request): mixed
    {
        $branchId = app('branch')->id ?? $request->branch;  // Get the current branch ID once for efficiency

        return $this->query()
            ->whereHas('business_branch_users', function ($query) use ($branchId) {
                return $query->where('business_branch_id', $branchId);
            })
//            ->whereHas('roles', function ($query) {
//                return $query->whereIn('name', ['technician', 'sales person']);  // Adjust the role names as necessary
//            })
            ->with(['roles'])  // Load relationships
            ->get();
    }


    /**
     * @return Collection
     */
    public function getCurrentBusinessBranchUsers(): Collection
    {
        $allusers = $this->query()->whereHas('business_branch_users',  function ($business_brnach){
            return $business_brnach->where('business_branch_id', app('branch')->id);
        })->with(['business_branch_users'])->get();
        $_users = [];
        foreach ($allusers as $user) {
//            if($user->hasAnyRole(['business owner'])){
//                $_users[] = $user;
//                continue;
//            }
            if(in_array(app('branch')->id, $user->business_branch_users->pluck('id')->toArray())){
                $_users[] = $user;
            }
        }
        return collect($_users);
    }

    /**
     * @param $request
     * @return mixed
     */
    public function store($request): mixed
   {
        DB::transaction(function () use ($request, &$user){
            $user = User::updateOrCreate(['id' => $request->user_id], $request->all());
        });

        return $user;
   }
}
