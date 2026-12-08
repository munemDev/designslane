<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

/**
 * Buy Now hand-off. Checkout and payment live in the existing CRM (owner decision),
 * so this validates the package server-side and redirects to the configured checkout URL.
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

        $url = str_replace('{slug}', rawurlencode($package->slug), (string) site('order_checkout_url'));

        return redirect()->away($url);
    }
}
