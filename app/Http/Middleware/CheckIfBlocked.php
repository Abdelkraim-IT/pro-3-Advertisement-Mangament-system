<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIfBlocked
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if ($user && $user->blocked) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is blocked. Please contact support.'
            ], 403);
        }

        return $next($request);
    }
}
