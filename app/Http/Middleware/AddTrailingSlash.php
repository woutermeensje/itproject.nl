<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * WordPress gebruikt URL's met een slash aan het eind (/contact/).
 * Dat houden we aan: /contact wordt met een 301 doorgestuurd naar /contact/.
 * Bestanden (sitemap.xml, robots.txt) en formulierverzendingen slaan we over.
 */
class AddTrailingSlash
{
    public function handle(Request $request, Closure $next): Response
    {
        $path = $request->getPathInfo();

        if ($request->isMethodSafe()
            && $path !== '/'
            && ! str_ends_with($path, '/')
            && ! str_contains(basename($path), '.')
            && ! $request->is('up')) {
            $query = $request->getQueryString();

            // Zelf opbouwen: url() en redirect()->to() halen de slash juist weg.
            return redirect()->away($request->getSchemeAndHttpHost().$request->getBaseUrl().$path.'/'.($query ? '?'.$query : ''), 301);
        }

        return $next($request);
    }
}
