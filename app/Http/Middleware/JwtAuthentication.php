<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Helpers\ResponseHelper;

class JwtAuthentication
{
    public function handle(Request $request, Closure $next): Response
    {
        // Stub implementation - to be completed in Module 1
        // This middleware will validate JWT tokens
        
        $token = $request->bearerToken();
        
        if (!$token) {
            return ResponseHelper::error('Authentication required', 401);
        }
        
        // TODO: Implement JWT validation in Module 1
        // For now, accept any token for development
        
        return $next($request);
    }
}
