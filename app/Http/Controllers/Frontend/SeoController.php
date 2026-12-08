<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Models\Service;

class SeoController extends Controller
{
    public function sitemap()
    {
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('portfolio'), 'priority' => '0.8'],
            ['loc' => route('pricing'), 'priority' => '0.9'],
            ['loc' => route('reviews'), 'priority' => '0.6'],
            ['loc' => route('about'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.7'],
            ['loc' => route('ai-agent'), 'priority' => '0.6'],
            ['loc' => route('brief.start'), 'priority' => '0.8'],
        ]);
        Service::query()->active()->get()->each(fn ($s) => $urls->push(['loc' => $s->url(), 'priority' => '0.9', 'lastmod' => $s->updated_at]));
        Page::query()->where('is_active', true)->get()->each(fn ($p) => $urls->push(['loc' => route('legal', $p->slug), 'priority' => '0.3', 'lastmod' => $p->updated_at]));

        return response()->view('seo.sitemap', ['urls' => $urls], 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $indexable = site('indexable') && app()->isProduction();
        $lines = $indexable
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /logo-maker/', 'Disallow: /thank-you', 'Disallow: /order', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
