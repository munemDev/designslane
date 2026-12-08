<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brief;
use App\Models\BriefAttachment;
use App\Services\BriefWizard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BriefController extends Controller
{
    public const STATUSES = ['submitted' => 'Submitted', 'skipped' => 'Skipped brief', 'draft' => 'Unfinished draft'];

    public function index(Request $request)
    {
        $status = $request->query('status');
        $briefs = Brief::query()
            ->when($status, fn ($q, $s) => $q->where('status', $s), fn ($q) => $q->whereIn('status', ['submitted', 'skipped']))
            ->when($request->query('review'), fn ($q, $r) => $q->where('review_status', $r))
            ->when(trim((string) $request->query('q')), function ($q, $term) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
                $q->where(fn ($w) => $w->where('business_name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('name', 'like', $like));
            })
            ->withCount('attachments')
            ->latest('updated_at')->paginate(25)->withQueryString();

        return view('admin.briefs.index', [
            'briefs' => $briefs,
            'counts' => Brief::query()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
        ]);
    }

    public function show(Brief $brief, BriefWizard $wizard)
    {
        $brief->load('attachments');

        return view('admin.briefs.show', ['brief' => $brief, 'summary' => $wizard->summary($brief), 'steps' => BriefWizard::STEPS]);
    }

    public function update(Request $request, Brief $brief)
    {
        $brief->forceFill($request->validate([
            'review_status' => ['required', Rule::in(array_keys(Brief::REVIEW_STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
        ]))->save();

        return back()->with('status', 'Brief updated.');
    }

    public function destroy(Brief $brief)
    {
        foreach ($brief->attachments as $a) {
            Storage::disk('local')->delete($a->path);
        }
        $brief->delete();

        return redirect()->route('admin.briefs.index')->with('status', 'Brief deleted.');
    }

    public function download(Brief $brief, BriefAttachment $attachment)
    {
        abort_unless($attachment->brief_id === $brief->id && Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->download($attachment->path, $attachment->original_name);
    }
}
