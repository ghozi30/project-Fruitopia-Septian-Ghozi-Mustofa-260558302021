<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Livewire\Features\SupportDisablingBackButtonCache\SupportDisablingBackButtonCache;
use Symfony\Component\HttpFoundation\Response;

class OptimizeWebResponseMiddleware
{
    /**
     * Redirect local HTTP traffic to HTTPS, preserve bfcache on public pages, and attach security headers.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            ! app()->runningUnitTests()
            && $request->getHost() === 'fruitopia.test'
            && ! $request->secure()
            && in_array($request->getMethod(), ['GET', 'HEAD'], true)
        ) {
            return redirect()->secure($request->getRequestUri(), 301);
        }

        $response = $next($request);

        if (
            in_array($request->getMethod(), ['GET', 'HEAD'], true)
            && ($request->is('/') || $request->is('products/*'))
        ) {
            SupportDisablingBackButtonCache::$disableBackButtonCache = false;
        }

        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->remove('X-Powered-By');

        if (function_exists('header_remove')) {
            header_remove('X-Powered-By');
        }

        $devOrigins = '';

        if (app()->environment('local')) {
            $devOrigins = ' https://fruitopia.test:* http://fruitopia.test:* http://localhost:* http://127.0.0.1:*';
        }

        $response->headers->set(
            'Content-Security-Policy',
            "default-src 'self'{$devOrigins}; script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net{$devOrigins}; style-src 'self' 'unsafe-inline' https://fonts.bunny.net https://fonts.googleapis.com{$devOrigins}; font-src 'self' https://fonts.bunny.net https://fonts.gstatic.com data:{$devOrigins}; img-src 'self' data: blob: https:{$devOrigins}; connect-src 'self' ws: wss:{$devOrigins}; frame-ancestors 'self'; base-uri 'self'; form-action 'self'"
        );

        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
