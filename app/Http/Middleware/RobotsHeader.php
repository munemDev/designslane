<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Until the site is switched to indexable (SITE_INDEXABLE=true in production), every response
 * also carries "X-Robots-Tag: noindex, nofollow", so files without a <meta robots> tag stay out too.
 */
class RobotsHeader
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! (site('indexable') && app()->isProduction()) || $request->is('admin', 'admin/*')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
