<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PackageCategory;
use App\Models\Page;
use App\Models\Service;
use App\Services\Seo;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    /** AI search / answer-engine crawlers that are welcome once the site is indexable (GEO). */
    private const AI_CRAWLERS = ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'PerplexityBot', 'Perplexity-User', 'Google-Extended', 'Applebot-Extended', 'Bingbot'];

    private const PRIVATE_PATHS = ['/admin', '/logo-maker/', '/thank-you', '/order', '/leads'];

    public function sitemap()
    {
<<<<<<< HEAD
        $xml = Cache::remember('seo.sitemap.'.md5(url('/')), 3600, function () {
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
=======
        $urls = collect([
            ['loc' => route('home'), 'priority' => '1.0'],
            ['loc' => route('portfolio'), 'priority' => '0.8'],
            ['loc' => route('pricing'), 'priority' => '0.9'],
            ['loc' => route('reviews'), 'priority' => '0.6'],
            ['loc' => route('about'), 'priority' => '0.6'],
            ['loc' => route('contact'), 'priority' => '0.7'],
            ['loc' => route('ai-agent'), 'priority' => '0.6'],
        ]);
        Service::query()->active()->get()->each(fn ($s) => $urls->push(['loc' => $s->url(), 'priority' => '0.9', 'lastmod' => $s->updated_at]));
        Page::query()->where('is_active', true)->get()->each(fn ($p) => $urls->push(['loc' => route('legal', $p->slug), 'priority' => '0.3', 'lastmod' => $p->updated_at]));
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        if (! Seo::indexable()) {
            // Staging / pre-launch: keep every crawler out.
            $lines = ['User-agent: *', 'Disallow: /'];
        } else {
            $disallow = array_map(fn ($p) => 'Disallow: '.$p, self::PRIVATE_PATHS);
            $lines = ['User-agent: *', ...$disallow, ''];
            foreach (self::AI_CRAWLERS as $bot) {
                $lines = [...$lines, 'User-agent: '.$bot, 'Allow: /', ...$disallow, ''];
            }
            $lines[] = 'Sitemap: '.route('sitemap');
        }

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    /**
     * /llms.txt (llmstxt.org): a plain Markdown summary of the business, its services,
     * prices and key pages, so AI assistants can cite accurate facts (GEO / AEO).
     */
    public function llms()
    {
        $text = Cache::remember('seo.llms.'.md5(url('/')), 3600, function () {
            $brand = site('brand_name');
            $services = Service::query()->active()->get();
            $prices = PackageCategory::query()->active()->with('activePackages')->get()
                ->filter(fn ($c) => $c->activePackages->isNotEmpty());
            $faqs = Faq::query()->group('home')->get();

            $out = ["# {$brand}", '', '> '.site('seo_description'), ''];
            $out[] = "{$brand} is a ".mb_strtolower((string) site('tagline')).'. Contact: '.site('email').', '.site('phone').'.';
            if (site('address')) {
                $out[] = 'Address: '.site('address').'.';
            }
            $out[] = '';

            $out[] = '## Services';
            foreach ($services as $s) {
                $out[] = "- [{$s->title}]({$s->url()}): {$s->summary}";
            }
            $out[] = '- [AI Agent Services]('.route('ai-agent').'): AI agents for WhatsApp, Calendly, HubSpot and Shopify that automate support, lead capture and sales.';
            $out[] = '';

            $out[] = '## Pricing (USD)';
            foreach ($prices as $c) {
                $list = $c->activePackages->map(fn ($p) => $p->name.' '.$p->formattedPrice())->implode(', ');
                $out[] = "- {$c->name}: {$list}";
            }
            $out[] = '- Full comparison: '.route('pricing');
            $out[] = '';

            $out[] = '## Key pages';
            foreach ([
                'Start a logo brief (six quick questions)' => route('brief.start'),
                'Portfolio' => route('portfolio'),
                'Client reviews' => route('reviews'),
                'About' => route('about'),
                'Contact' => route('contact'),
            ] as $label => $url) {
                $out[] = "- [{$label}]({$url})";
            }
            $out[] = '';

            if ($faqs->isNotEmpty()) {
                $out[] = '## Frequently asked questions';
                foreach ($faqs as $f) {
                    $out[] = '### '.trim(strip_tags($f->question));
                    $out[] = trim(strip_tags($f->answer));
                    $out[] = '';
                }
            }

            $out[] = '## Optional';
            foreach (Page::query()->where('is_active', true)->get() as $p) {
                $out[] = '- ['.PageController::cleanTitle($p->title).']('.route('legal', $p->slug).')';
            }

            return implode("\n", $out)."\n";
        });

        return response($text, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
