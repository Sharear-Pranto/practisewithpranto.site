<?php

use Illuminate\Support\Facades\Route;

// Serves the PWA files through Laravel, so they work even when the web server's document root
// is not this project's "public" folder. If a real copy of a file exists in the document root,
// the web server serves that file first and these routes are never reached.
$pwaPlain = [
    \Illuminate\Cookie\Middleware\EncryptCookies::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\PreventRequestForgery::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    \Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class,
];

$pwaSend = function (string $relative, string $type, string $cache, array $extra = []) {
    $path = base_path('public/' . $relative);
    abort_unless(is_file($path), 404);

    $response = response()->file($path, ['Content-Type' => $type]);
    $response->headers->set('Cache-Control', $cache);

    foreach ($extra as $name => $value) {
        $response->headers->set($name, $value);
    }

    return $response;
};

Route::get('/manifest.webmanifest', fn () => $pwaSend('manifest.webmanifest', 'application/manifest+json', 'public, max-age=3600'))
    ->withoutMiddleware($pwaPlain);

Route::get('/sw.js', fn () => $pwaSend('sw.js', 'application/javascript; charset=UTF-8', 'no-cache, no-store, must-revalidate', ['Service-Worker-Allowed' => '/']))
    ->withoutMiddleware($pwaPlain);

Route::get('/offline.html', fn () => $pwaSend('offline.html', 'text/html; charset=UTF-8', 'public, max-age=3600'))
    ->withoutMiddleware($pwaPlain);

Route::get('/icons/{file}', function (string $file) use ($pwaSend) {
    abort_unless(preg_match('/^[A-Za-z0-9_-]+\.png$/', $file) === 1, 404);

    return $pwaSend('icons/' . $file, 'image/png', 'public, max-age=86400');
})->withoutMiddleware($pwaPlain);