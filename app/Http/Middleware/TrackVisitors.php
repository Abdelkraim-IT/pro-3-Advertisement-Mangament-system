<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Visitor;

class TrackVisitors
{
public function handle(Request $request, Closure $next)
{
    
    if ($request->is('api/register') || $request->is('api/login')) {
        
      
        $timeFrame = now()->subMinutes(30);

        
        $visitor = Visitor::where('ip_address', $request->ip())
                            ->where('visited_at', '>=', $timeFrame)
                            ->first();
        
        
        if (!$visitor) {
            Visitor::create([
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'visited_at' => now()
            ]);
        }
    }

    return $next($request);
}
}

