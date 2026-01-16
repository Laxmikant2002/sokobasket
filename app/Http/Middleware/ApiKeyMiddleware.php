<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Allow all requests in local development
        if (app()->environment('local')) {
            return $next($request);
        }

        $providedKey = $request->header('x-api-key');
        $configuredKey = config('services.api.key');

        if ($providedKey && $configuredKey && hash_equals($configuredKey, $providedKey)) {
            return $next($request);
        }

        return response()->json(['message' => trans('all.message.invalid_api_key')], 401);
    }
}
