<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\PackageCategory;
use App\Services\Seo;

class PricingController extends Controller
{
    public function index(Seo $seo)
    {
        $groups = PackageCategory::query()->active()->with('activePackages')->get()
            ->filter(fn ($c) => $c->activePackages->isNotEmpty());
        $faqs = Faq::query()->group('pricing')->get();

        $seo->set(['title' => 'Pricing & Packages'])->breadcrumbs(['Pricing' => null])->faqs($faqs)
            ->schema($this->offerCatalog($groups));

        return view('pages.pricing', ['groups' => $groups, 'faqs' => $faqs]);
    }

    /** Every package as an Offer, grouped by category, so price questions can be answered from the page. */
    private function offerCatalog($groups): array
    {
        $currency = site('currency', 'USD');

        return [
            '@type' => 'OfferCatalog',
            '@id' => route('pricing').'#catalog',
            'name' => site('brand_name').' design packages',
            'url' => route('pricing'),
            'provider' => ['@id' => Seo::orgId()],
            'itemListElement' => $groups->map(fn ($g) => [
                '@type' => 'OfferCatalog',
                'name' => $g->name,
                'itemListElement' => $g->activePackages->map(fn ($p) => [
                    '@type' => 'Offer',
                    'name' => $g->name.' — '.$p->name,
                    'price' => $p->price_cents / 100,
                    'priceCurrency' => $p->currency ?: $currency,
                    'availability' => 'https://schema.org/InStock',
                    'url' => route('pricing'),
                    'itemOffered' => ['@type' => 'Service', 'name' => $g->name.' '.$p->name, 'provider' => ['@id' => Seo::orgId()]],
                ])->values()->all(),
            ])->values()->all(),
        ];
    }
}
