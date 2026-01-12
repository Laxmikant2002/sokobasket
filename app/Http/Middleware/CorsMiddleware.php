<?php

namespace App\Http\Middleware;

use Closure;

class CorsMiddleware
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        $response->header('Access-Control-Allow-Origin', 'https://partner.sokobasket.com'); // Allow requests from your subdomain
        $response->header('Access-Control-Allow-Methods', 'POST, GET, OPTIONS, PUT, DELETE'); // Adjust methods as needed
        $response->header('Access-Control-Allow-Headers', 'Content-Type, Authorization'); // Adjust headers as needed
        $response->header('Access-Control-Allow-Credentials', 'true'); // Allow credentials if using cookies/authorization

        return $response;
    }
}