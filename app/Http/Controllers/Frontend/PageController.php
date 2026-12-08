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
        $seo->set(['title' => 'About Us'])->breadcrumbs(['About' => null]);

        return view('pages.about', [
            'services' => Service::query()->active()->get(),
            'stats' => Stat::query()->active()->get(),
            'testimonials' => Testimonial::query()->active()->where('is_featured', true)->whereNotNull('body')->limit(8)->get(),
            'platforms' => ReviewPlatform::query()->active()->get(),
        ]);
    }

    public function aiAgent(Seo $seo)
    {
        $seo->set(['title' => 'AI Agent Services'])->breadcrumbs(['AI Agent' => null]);

        return view('pages.ai-agent', ['faqs' => Faq::query()->group('ai-agent')->get()]);
    }

    public function reviews(Seo $seo)
    {
        $seo->set(['title' => 'Client Reviews'])->breadcrumbs(['Reviews' => null]);

        $testimonials = Testimonial::query()->active()->get();

        return view('pages.reviews', [
            'reviews' => $testimonials->whereNotNull('body')->where('platform', '!=', 'video')->values(),
            'videoTestimonials' => $testimonials->where('platform', 'video')->whereNotNull('video')->values(),
            'platforms' => ReviewPlatform::query()->active()->get(),
        ]);
    }

    public function contact(Seo $seo, Request $request)
    {
        $seo->set(['title' => 'Contact Us'])->breadcrumbs(['Contact' => null]);
        $preset = $request->query('service');

        return view('pages.contact', [
            'faqs' => Faq::query()->group('contact')->get(),
            'projectType' => in_array($preset, \App\Models\Lead::PROJECT_TYPES, true) ? $preset : null,
        ]);
    }

    public function legal(Seo $seo, string $slug)
    {
        $page = Page::query()->where('slug', $slug)->where('is_active', true)->firstOrFail();
        // A one-line subtitle is too thin for a meta description: lead with it, then the opening of the page.
        $intro = trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags((string) $page->body))));
        $description = Str::limit(trim(($page->subtitle ? rtrim($page->subtitle, '. ').'. ' : '').$intro) ?: $page->title.' for '.site('brand_name').'.', 155, '…');
        $seo->set(['title' => $page->title, 'description' => $description])->breadcrumbs([$page->title => null]);

        // Build a table of contents from <h2> headings and add ids to them
        $toc = [];
        $body = preg_replace_callback('/<h2>(.*?)<\/h2>/s', function ($m) use (&$toc) {
            $id = 'sec-'.(count($toc) + 1);
            $toc[$id] = strip_tags($m[1]);

            return '<h2 id="'.$id.'">'.$m[1].'</h2>';
        }, (string) $page->body);

        return view('pages.legal', compact('page', 'toc', 'body'));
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
