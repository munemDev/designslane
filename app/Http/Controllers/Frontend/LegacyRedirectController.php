<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/** 301s for the reference site's *.php URLs. */
class LegacyRedirectController extends Controller
{
    private const MAP = [
        'index' => 'home',
        'about' => 'about',
        'ai-agent' => 'ai-agent',
        'portfolio' => 'portfolio',
        'pricing' => 'pricing',
        'reviews' => 'reviews',
        'contact' => 'contact',
        'thank-you' => 'thank-you',
        'logo-design' => ['services.show', 'logo-design'],
        'web-design' => ['services.show', 'web-design'],
        'animated-videos' => ['services.show', 'animated-videos'],
        'privacy-policy' => ['legal', 'privacy-policy'],
        'terms-and-condition' => ['legal', 'terms-and-conditions'],
        'terms-and-conditions' => ['legal', 'terms-and-conditions'],
        'refund-policy' => ['legal', 'refund-policy'],
        'cancellation-policy' => ['legal', 'cancellation-policy'],
    ];

    public function handle(Request $request, string $legacy)
    {
        if ($legacy === 'web-step') {
            return redirect()->route('brief.start', array_filter(['business_name' => $request->query('business_name')]), 301);
        }

        $target = self::MAP[$legacy] ?? abort(404);
        [$name, $param] = is_array($target) ? $target : [$target, null];

        return redirect()->route($name, $param, 301);
    }
}
