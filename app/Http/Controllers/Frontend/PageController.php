<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\Faq;
use App\Models\Page;
use App\Models\ReviewPlatform;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Services\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function about(Seo $seo)
    {
        $seo->set(['title' => 'About Us', 'page_type' => 'AboutPage'])->breadcrumbs(['About' => null]);

        return view('pages.about', [
            'services' => Service::query()->active()->get(),
            'stats' => Stat::query()->active()->get(),
            'testimonials' => Testimonial::query()->active()->where('is_featured', true)->whereNotNull('body')->limit(8)->get(),
            'platforms' => ReviewPlatform::query()->active()->get(),
        ]);
    }

    public function aiAgent(Seo $seo)
    {
        $faqs = Faq::query()->group('ai-agent')->get();
        $seo->set(['title' => 'AI Agent Services'])->breadcrumbs(['AI Agent' => null])->faqs($faqs)
            ->schema(self::serviceSchema('AI agent development', 'AI agents for WhatsApp, Calendly, HubSpot and Shopify that automate support, lead capture and sales.', route('ai-agent')));

        return view('pages.ai-agent', ['faqs' => $faqs]);
    }

    public function reviews(Seo $seo)
    {
        $seo->set(['title' => 'Client Reviews', 'page_type' => 'CollectionPage'])->breadcrumbs(['Reviews' => null]);

        $testimonials = Testimonial::query()->active()->get();

        return view('pages.reviews', [
            'reviews' => $testimonials->whereNotNull('body')->where('platform', '!=', 'video')->values(),
            'videoTestimonials' => $testimonials->where('platform', 'video')->whereNotNull('video')->values(),
            'platforms' => ReviewPlatform::query()->active()->get(),
        ]);
    }

    public function contact(Seo $seo, Request $request)
    {
        $faqs = Faq::query()->group('contact')->get();
        $seo->set(['title' => 'Contact Us', 'page_type' => 'ContactPage', 'canonical' => route('contact')])->breadcrumbs(['Contact' => null])->faqs($faqs);
        $preset = $request->query('service');

        return view('pages.contact', [
            'faqs' => $faqs,
            'projectType' => in_array($preset, \App\Models\Lead::PROJECT_TYPES, true) ? $preset : null,
        ]);
    }

    public function legal(Seo $seo, string $slug)
    {
        $page = Page::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();
<<<<<<< HEAD
        // Stored titles can read "Designslane — TERMS AND CONDITIONS"; the <title> gets a clean "Terms and Conditions".
        $name = self::cleanTitle($page->title);
        $seo->set([
            'title' => $name,
            'description' => $page->subtitle ?: 'Read the '.site('brand_name').' '.$name.': how it applies to our logo, branding, website and animation design services, and how to contact us with questions.',
        ])->breadcrumbs([$name => null]);
=======
        // A one-line subtitle is too thin for a meta description: lead with it, then the opening of the page.
        $intro = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $page->body))));
        $description = Str::limit(trim(($page->subtitle ? rtrim($page->subtitle, '. ').'. ' : '').$intro) ?: $page->title.' for '.site('brand_name').'.', 155, '…');
        $seo->set(['title' => $page->title, 'description' => $description])->breadcrumbs([$page->title => null]);
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df

        // Build a table of contents from <h2> headings and add ids to them
        $toc = [];
        $body = preg_replace_callback('/<h2>(.*?)<\/h2>/s', function ($m) use (&$toc) {
            $id = 'sec-'.(count($toc) + 1);
            $toc[$id] = strip_tags($m[1]);

            return '<h2 id="'.$id.'">'.$m[1].'</h2>';
        }, (string) $page->body);

        return view('pages.legal', compact('page', 'toc', 'body'));
    }

    public static function cleanTitle(string $title): string
    {
        $brand = preg_quote((string) site('brand_name'), '/');
        $title = trim(preg_replace('/^'.$brand.'\s*[—–:|-]\s*/iu', '', $title));

        if ($title !== mb_strtoupper($title)) {
            return $title;
        }

        // ALL CAPS → Title Case, keeping short joining words lower-case ("Terms and Conditions").
        return preg_replace_callback('/(?<!^)\b(And|Or|Of|The|For|To|In|On|A|An)\b/', fn ($m) => strtolower($m[1]), ucwords(mb_strtolower($title)));
    }

    /** Schema.org Service provided by the organization (used for pages that sell a service). */
    public static function serviceSchema(string $name, ?string $description, string $url, iterable $packages = []): array
    {
        $prices = collect($packages)->map(fn ($p) => $p->price_cents / 100)->filter();

        return array_filter([
            '@type' => 'Service',
            '@id' => $url.'#service',
            'name' => $name,
            'serviceType' => $name,
            'description' => $description,
            'url' => $url,
            'provider' => ['@id' => \App\Services\Seo::orgId()],
            'areaServed' => 'Worldwide',
            'offers' => $prices->isNotEmpty() ? [
                '@type' => 'AggregateOffer',
                'priceCurrency' => site('currency', 'USD'),
                'lowPrice' => $prices->min(),
                'highPrice' => $prices->max(),
                'offerCount' => $prices->count(),
                'url' => $url,
            ] : null,
        ]);
    }

    public function thankYou(Seo $seo, Request $request)
    {
        $seo->set(['title' => 'Thank You', 'noindex' => true]);
        $brief = null;
        if ($uuid = $request->session()->get('brief.completed')) {
            $brief = Brief::query()->where('uuid', $uuid)->with('package.category')->first();
        }

        return view('pages.thank-you', ['brief' => $brief, 'lead' => $request->session()->get('lead.completed')]);
    }
}
