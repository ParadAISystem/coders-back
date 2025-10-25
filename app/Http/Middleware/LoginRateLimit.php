<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\ResponseHelper;

class LoginRateLimit
{
    public function handle(Request $request, Closure $next): Response
    {
        $key = 'login:' . $request->ip();
        $maxAttempts = env('RATE_LIMIT_LOGIN_PER_MINUTE', 5);
        
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);
            
            return ResponseHelper::error(
                "Too many login attempts. Please try again in {$seconds} seconds.",
                429,
                ['retry_after' => $seconds]
            );
        }
        
        RateLimiter::hit($key, 60);
        
        $response = $next($request);
        
        return $response;
    }
}
