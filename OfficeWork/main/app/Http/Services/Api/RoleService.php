<?php

namespace App\Http\Services\Api;

use App\Models\Admin\Checklist;
use App\Models\Admin\ChecklistGroup;
use App\Models\Admin\ChecklistHeader;
use App\Models\Api\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Role::query();
    }

    /**
     * @return Collection|array
     */
    public static function get(): Collection|array
    {
        return self::build()->with('permissions')->get();
    }


    /**
     * @param $request
     * @return Model|Builder
     */
    public static function create($request): Model|Builder
    {
        $roleName = $request->input('name');
        $guardName = 'web';
        $role = Role::create(['name' => $roleName, 'guard_name' => $guardName]);
        $role->update(['name' => $request->input('name')]);
        $permissions = collect($request->input('permissions'))->pluck('name')
            ->map(function ($name) {
                return Str::slug($name, '-');
            })
            ->toArray();
        $role->syncPermissions($permissions);
        return $role;
    }


    /**
     * @param $request
     * @param $id
     * @return Builder|Builder[]|Collection|Model|null
     */
    public static function update($request, $id): Model|Collection|Builder|array|null
    {
        $role = self::build()->find($request->input('id'));
        $role->update(['name' => $request->input('name')]);
        $permissions = collect($request->input('permissions'))->pluck('name')
            ->map(function ($name) {
                return Str::slug($name, '-');
            })
            ->toArray();
        $role->syncPermissions($permissions);
        return $role;
    }
}
