<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        if ($request->user()->role !== 'admin') {
            return response()->json(['error' => 'Forbidden - Admin access only'], 403);
        }

        return $next($request);
    }
}
