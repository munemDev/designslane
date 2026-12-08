<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\BriefConfirmation;
use App\Mail\BriefReceived;
use App\Models\Brief;
use App\Models\BriefAttachment;
use App\Models\PortfolioItem;
use App\Services\BriefWizard;
use App\Services\LeadRecorder;
use App\Services\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BriefController extends Controller
{
    private const SESSION_KEY = 'brief.draft';

    public function __construct(private BriefWizard $wizard) {}

    /** Entry point from the homepage hero (`?business_name=`). Resumes an existing draft. */
    public function start(Request $request, Seo $seo)
    {
        $draft = $this->currentDraft($request);
        $name = trim((string) $request->query('business_name'));

        if ($draft && $name === '') {
            return redirect()->route('brief.step', [$draft, $draft->current_step]);
        }

        $seo->set(['title' => 'Logo Maker — Start Your Design Brief', 'description' => 'Answer a few quick questions about your business and our designers will create custom logo concepts for you.']);

        return view('brief.step', $this->stepData($draft ?? new Brief(['business_name' => $name]), 1) + ['prefillName' => $name ?: null]);
    }

    /** Step 1 submit for a brand-new brief. */
    public function create(Request $request)
    {
        $data = $request->validate($this->wizard->rules(1), $this->wizard->messages());

        $brief = $this->currentDraft($request);
        if (! $brief) {
            $brief = Brief::query()->create([
                'session_id' => $request->session()->getId(),
                'source_url' => mb_substr((string) $request->headers->get('referer'), 0, 500) ?: null,
                'utm' => LeadRecorder::parseUtm($request->input('utm')),
                'ip' => $request->ip(),
            ]);
            $request->session()->put(self::SESSION_KEY, $brief->uuid);
        }

        $this->wizard->save($brief, 1, $data, $request);

        return redirect()->route('brief.step', [$brief, 2]);
    }

    public function show(Request $request, Brief $brief, int $step, Seo $seo)
    {
        $this->authorizeDraft($request, $brief);
        if ($brief->isFinished()) {
            return redirect()->route('thank-you');
        }
        if ($step < 1 || $step > BriefWizard::LAST) {
            abort(404);
        }
        // Never jump past the furthest step reached; contact & review also require a business name.
        if ($step > $brief->furthest_step) {
            return redirect()->route('brief.step', [$brief, $brief->furthest_step]);
        }

        $seo->set(['title' => 'Logo Brief — '.BriefWizard::STEPS[$step]['label'], 'noindex' => true]);

        return view('brief.step', $this->stepData($brief, $step));
    }

    public function save(Request $request, Brief $brief, int $step)
    {
        $this->authorizeDraft($request, $brief);
        if ($brief->isFinished()) {
            return redirect()->route('thank-you');
        }
        abort_if($step < 1 || $step > BriefWizard::LAST, 404);

        $goingBack = $request->input('nav') === 'back';

        if ($step === BriefWizard::LAST && ! $goingBack) {
            return $this->submit($request, $brief);
        }

        if ($goingBack) {
            // Save what is valid without forcing required fields.
            $validator = validator($request->all(), $this->wizard->rules($step, lenient: true));
            $this->wizard->save($brief, $step, collect($validator->valid())->only(array_keys($this->wizard->rules($step)))->all(), $request);

            return redirect()->route('brief.step', [$brief, max(1, $step - 1)]);
        }

        $data = $request->validate($this->wizard->rules($step), $this->wizard->messages());
        $this->wizard->save($brief, $step, $data, $request);

        if ($request->input('return') === 'review' && $brief->furthest_step >= BriefWizard::LAST) {
            return redirect()->route('brief.step', [$brief, BriefWizard::LAST]);
        }
        if ($request->input('nav') === 'stay') {
            return redirect()->route('brief.step', [$brief, $step])->with('brief_saved', 'Your answers are saved.');
        }

        return redirect()->route('brief.step', [$brief, $step + 1]);
    }

    /** Skip the optional creative questions; keeps everything already answered. */
    public function skip(Request $request, Brief $brief)
    {
        $this->authorizeDraft($request, $brief);
        if ($brief->isFinished()) {
            return redirect()->route('thank-you');
        }

        $from = (int) $request->input('from');
        if (in_array($from, BriefWizard::SKIPPABLE, true)) {
            // Save the current step's valid answers before skipping.
            $validator = validator($request->all(), $this->wizard->rules($from, lenient: true));
            $valid = collect($validator->valid())->only(array_keys($this->wizard->rules($from)))->all();
            if ($valid || $request->hasFile('uploads')) {
                $this->wizard->save($brief, $from, $valid, $request);
            }
        }

        $brief->skipped_at ??= now();
        $brief->furthest_step = max($brief->furthest_step, BriefWizard::CONTACT_STEP);
        $brief->current_step = BriefWizard::CONTACT_STEP;
        $brief->save();

        return redirect()->route('brief.step', [$brief, BriefWizard::CONTACT_STEP])
            ->with('brief_saved', 'No problem — we saved your answers. Just tell us where to reach you.');
    }

    public function removeAttachment(Request $request, Brief $brief, BriefAttachment $attachment)
    {
        $this->authorizeDraft($request, $brief);
        abort_unless($attachment->brief_id === $brief->id && ! $brief->isFinished(), 404);

        Storage::disk('local')->delete($attachment->path);
        $attachment->delete();

        return back()->with('brief_saved', 'File removed.');
    }

    private function submit(Request $request, Brief $brief)
    {
        $data = $request->validate($this->wizard->rules(BriefWizard::LAST), $this->wizard->messages());

        // Required core answers must exist even when the creative steps were skipped.
        if (! $brief->business_name) {
            return redirect()->route('brief.step', [$brief, 1])->withErrors(['business_name' => 'Please enter your business name.']);
        }
        if (! $brief->name || ! $brief->email) {
            return redirect()->route('brief.step', [$brief, BriefWizard::CONTACT_STEP])->withErrors(['email' => 'Please add your contact details.']);
        }

        $submitted = DB::transaction(function () use ($brief, $data, $request) {
            // Lock the row so a double-click cannot submit twice.
            $fresh = Brief::query()->whereKey($brief->id)->lockForUpdate()->first();
            if ($fresh->isFinished()) {
                return false;
            }
            $this->wizard->save($fresh, BriefWizard::LAST, $data, $request);
            $fresh->status = $fresh->skipped_at ? 'skipped' : 'submitted';
            $fresh->submitted_at = now();
            $fresh->save();

            return $fresh;
        });

        if ($submitted) {
            try {
                Mail::to(site('lead_notify_email'))->queue(new BriefReceived($submitted));
                Mail::to($submitted->email, $submitted->name)->queue(new BriefConfirmation($submitted));
            } catch (Throwable $e) {
                Log::error('Brief notification failed', ['brief' => $submitted->id, 'error' => $e->getMessage()]);
            }
        }

        $request->session()->forget(self::SESSION_KEY);
        $request->session()->put('brief.completed', $brief->uuid);

        return redirect()->route('thank-you');
    }

    private function stepData(Brief $brief, int $step): array
    {
        $data = [
            'brief' => $brief,
            'step' => $step,
            'meta' => BriefWizard::STEPS[$step],
            'steps' => BriefWizard::STEPS,
            'progress' => $this->wizard->progress($step),
            'skippable' => $brief->exists && in_array($step, BriefWizard::SKIPPABLE, true),
            'action' => $brief->exists ? route('brief.save', [$brief, $step]) : route('brief.create'),
        ];

        return $data + match ($step) {
            1 => ['industries' => BriefWizard::industries()],
            3 => ['previews' => BriefWizard::stylePreviews()],
            7 => ['portfolio' => PortfolioItem::query()->active()->whereHas('category', fn ($q) => $q->whereIn('slug', ['logo', 'branding']))->with('category')->limit(18)->get()],
            9 => ['summary' => $this->wizard->summary($brief->load('attachments')), 'packages' => BriefWizard::packages()],
            default => [],
        };
    }

    private function currentDraft(Request $request): ?Brief
    {
        $uuid = $request->session()->get(self::SESSION_KEY);

        return $uuid ? Brief::query()->where('uuid', $uuid)->where('status', 'draft')->first() : null;
    }

    /** A draft can only be viewed/edited from the session that created it. */
    private function authorizeDraft(Request $request, Brief $brief): void
    {
        $ownsDraft = $request->session()->get(self::SESSION_KEY) === $brief->uuid;
        $justFinished = $request->session()->get('brief.completed') === $brief->uuid;
        abort_unless($ownsDraft || $justFinished, 404);
    }
}
