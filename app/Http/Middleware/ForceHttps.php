<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    public function handle(Request $request, Closure $next): Response
    {
        // Solo forzar HTTPS en producción (no en local)
        if ($this->shouldForceHttps($request)) {
            if (!$request->isSecure()) {
                return redirect()->secure($request->getRequestUri(), 301);
            }
        }

        $response = $next($request);

        // Headers de seguridad (Punto 1 parcial - seguridad)
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        // HSTS solo en HTTPS
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        return $response;
    }

    protected function shouldForceHttps(Request $request): bool
    {
        // No forzar en local, testing, o si APP_ENV no es production
        if (app()->environment(['local', 'testing'])) {
            return false;
        }

        // Forzar si APP_FORCE_HTTPS=true en .env
        return config('app.force_https', true);
    }
}