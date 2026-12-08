<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

/**
 * Customers are derived from leads and finished briefs, grouped by email.
 * (Orders/payments live in the external CRM checkout.)
 */
class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $term = strtolower(trim((string) $request->query('q')));

        $leads = Lead::query()->where('status', '!=', 'spam')
            ->selectRaw('lower(email) as email, max(name) as name, max(phone) as phone, count(*) as leads, max(created_at) as last_at, min(created_at) as first_at')
            ->groupByRaw('lower(email)')->get()->keyBy('email');
        $briefs = Brief::query()->whereIn('status', ['submitted', 'skipped'])->whereNotNull('email')
            ->selectRaw('lower(email) as email, max(name) as name, max(phone) as phone, max(business_name) as business, count(*) as briefs, max(updated_at) as last_at, min(created_at) as first_at')
            ->groupByRaw('lower(email)')->get()->keyBy('email');

        $rows = collect($leads->keys())->merge($briefs->keys())->unique()->map(function ($email) use ($leads, $briefs) {
            $l = $leads->get($email);
            $b = $briefs->get($email);

            return (object) [
                'email' => $email,
                'name' => $l->name ?? $b->name ?? '—',
                'phone' => $l->phone ?? $b->phone ?? null,
                'business' => $b->business ?? null,
                'leads' => (int) ($l->leads ?? 0),
                'briefs' => (int) ($b->briefs ?? 0),
                'first_at' => min(array_filter([$l->first_at ?? null, $b->first_at ?? null])),
                'last_at' => max(array_filter([$l->last_at ?? null, $b->last_at ?? null])),
            ];
        })
            ->when($term !== '', fn ($c) => $c->filter(fn ($r) => str_contains($r->email, $term) || str_contains(strtolower($r->name.' '.$r->business), $term)))
            ->sortByDesc('last_at')->values();

        $page = LengthAwarePaginator::resolveCurrentPage();
        $paginator = new LengthAwarePaginator($rows->forPage($page, 30)->values(), $rows->count(), 30, $page, ['path' => $request->url(), 'query' => $request->query()]);

        return view('admin.customers.index', ['customers' => $paginator]);
    }
}
