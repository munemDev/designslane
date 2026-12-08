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
        $seo->set(['title' => 'Pricing & Packages'])->breadcrumbs(['Pricing' => null]);

        $groups = PackageCategory::query()->active()->with('activePackages.category')->get()
            ->filter(fn ($c) => $c->activePackages->isNotEmpty());

        return view('pages.pricing', ['groups' => $groups, 'faqs' => Faq::query()->group('pricing')->get()]);
    }
}
