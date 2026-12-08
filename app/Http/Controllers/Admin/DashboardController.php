<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\Lead;
use App\Models\Package;
use App\Models\PortfolioItem;
use App\Models\Testimonial;

class DashboardController extends Controller
{
    public function index()
    {
        $since = now()->subDays(30);

        return view('admin.dashboard', [
            'cards' => [
                ['New leads', Lead::query()->where('status', 'new')->count(), route('admin.leads.index', ['status' => 'new']), 'bi-inbox'],
                ['Leads (30 days)', Lead::query()->where('created_at', '>=', $since)->where('status', '!=', 'spam')->count(), route('admin.leads.index'), 'bi-graph-up'],
                ['Briefs submitted', Brief::query()->where('status', 'submitted')->count(), route('admin.briefs.index', ['status' => 'submitted']), 'bi-clipboard-check'],
                ['Briefs skipped', Brief::query()->where('status', 'skipped')->count(), route('admin.briefs.index', ['status' => 'skipped']), 'bi-skip-forward'],
                ['Unfinished drafts', Brief::query()->where('status', 'draft')->count(), route('admin.briefs.index', ['status' => 'draft']), 'bi-hourglass-split'],
            ],
            'content' => [
                ['Packages', Package::query()->count(), route('admin.packages.index')],
                ['Portfolio items', PortfolioItem::query()->count(), route('admin.portfolio.index')],
                ['Testimonials', Testimonial::query()->count(), route('admin.testimonials.index')],
            ],
            'leads' => Lead::query()->latest()->limit(8)->get(),
            'briefs' => Brief::query()->whereIn('status', ['submitted', 'skipped'])->latest('updated_at')->limit(8)->get(),
        ]);
    }
}
