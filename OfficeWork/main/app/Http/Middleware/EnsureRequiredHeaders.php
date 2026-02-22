<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureRequiredHeaders
{

    public function handle(Request $request, Closure $next)
    {
        if (
            $request->is('api/login')
            || $request->is('api/logout')
            || $request->is('api/tenant')
            || $request->is('api/register')
            || $request->is('api/forgot-password')
            || $request->is('api/reset-password')
            || $request->is('api/reset-password/validate-token')
            || $request->is('api/register')
            || $request->is('api/demo')
            || $request->is('api/app')
        ) {
            return $next($request);
        }

        $requiredHeaders = ['X-BRANCH'];

        foreach ($requiredHeaders as $header) {
            if (!$request->hasHeader($header)) {
                return response()->json(['error' => "$header header is required"], 400);
            }
            $key = strtolower(str_replace('X-', '', $header));
            $value = $request->header($header);
            $request->merge([$key => $value]);
        }

        return $next($request);
    }
}
