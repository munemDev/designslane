<?php

namespace App\Http\Middleware;

<<<<<<< HEAD
use App\Services\Seo;
=======
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
<<<<<<< HEAD
 * Sends X-Robots-Tag on every response. While the site is not indexable (staging, or
 * SITE_INDEXABLE off) everything is "noindex, nofollow", including non-HTML responses
 * such as the sitemap, llms.txt, JSON and downloads that a <meta> tag cannot cover.
 * The admin area, thank-you page and redirects to checkout are never indexed.
=======
 * Until the site is switched to indexable (SITE_INDEXABLE=true in production), every response
 * also carries "X-Robots-Tag: noindex, nofollow", so files without a <meta robots> tag stay out too.
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
 */
class RobotsHeader
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

<<<<<<< HEAD
        $private = $request->is('admin', 'admin/*', 'thank-you', 'order', 'order/*', 'leads');
        if (! Seo::indexable() || $private) {
=======
        if (! (site('indexable') && app()->isProduction()) || $request->is('admin', 'admin/*')) {
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
