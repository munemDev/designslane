<?php

namespace App\Services;

use App\Mail\LeadConfirmation;
use App\Mail\LeadReceived;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class LeadRecorder
{
    /** Store first, then notify; a mail failure never loses the lead. */
    public function record(array $data, Request $request, bool $spam = false): Lead
    {
        $lead = DB::transaction(fn () => Lead::query()->create([
            'type' => $data['type'] ?? 'contact',
            'status' => $spam ? 'spam' : 'new',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'project_type' => $data['project_type'] ?? null,
            'budget' => $data['budget'] ?? null,
            'message' => $data['message'] ?? null,
            'nda' => (bool) ($data['nda'] ?? false),
            'package_slug' => $data['package_slug'] ?? null,
            'source_url' => $this->safeUrl($data['source_url'] ?? $request->headers->get('referer')),
            'utm' => self::parseUtm($data['utm'] ?? null),
            'ip' => $request->ip(),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 500),
        ]));

        if (! $spam) {
            $this->notify($lead);
        }

        return $lead;
    }

    private function notify(Lead $lead): void
    {
        try {
            Mail::to(site('lead_notify_email'))->queue(new LeadReceived($lead));
            Mail::to($lead->email, $lead->name)->queue(new LeadConfirmation($lead));
        } catch (Throwable $e) {
            Log::error('Lead notification failed', ['lead' => $lead->id, 'error' => $e->getMessage()]);
        }
    }

    private function safeUrl(?string $url): ?string
    {
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return mb_substr($url, 0, 500);
    }

    public static function parseUtm(?string $json): ?array
    {
        if (! $json) {
            return null;
        }
        $data = json_decode($json, true);
        if (! is_array($data)) {
            return null;
        }
        $allowed = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid', 'fbclid'];

        return collect($data)->only($allowed)->map(fn ($v) => mb_substr((string) $v, 0, 150))->filter()->all() ?: null;
    }
}
