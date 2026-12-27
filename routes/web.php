<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/*
| Alle URL's zijn gelijk aan de oude WordPress-site (met een slash aan het eind),
| zodat Google en bestaande links gewoon blijven werken.
*/

Route::get('/', [PageController::class, 'home'])->name('home');

Route::post('/contactformulier', ContactController::class)->middleware('throttle:5,1')->name('contact.submit');

// Openbare bestanden zonder sessie of cookies. De domeincontrole blijft actief.
Route::withoutMiddleware([StartSession::class, ShareErrorsFromSession::class, PreventRequestForgery::class])
    ->group(function (): void {
        Route::get('/sitemap.xml', [SitemapController::class, 'xml'])->name('sitemap');
        Route::get('/llms.txt', [SitemapController::class, 'llms'])->name('llms');
    });

foreach (['sitemap_index.xml', 'wp-sitemap.xml', 'page-sitemap.xml'] as $old) {
    Route::permanentRedirect('/'.$old, '/sitemap.xml');
}

// Verwijderde pagina's sturen door (zie 'removed' in config/site.php)
foreach (config('site.removed') as $path => $target) {
    // Volledige URL met slash aan het eind, anders haalt Laravel die weg en volgt er nog een tweede doorverwijzing.
    // Geen doel (null): 410, zodat Google weet dat de pagina bewust weg is.
    Route::get('/'.$path, fn () => $target === null ? abort(410) : redirect()->to(site_url($target), 301));
}

// Vacatures: vervangt /werken-bij/, /inschrijven/ en /solliciteren/. Staat niet in WordPress.
Route::view('/vacatures', 'vacatures')->name('vacatures');

// Alle pagina's: /hardware-uitrol/, /contact/
Route::get('/{path}', [PageController::class, 'show'])->where('path', '.*')->name('page');
