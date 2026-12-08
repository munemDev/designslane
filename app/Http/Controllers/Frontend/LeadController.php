<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLeadRequest;
use App\Services\LeadRecorder;
use App\Services\SpamGuard;

class LeadController extends Controller
{
    public function store(StoreLeadRequest $request, LeadRecorder $recorder)
    {
        $spam = SpamGuard::isSpam($request);
        $recorder->record($request->validated(), $request, $spam);

        $message = 'Thank you! Your brief has been received. We’ll reply with a tailored proposal within 24 hours.';

        if ($request->wantsJson()) {
            return response()->json(['status' => 'success', 'message' => $message]);
        }

        return back()->with('lead_success', $message);
    }
}
