<?php

namespace App\Services;

use Illuminate\Http\Request;
use Throwable;

/** Honeypot + minimum fill time. Avoids third-party CAPTCHA keys. */
class SpamGuard
{
    public const MIN_SECONDS = 3;

    public static function isSpam(Request $request): bool
    {
        if (filled($request->input('website'))) {
            return true;
        }

        try {
            $started = (int) decrypt((string) $request->input('_started'));
        } catch (Throwable) {
            return true; // missing / tampered token
        }

        return (now()->timestamp - $started) < self::MIN_SECONDS;
    }
}
