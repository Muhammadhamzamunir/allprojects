<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ForgotPasswordRequest;
use App\Http\Requests\Api\Auth\ResetPasswordRequest;
use App\Http\Resources\Api\UserResource;
use App\Http\Services\Api\AuthService;
use App\Http\Services\Api\UserService;
use App\Models\Admin\User;
use App\Models\Api\PasswordReset;
use App\Models\RefreshToken;
use App\Notifications\Api\PasswordResetNotification;
use App\Traits\VerifyReCaptcha;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Stancl\Tenancy\Database\Models\Domain;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    use ThrottlesLogins, VerifyReCaptcha;


    /**
     * @param Request $request
     * @return JsonResponse|mixed|Response
     * @throws ValidationException
     */
    public function login(Request $request): mixed
    {
        $request->validate([
            'email' => 'required|string|email|email:rfc,dns|indisposable',
            'password' => 'required|string',
            'remember_me' => 'boolean',
            'time_zone' => 'nullable|string',
        ]);

//        if($request->has('recaptchaToken') && !$this->verifyCaptcha($request)){
//            return response()->json(['error' => 'reCAPTCHA validation failed'], 422);
//        }

        DB::transaction(function () use ($request, &$user, &$currentBusinessBranch, &$register, &$accessToken, &$refreshToken) {

            $throttleKey = $this->throttleKey($request);

            if (method_exists($this, 'hasTooManyLoginAttempts') && $this->hasTooManyLoginAttempts($request)) {
                $this->fireLockoutEvent($request);
                $seconds = $this->limiter()->availableIn($throttleKey);
                abort(402, 'Too many login attempts. Please try again in ' . $seconds . ' seconds.');
            }

            $user = User::where('email', $request->email)->first();

            if($user && $user->is_active === 0){
                abort(402, 'Your account is inactive');
            }

            if (! $user || ! Hash::check($request->password, $user->password)) {
                $this->incrementLoginAttempts($request);
                abort(402, 'The provided credentials are incorrect');
            }

            $this->clearLoginAttempts($request);

            $user->tokens()->delete();

            $user->refreshTokens()->delete();

            $accessToken = AuthService::query()->generateAccessToken($user);

            $refreshToken = AuthService::query()->generateRefreshToken($user, $request->input('remember_me', false));

            $currentBusinessBranch = $user->business_branch_users()->first();

            $register =  $currentBusinessBranch->transactionRegisters->first();

            $user->update([
                'selected_branch_id' => $currentBusinessBranch->id,
                'selected_register_id' => $register->id,
                'remember_me' => $request->input('remember_me', false),
                'timezone' => $request->input('time_zone')
            ]);

        });

        return response()->json([
            'user' => $user,
            'business_branch' => $currentBusinessBranch,
            'register' =>  $register,
            'access_token' =>  $accessToken,
            'refresh_token' => $refreshToken,
        ]);
    }

    /**
     * @param Request $request
     * @return string
     */
    protected function throttleKey(Request $request): string
    {
        return Str::lower($request->input('email')) . '|' . $request->ip();
    }

    /**
     * @return int
     */
    protected function maxAttempts(): int
    {
        return 5;
    }


    /**
     * @return int
     */
    protected function decayMinutes(): int
    {
        return 1;
    }


    public function refreshToken(Request $request): JsonResponse
    {
        $request->validate([
            'refresh_token' => 'required',
        ]);

        $hashedToken = hash('sha256', $request->refresh_token);
        $refreshToken = RefreshToken::where('token', $hashedToken)
            ->where('expires_at', '>', now())
            ->first();

        if (!$refreshToken) {
            return response()->json(['message' => 'Invalid or expired refresh token'], 403);
        }

        $user = $refreshToken->user;
        $user->tokens()->delete();
        $expiresAt = now()->addHours(2);
        $newAccessToken = $user->createToken($user->email, ['*'], $expiresAt)->plainTextToken;
        $newRefreshToken = AuthService::query()->generateRefreshToken($user, $user->remember_me);

        $refreshToken->delete();

        return response()->json([
            'access_token' =>  [
                'token' => $newAccessToken,
                'expires_at' => $expiresAt,
            ],
            'refresh_token' => $newRefreshToken,
            'token_type' => 'Bearer',
            'expires_in' => 7200 // 2 hours in seconds
        ]);
    }

    /**
     * @return string
     */
    public function username(): string
    {
        return 'email';
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function logout(Request $request): JsonResponse
    {
        $user = Auth::user();

        $user->tokens()->delete();

        $user->refreshTokens()->delete();

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }


    /**
     * @param ForgotPasswordRequest $request
     * @return JsonResponse
     * @throws RandomException
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        DB::transaction(function () use ($request) {
            $user = UserService::build()->where('email', $request->input('email'))->first();

            if ( $user && $user->email) {
               $resetPasswordToken = Str::random(64);

                PasswordReset::updateOrCreate(['email' => $user?->email],[
                    'email' => $user->email,
                    'token' => Hash::make($resetPasswordToken),
                ]);

                $user->notify(new PasswordResetNotification($user, $resetPasswordToken));

                Log::info('PasswordResetNotification Email has been sent to '.$user->email);
            }
        });

        return new JsonResponse(['message' => 'Password reset link sent on your email.']);
    }

 
/**
 * Reset the user's password.
 *
 * This method handles the password reset process for a user. It validates the 
 * request, checks for the existence of the user and the associated password reset 
 * token, and verifies the token. If valid, it updates the user's password, deletes 
 * the password reset token, and invalidates all existing tokens for the user.
 *
 * @param ResetPasswordRequest $request The password reset request containing the 
 *                                      user's email, token, and new password.
 * @return JsonResponse The response indicating the success or failure of the password 
 *                      reset process.
 */

    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $attributes = $request->validated();

        $user = UserService::build()->where('email', $attributes['email'])->first();

        if (!$user) {
            return response()->json(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        $userPasswordReset = PasswordReset::where('email', $user->email)->first();

        if (!$userPasswordReset) {
            return response()->json(['error' => 'Invalid token'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (!Hash::check($attributes['token'], $userPasswordReset->token)) {
            return response()->json(['error' => 'Invalid token'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        DB::transaction(function () use ($user, $attributes, $userPasswordReset) {
            $user->password = $attributes['password'];
            $user->save();
            $user->tokens()->delete();
            $userPasswordReset->delete();
        });

        return response()->json(['message' => 'Password reset successfully.'], 201);
    }
    
    /**
     * Validate the password reset token for the given email address.
     *
     * This method checks if a valid password reset token exists for the provided email.
     * It verifies the token against the stored hashed token in the database.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     * 
     * @throws \Illuminate\Validation\ValidationException if the request validation fails.
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException if the token is invalid.
     */

    public function validateToken(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'token' => 'required|string',
        ]);

        $userPasswordReset = PasswordReset::where('email', $request->email)->first();

        if (!$userPasswordReset) {
            return response()->json(['error' => 'Invalid token'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if (!Hash::check($request->token, $userPasswordReset->token)) {
            return response()->json(['error' => 'Invalid token'], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(['message' => 'Token is valid.', 'valid' => true,], 200);
    }

    /**
     * @param Request $request
     * @param User $user
     * @return JsonResponse
     */
    public function switchUser(Request $request, User $user): JsonResponse
    {
        $request->validate([
            'email' => 'required_without:pin|nullable|email',
            'pin' => 'required_without:email|nullable',
        ]);

        if (!$user) {
            return new JsonResponse(['error' => 'User not found'], Response::HTTP_NOT_FOUND);
        }

        if (isset($request->pin) && ($request->pin !== $user->pin)) {
            return response()->json(['message' => 'Incorrect Pin Code', 'errors'=> [ 'pin' => 'Incorrect Pin Code']], 403);
        }

        $user->tokens()->delete();
        $user->refreshTokens()->delete();

        $accessToken = AuthService::query()->generateAccessToken($user);
        $refreshToken = AuthService::query()->generateRefreshToken($user, $user->remember_me);

        $user->update([
            'selected_branch_id' => auth()->user()->selected_branch_id,
            'selected_register_id' => auth()->user()->selected_register_id,
        ]);

        return new JsonResponse([
            'message' => 'switched successfully.',
            'data' => [
                'switched' => true,
                'user' => UserResource::make($user),
                'access_token' =>  $accessToken,
                'refresh_token' => $refreshToken,
            ],
        ], 201);

    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function verifyRecaptchaV2(Request $request): JsonResponse
    {
        $request->validate([
            'recaptchaTokenV2' => 'required',
        ]);

        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => env('RECAPTCHA_V2_SECRET'),
            'response' => $request->recaptchaTokenV2,
        ]);

        $captchaValidation = $response->json();

        if (!$captchaValidation['success']) {
            return response()->json(['success' => false, 'error' => 'reCAPTCHA validation failed.']);
        }

        return response()->json(['success' => true]);
    }

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function checkDomain(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'domain' => 'required'
        ]);
        $subdomain = $validatedData['domain'];
        $domain = DB::table('domains')
            ->where('domain', $subdomain . '.' . config('app.domain'))
            ->first();

        if(is_null($domain)){
            return response()->json(['success' => false, 'errors' => [
                'no_domain' => ['Business URL does not exist.']
            ]], 404);
        }
        return response()->json(['success' => true, 'url' => "https://{$domain->domain}"]);
    }

}
