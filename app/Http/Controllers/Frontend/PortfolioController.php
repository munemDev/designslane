<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Services\Seo;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    private const PER_PAGE = 16;

    public function index(Request $request, Seo $seo)
    {
        $categories = PortfolioCategory::query()->active()->withCount(['items' => fn ($q) => $q->where('is_active', true)])->get();
        $category = $categories->firstWhere('slug', $request->query('category'));

        $items = PortfolioItem::query()->active()->with('category')
            ->when($category, fn ($q) => $q->where('portfolio_category_id', $category->id))
            ->whereHas('category', fn ($q) => $q->where('is_active', true))
            ->paginate(self::PER_PAGE)->withQueryString();

        if ($request->wantsJson()) {
            return response()->json([
                'html' => view('partials.portfolio-items', ['items' => $items])->render(),
                'next_page' => $items->hasMorePages() ? $items->currentPage() + 1 : null,
                'total' => $items->total(),
            ]);
        }

        $seo->set([
            'title' => $category ? $category->name.' Portfolio' : 'Portfolio — Logos, Branding & Websites',
            'page_type' => 'CollectionPage',
            // Filtered and paginated views are variations of the same gallery.
            'canonical' => route('portfolio', array_filter(['category' => $category?->slug])),
        ])
            ->breadcrumbs(['Portfolio' => null]);

        return view('pages.portfolio', [
            'categories' => $categories,
            'current' => $category?->slug ?? 'all',
            'items' => $items,
            'total' => $categories->sum('items_count'),
        ]);
    }
}
