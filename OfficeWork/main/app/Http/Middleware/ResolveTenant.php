<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function handle(Request $request, Closure $next)
    {
        // Get the application key from the request (e.g., from headers or query params)
        $applicationKey = $request->header('Application-Key') ?? $request->key;

        if (!$applicationKey) {
            return response()->json(['error' => 'Application key is required'], 400);
        }

        // Find the tenant in the centralized database
        $tenant = DB::connection('mysql')->table('tenants')->where('application_key', $applicationKey)->first();

        if (!$tenant) {
            return response()->json(['error' => 'Invalid application key'], 404);
        }


        // Set the tenant's database connection dynamically
        config([
            'database.connections.tenant' => [
                'driver' => 'mysql',
                'host' => env('DB_HOST', '127.0.0.1'),
                'port' => env('DB_PORT', '3306'),
                'database' => 'tenant'.$tenant->id,
                'username' => env('DB_USERNAME', 'root'),
                'password' => env('DB_PASSWORD', 'password'),
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => true,
            ],
        ]);

        DB::setDefaultConnection('tenant');

        $request->attributes->set('tenant', $tenant);

        return $next($request);
    }
}
