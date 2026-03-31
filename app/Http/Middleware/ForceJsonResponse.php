<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ForceJsonResponse
{
    public function handle(Request $request, Closure $next)
    {
        
if ($request->is('api/storeAds') || $request->is('api/updateAd/*')) {
    return $next($request);
}

        $request->headers->set('Accept', 'application/json');
        $request->headers->set('Content-Type', 'application/json');

        $response = $next($request);
        $response->headers->set('Content-Type', 'application/json');

        return $response;
    }
}

