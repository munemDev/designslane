<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Mail\BriefConfirmation;
use App\Mail\BriefReceived;
use App\Models\Brief;
use App\Services\BriefWizard;
use App\Services\LeadRecorder;
use App\Services\Seo;
use App\Services\SpamGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * Logo maker brief: six one-question screens on a single page (company, slogan, industry,
 * five words, email, phone). Without JavaScript every question shows as one plain form.
 */
class BriefController extends Controller
{
    public function __construct(private BriefWizard $wizard) {}

    /** Entry point from the homepage hero (`?business_name=`): with a name filled in we open on the slogan. */
    public function start(Request $request, Seo $seo)
    {
        $seo->set(['title' => 'Logo Maker — Start Your Design Brief', 'description' => 'Answer six quick questions about your business and our designers will create custom logo concepts for you.']);

        $name = mb_substr(trim((string) $request->query('business_name')), 0, 120);
        $stage = (string) $request->query('business_stage');

        return view('brief.quick', [
            'steps' => BriefWizard::QUICK_STEPS,
            'industries' => BriefWizard::industries(),
            'dialCodes' => BriefWizard::DIAL_CODES,
            'prefill' => $name,
            'stage' => array_key_exists($stage, BriefWizard::BUSINESS_STAGES) ? $stage : null,
            'startStep' => $name !== '' ? 2 : 1,
        ]);
    }

    public function create(Request $request)
    {
        $data = $request->validate($this->wizard->quickRules(), $this->wizard->messages());

        // Bots get the same redirect as people, but nothing is stored or emailed.
        if (SpamGuard::isSpam($request)) {
            return redirect()->route('thank-you');
        }

        $clean = fn ($v) => is_string($v) && trim($v) !== '' ? trim($v) : null;
        $phone = $clean($data['phone'] ?? null);

        $brief = Brief::query()->create([
            'session_id' => $request->session()->getId(),
            'status' => 'submitted',
            'current_step' => count(BriefWizard::QUICK_STEPS),
            'furthest_step' => count(BriefWizard::QUICK_STEPS),
            'business_name' => $clean($data['business_name']),
            'business_stage' => $data['business_stage'] ?? null,
            'slogan' => $clean($data['slogan'] ?? null),
            'industry' => $clean($data['industry'] ?? null),
            'keyword' => $clean($data['keyword']),
            'email' => strtolower(trim($data['email'])),
            'phone' => $phone ? trim(($data['phone_code'] ?? '').' '.$phone) : null,
            'source_url' => mb_substr((string) $request->headers->get('referer'), 0, 500) ?: null,
            'utm' => LeadRecorder::parseUtm($request->input('utm')),
            'ip' => $request->ip(),
            'submitted_at' => now(),
        ]);

        try {
            Mail::to(site('lead_notify_email'))->queue(new BriefReceived($brief));
            Mail::to($brief->email)->queue(new BriefConfirmation($brief));
        } catch (Throwable $e) {
            Log::error('Brief notification failed', ['brief' => $brief->id, 'error' => $e->getMessage()]);
        }

        $request->session()->put('brief.completed', $brief->uuid);

        return redirect()->route('thank-you');
    }
}
