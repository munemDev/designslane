<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PackageCategory;
use App\Models\ReviewPlatform;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Services\Seo;

class HomeController extends Controller
{
    public function index(Seo $seo)
    {
        $seo->set(['title' => 'Custom Logo Maker | Online Logo Maker']);
        $seo->schema([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => site('brand_name'),
            'url' => url('/'),
        ]);

        return view('pages.home', [
            'services' => Service::query()->active()->get(),
            'showcase' => $this->showcase(),
            'stats' => Stat::query()->active()->get(),
            'pricing' => PackageCategory::query()->active()->where('show_on_home', true)->with('activePackages.category')->get(),
            'videoTestimonials' => Testimonial::query()->active()->where('platform', 'video')->whereNotNull('video')->get(),
            'testimonials' => Testimonial::query()->active()->where('is_featured', true)->whereNotNull('body')->limit(8)->get(),
            'platforms' => ReviewPlatform::query()->active()->get(),
            'faqs' => Faq::query()->group('home')->get(),
        ]);
    }

    /**
     * Homepage showcase: curated studio work (database/data/showcase.json).
     * Items keep their natural aspect ratio; "featured" sets the order of the All tab.
     */
    private function showcase(): array
    {
        $data = json_decode((string) @file_get_contents(database_path('data/showcase.json')), true) ?: ['items' => []];
        $items = collect($data['items'])->filter(fn ($i) => is_file(public_path(ltrim($i['image'], '/'))));

        return [
            'filters' => ['logo' => 'Logo', 'branding' => 'Branding', 'web' => 'Website'],
            'items' => $items->sortBy(fn ($i) => $i['featured'] ?? 100)->values()->all(),
        ];
    }
}
