<?php

namespace App\Http\Services\Database\business_portal;

use App\Models\Admin\Category;
use App\Models\Admin\User;
use App\Models\BusinessPortal\Admin;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AdminService
{
    /**
     * @return Admin
     */
    public static function query(): Admin
    {
        return new Admin();
    }

    /**
     * @return AdminService
     */
    public static function build(): AdminService
    {
        return new self();
    }

    /**
     * @param $id
     * @return mixed
     */
    public function getAdminById($id): mixed
    {
        return $this->query()->findOrFail($id);
    }

    public function getAllAdmins(){
        return $this->query()->get()->where(function ($admin){
            return !($admin->hasAnyRole(['super admin']));
        });
    }
    /**
     * @param $request
     * @return mixed
     */
    public function store($request): mixed
   {
        DB::transaction(function () use ($request, &$admin){
            $admin = Admin::updateOrCreate(['id' => $request->user_id], $request->all());
            $role = Role::where('name', $request->role)->first();
            $admin->assignRole($role);
        });
        return $admin;
   }
}
