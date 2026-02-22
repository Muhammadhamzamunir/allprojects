<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Services\Api\AuthService;
use App\Models\Admin\User;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class LockScreenController extends Controller
{
    use ThrottlesLogins;

    /**
     * @param Request $request
     * @param User $user
     * @return JsonResponse
     */
    public function lockScreen(Request $request, User $user): JsonResponse
    {
        if($user->id !==  Auth::id()){
            return response()->json(['error' => 'User not found'], 401);
        }

        $user->update(['is_locked' => true]);

        return response()->json(['message' => 'Screen locked', 'is_locked' => $user->is_locked]);
    }

    // Unlock the screen

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function unlockScreen(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'email' => 'required_without:pin|nullable|email|exists:users,email',
            'pin' => 'required_without:email|nullable',
        ]);

        if (!$user) {
            return new JsonResponse(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        if (isset($request->pin) && ($request->pin !== $user->pin)) {
            return response()->json(['message' => 'Incorrect Pin Code', 'errors'=> [ 'pin' => 'Incorrect Pin Code']], 403);
        }

        $user->update(['is_locked' => false]);

        $user->tokens()->delete();

        $user->refreshTokens()->delete();

        $accessToken = AuthService::query()->generateAccessToken($user);
        $refreshToken = AuthService::query()->generateRefreshToken($user, $request->input('remember_me', false));

        $currentBusinessBranch = $user->business_branch_users()->first();

        $register =  $currentBusinessBranch->transactionRegisters->first();

        return new JsonResponse([
            'message' => 'Screen Unlocked.',
            'is_locked' => (int)$user->is_locked,
            'data' => [
                'user' => $user,
                'business_branch' => $currentBusinessBranch,
                'register' =>  $register,
                'access_token' =>  $accessToken,
                'refresh_token' => $refreshToken,
            ],
        ], 201);
    }
}
