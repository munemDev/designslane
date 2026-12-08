<?php

use App\Services\Settings;

if (! function_exists('site')) {
    /** Read a site/brand setting (config/site.php overridden by admin settings). */
    function site(?string $key = null, mixed $default = null): mixed
    {
        $settings = app(Settings::class);

        return $key === null ? $settings : $settings->get($key, $default);
    }
}

if (! function_exists('site_asset')) {
    /** Resolve a setting path that may be absolute URL or public-relative path. */
    function site_asset(?string $path): string
    {
        if (! $path) {
            return '';
        }

        return preg_match('#^https?://#', $path) ? $path : asset(ltrim($path, '/'));
    }
}
