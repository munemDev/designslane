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

if (! function_exists('img_dims')) {
    /**
     * width="" height="" attributes for a public image, read from the file once and cached.
     * Reserves layout space so images don't shift content as they load (CLS). Empty when unknown.
     */
    function img_dims(?string $path): string
    {
        if (! $path || preg_match('#^https?://#', $path)) {
            return '';
        }
        $file = public_path(ltrim(parse_url($path, PHP_URL_PATH) ?? '', '/'));

        static $memo = [];
        if (! array_key_exists($file, $memo)) {
            $memo[$file] = rescue(fn () => \Illuminate\Support\Facades\Cache::remember('img.dims.'.md5($file.'|'.@filemtime($file)), 86400, function () use ($file) {
                $size = is_file($file) ? @getimagesize($file) : false;

                return $size ? [$size[0], $size[1]] : [];
            }), [], false);
        }

        return $memo[$file] ? 'width="'.$memo[$file][0].'" height="'.$memo[$file][1].'"' : '';
    }
}
