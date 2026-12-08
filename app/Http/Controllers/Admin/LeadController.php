<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.leads.index', [
            'leads' => $this->filtered($request)->latest()->paginate(25)->withQueryString(),
            'counts' => Lead::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(Lead $lead)
    {
        return view('admin.leads.show', ['lead' => $lead, 'history' => Lead::query()->where('email', $lead->email)->whereKeyNot($lead->id)->latest()->get()]);
    }

    public function update(Request $request, Lead $lead)
    {
        $lead->update($request->validate([
            'status' => ['required', Rule::in(array_keys(Lead::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('status', 'Lead updated.');
    }

    public function destroy(Lead $lead)
    {
        $lead->delete();

        return redirect()->route('admin.leads.index')->with('status', 'Lead deleted.');
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request)->latest();

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Date', 'Type', 'Status', 'Name', 'Email', 'Phone', 'Project', 'Budget', 'Package', 'Message', 'Source URL', 'UTM']);
            $query->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $l) {
                    fputcsv($out, array_map([self::class, 'csvSafe'], [
                        $l->id, $l->created_at?->toDateTimeString(), $l->type, $l->status, $l->name, $l->email, $l->phone,
                        $l->project_type, $l->budget, $l->package_slug, $l->message, $l->source_url, $l->utm ? json_encode($l->utm) : '',
                    ]));
                }
            });
            fclose($out);
        }, 'leads-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Neutralise spreadsheet formula injection. */
    public static function csvSafe(mixed $v): string
    {
        $v = (string) $v;

        return $v !== '' && str_contains('=+-@', $v[0]) ? "'".$v : $v;
    }

    private function filtered(Request $request): Builder
    {
        return Lead::query()
            ->when($request->query('status'), fn ($q, $s) => $q->where('status', $s), fn ($q) => $q->where('status', '!=', 'spam'))
            ->when($request->query('type'), fn ($q, $t) => $q->where('type', $t))
            ->when(trim((string) $request->query('q')), function ($q, $term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('phone', 'like', $like)->orWhere('message', 'like', $like));
            });
    }
}
