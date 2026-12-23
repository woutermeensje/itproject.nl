<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Eén vaste variant van het domein (SEO.md): alles gaat met een 301 naar APP_URL,
 * bijvoorbeeld http://www.cablemanagement.nl/contact naar https://cablemanagement.nl/contact/.
 * Alleen in productie, zodat lokaal (localhost) gewoon blijft werken.
 * De slash aan het eind zit er meteen bij, zodat er maar één doorverwijzing is.
 */
class CanonicalDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $root = rtrim((string) config('app.url'), '/');
        $host = parse_url($root, PHP_URL_HOST);
        $scheme = parse_url($root, PHP_URL_SCHEME);

        if (! app()->isProduction() || ! $host || $request->is('up')) {
            return $next($request);
        }

        if ($request->getHost() !== $host || $request->getScheme() !== $scheme) {
            $path = $request->getPathInfo();
            if ($request->isMethodSafe() && $path !== '/' && ! str_ends_with($path, '/') && ! str_contains(basename($path), '.')) {
                $path .= '/';
            }
            $query = $request->getQueryString();

            return redirect()->away($root.$path.($query ? '?'.$query : ''), 301);
        }

        return $next($request);
    }
}
