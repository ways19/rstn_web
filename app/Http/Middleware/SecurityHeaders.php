<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $isAdmin = $request->is('admin') || $request->is('admin/*');

        $response->headers->set('X-Frame-Options', $isAdmin ? 'DENY' : 'SAMEORIGIN', false);
        $response->headers->set('X-Content-Type-Options', 'nosniff', false);
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin', false);
        $response->headers->set('Permissions-Policy', 'geolocation=(self), microphone=(self), camera=()', false);

        $frameAncestors = $isAdmin ? "'none'" : "'self'";
        $csp = implode('; ', [
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors {$frameAncestors}",
        ]);
        $response->headers->set('Content-Security-Policy', $csp, false);

        if (app()->isProduction() && $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains', false);
        }

        return $response;
    }
}
