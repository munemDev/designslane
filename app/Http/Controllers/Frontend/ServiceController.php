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

        $portfolio = PortfolioItem::query()->active()->with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', $service->portfolio_category))
            ->limit(12)->get();

        $pricing = PackageCategory::query()->active()->where('service_slug', $service->slug)
            ->with('activePackages')->get();

        $faqs = Faq::query()->group($service->faq_group ?? $service->slug)->get();

        $seo->set(['title' => $service->title, 'description' => $service->summary])
            ->breadcrumbs([$service->title => null])
            ->faqs($faqs)
            ->schema(PageController::serviceSchema($service->title, $service->summary, $service->url(), $pricing->flatMap->activePackages));

        $view = view()->exists('services.'.$service->slug) ? 'services.'.$service->slug : 'services.show';

        return view($view, [
            'service' => $service,
            'portfolio' => $portfolio,
            'pricing' => $pricing,
            'faqs' => $faqs,
            'testimonials' => Testimonial::query()->active()->where('is_featured', true)->whereNotNull('body')->limit(6)->get(),
            'others' => Service::query()->active()->where('id', '!=', $service->id)->get(),
        ]);
    }
}
