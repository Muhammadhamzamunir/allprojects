<?php

namespace App\Http\Services\Api;

use App\Http\Requests\Api\User\UpdateUserRequest;
use App\Models\Admin\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ProfileService
{
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return User::query();
    }


    public static function get()
    {

    }



    public static function update(Request $request, $user ): mixed
    {
        return DB::transaction(function () use ($request, $user) {
            $user = UserService::update($request, $user);
            $errors = [];
            if ($request->has('userPassword')) {
                $currentPassword = $request->input('userPassword.current_password');
                if (!Hash::check($currentPassword, $user->password)) {
                    $errors['current_password'] = ['Current password is incorrect'];
                }

                if (!empty($errors)) {
                    return response()->json(['errors' => $errors], 422);
                }

                $newPassword = $request->input('userPassword.password');
                $user->password = $newPassword;
                $user->save();


            } elseif ($request->has('userPin')) {
                $currentPin = $request->input('userPin.current_pin');
                if ($user->pin !== $currentPin) {
                    $errors['current_pin'] = ['Current PIN is incorrect'];
                }

                if (!empty($errors)) {
                    return response()->json(['errors' => $errors], 422);
                }

                $newPin = $request->input('userPin.pin');
                $user->pin = $newPin;
                $user->save();


            }

          return $user->load('roles');
        });
    }
}
