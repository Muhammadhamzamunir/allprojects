<?php

namespace App\Http\Services\Api;

use Illuminate\Support\Str;

class AuthService
{

    /**
     * @return AuthService
     */
    public static function query(): AuthService
    {
        return new self();
    }

    /**
     * @param $user
     * @return array
     */
    public function generateAccessToken($user): array
    {
        $accessToken = $user->createToken($user->email, ['*'], now()->addHours(2));

        return [
            'token' => $accessToken->plainTextToken,
            'expires_at' => $accessToken->accessToken->expires_at,
        ];
    }

    /**
     * @param $user
     * @param $remember_me
     * @return array
     */
    public function generateRefreshToken($user, $remember_me): array
    {
        $token = Str::random(60);

        $expiresAt = $remember_me ? now()->addDays(30) : now()->addDays(7);

        $user->refreshTokens()->create([
            'token' => hash('sha256', $token),
            'expires_at' => $expiresAt,
        ]);

        return [
            'token' => $token,
            'expires_at' => $expiresAt
        ];
    }
}
