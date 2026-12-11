<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Facades\URL;

class RobotsController extends Controller
{
    public function index(): Response
    {
        $baseUrl = URL::to('/');
        $sitemapUrl = URL::route('sitemap');
        $date = now()->format('Y-m-d');

        $content = <<<ROBOTS
# robots.txt para HelpdeskPro.dev
# Generado automáticamente - {$date}

User-agent: *
Allow: /

# Rutas de autenticación (no indexar)
Disallow: /login
Disallow: /register
Disallow: /password
Disallow: /email/verification
Disallow: /dashboard
Disallow: /tickets
Disallow: /api

# Archivos sensibles
Disallow: /.env
Disallow: /.git
Disallow: /storage
Disallow: /vendor
Disallow: /node_modules
Disallow: /tests
Disallow: /*.log
Disallow: /*.sql

# Sitemap
Sitemap: {$sitemapUrl}

# Host preferido (canonical)
Host: {$baseUrl}
ROBOTS;

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8')
            ->header('Cache-Control', 'public, max-age=86400');
    }
}