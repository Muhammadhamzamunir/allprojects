<?php

namespace App\Http\Services\Database;

use App\Models\Admin\EmployeeShift;
use App\Models\Admin\TransactionRegister;
use App\Models\Admin\TransactionRegisterHistory;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EmployeeShiftService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return EmployeeShift::query();
    }

    /**
     * @return EmployeeShiftService
     */
    public static function query(): EmployeeShiftService
    {
        return new self();
    }

    /**
     * @param $branch_id
     * @return Builder[]|Collection
     */
    public function get($branch_id=null): Collection|array
    {
        $query = $this->build();
        $employees = UserService::build()->getCurrentBusinessBranchUsers();

        return $query->get();
    }

    public function getTodayEmploymentShift($user = null)
    {
        if (is_null($user)){
            $user = app('user');
        }
        return $user->user_employment_shifts?->filter(function ($employee_shift) {
            return Carbon::parse($employee_shift->checkin_time)->isSameDay(Carbon::today());
        })->first();
    }

    /**
     * @param $request
     * @return mixed
     */
    public function updateOrCreate($request): mixed
    {
        $employee_shift = $this->getTodayEmploymentShift();

        DB::transaction(function() use ($request, $employee_shift, &$shift)  {
            $shift = $this->build()->updateOrCreate([ 'id' => $employee_shift?->id],[
                'status' =>  isset($employee_shift) && $employee_shift->status == 'IN' ? 'OUT' : 'IN',
                'checkin_time' =>  isset($employee_shift) && $employee_shift->status == 'IN' ? $employee_shift->checkin_time : Carbon::now(),
                'checkout_time' =>  isset($employee_shift) && $employee_shift->status == 'IN' ? Carbon::now() : null,
                'user_id' =>  auth()->user()->id,
            ]);
        });
        return $shift->refresh();
    }
}
