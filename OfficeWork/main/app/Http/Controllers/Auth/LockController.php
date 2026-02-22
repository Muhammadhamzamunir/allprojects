<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Services\Database\UserService;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LockController extends Controller
{
    use ThrottlesLogins;
    public function lock(Request $request){

        $request->session()->put('app_lock', true);

        return  response(['data' => 'Locked Successfully'], 204);
    }

    public function switchUser(Request $request, $user)
    {
        DB::transaction(function () use ($request, $user){
            if (Auth::user()->id != $user){
                Auth::login(UserService::build()->getUserById($user));
                $this->clearLoginAttempts($request);
                $request->session()->put('business_branch', Auth::user()->business_branch_users()->first());
            }

        });
        $request->session()->put('app_lock', false);
        return response()->json(['message' => 'Successfully Switched']);
    }

    public function switchUserBYPin(Request $request){
       $request->validate([
           'user_id' => 'required',
           'pin' => 'required'
       ]);
       $user = UserService::build()->getUserById($request->user_id);
       if ($user->pin != $request->pin){
           return response()->json(['error' => 'Pin Incorrect'], 401);
       }
        Auth::login($user);
        $this->clearLoginAttempts($request);
        $request->session()->put('business_branch', Auth::user()->business_branch_users()->first());
        $request->session()->put('app_lock', false);
        return response()->json(['message' => 'Successfully Switched']);
    }

    /**
     * Get the login username to be used by the controller.
     *
     * @return string
     */
    public function username()
    {
        return 'email';
    }
}
