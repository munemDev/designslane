<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PackageCategory;
use App\Models\PortfolioItem;
use App\Models\Service;
use App\Models\Testimonial;
use App\Services\Seo;

class ServiceController extends Controller
{
    public function show(Seo $seo, Service $service)
    {
        abort_unless($service->is_active, 404);

        $seo->set(['title' => $service->title, 'description' => $service->summary])
            ->breadcrumbs(['Services' => null, $service->title => null])
            ->schema([
                '@context' => 'https://schema.org',
                '@type' => 'Service',
                'name' => $service->title,
                'description' => $service->summary,
                'provider' => ['@type' => 'Organization', 'name' => site('brand_name'), 'url' => url('/')],
                'url' => $service->url(),
            ]);

        $portfolio = PortfolioItem::query()->active()->with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', $service->portfolio_category))
            ->limit(12)->get();

        $pricing = PackageCategory::query()->active()->where('service_slug', $service->slug)
            ->with('activePackages.category')->get();

        $view = view()->exists('services.'.$service->slug) ? 'services.'.$service->slug : 'services.show';

        return view($view, [
            'service' => $service,
            'portfolio' => $portfolio,
            'pricing' => $pricing,
            'faqs' => Faq::query()->group($service->faq_group ?? $service->slug)->get(),
            'testimonials' => Testimonial::query()->active()->where('is_featured', true)->whereNotNull('body')->limit(6)->get(),
            'others' => Service::query()->active()->where('id', '!=', $service->id)->get(),
        ]);
    }
}
