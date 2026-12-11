<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Página principal
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Rutas legales (Punto 4: Legal en España - LSSI y RGPD)
Route::get('/aviso-legal', function () {
    return view('legal.aviso');
})->name('legal.aviso');

Route::get('/politica-privacidad', function () {
    return view('legal.privacidad');
})->name('legal.privacidad');

Route::get('/politica-cookies', function () {
    return view('legal.cookies');
})->name('legal.cookies');

// 9. SITEMAP.XML
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// 10. ROBOTS.TXT (closure directo para evitar caché de controlador)
Route::get('/robots.txt', function () {
    $baseUrl = url('/');
    $sitemapUrl = route('sitemap');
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
})->name('robots');

// Rutas de Tickets (requieren autenticación)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('tickets', TicketController::class);

    // Comentarios en tickets
    Route::post('tickets/{ticket}/comments', [CommentController::class, 'store'])
        ->name('tickets.comments.store')
        ->middleware('can:update,ticket');
});

// Perfil de usuario (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Auth routes (Breeze)
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback 404 (Punto 6: Página 404 propia con código 404 real)
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});