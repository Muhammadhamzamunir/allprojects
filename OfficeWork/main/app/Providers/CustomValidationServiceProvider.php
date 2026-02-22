<?php

namespace App\Providers;

use App\Rules\UniqueWithBranch;
use App\Rules\UniqueWithBusiness;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;

class CustomValidationServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        /** Unique with Null */
        Validator::extend('unique_with_null', function ($attribute, $value, $parameters, $validator) {
            if ($value === null || $value === '') {
                return true;
            }

            $query = DB::table($parameters[0])->where($attribute, '=', $value);

            if (isset($parameters[2])) {
                $query->where('id', '<>', $parameters[2]);
            }

            return !$query->exists();
        }, 'The :attribute has already been taken.');

        /** Unique in Current Branch */
        Validator::extend('unique_branch', function ($attribute, $value, $parameters, $validator) {
            $table = $parameters[0];
            $column = $parameters[1];
            $branchId = $parameters[2];

            $rule = new UniqueWithBranch($table, $column, $branchId);
            $fail = function ($message) use ($attribute, $validator) {
                $validator->errors()->add($attribute, $message);
            };

            $rule->validate($attribute, $value, $fail);

            return !$validator->errors()->has($attribute);
        });
    }
}
