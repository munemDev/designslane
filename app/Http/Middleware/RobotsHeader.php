<?php

namespace App\Http\Middleware;

use App\Services\Seo;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends X-Robots-Tag on every response. While the site is not indexable (staging, or
 * SITE_INDEXABLE off) everything is "noindex, nofollow", including non-HTML responses
 * such as the sitemap, llms.txt, JSON and downloads that a <meta> tag cannot cover.
 * The admin area, thank-you page and redirects to checkout are never indexed.
 */
class RobotsHeader
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $private = $request->is('admin', 'admin/*', 'thank-you', 'order', 'order/*', 'leads');
        if (! Seo::indexable() || $private) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
