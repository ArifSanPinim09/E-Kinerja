<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SPAMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Check if this is an SPA request
        if ($request->header('X-SPA-Request') === 'true' && $request->ajax()) {
            // Return full HTML for SPA to extract content
            // The JavaScript will handle extracting the main-content section
            return $response;
        }

        return $response;
    }
}
