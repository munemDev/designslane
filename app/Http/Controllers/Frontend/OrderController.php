<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

/**
 * "Start now" opens the order popup on the page itself. Direct /order links (old links, no JavaScript,
 * new tab) come here and continue on the pricing page, which opens the popup for that package.
 */
class OrderController extends Controller
{
    public function redirect(Request $request, ?string $slug = null)
    {
        $slug ??= (string) $request->query('package');

        $package = Package::query()->available()->where('slug', $slug)->first();
        if (! $package) {
            return redirect()->route('pricing')->with('pricing_notice', 'That package is no longer available. Please choose another package below.');
        }

        return redirect()->route('pricing', ['order' => $package->slug]);
    }
}
