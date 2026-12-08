<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Site settings: config/site.php defaults overridden by rows in `settings`.
 */
class Settings
{
    private const CACHE_KEY = 'site.settings';

    private ?array $values = null;

    public function all(): array
    {
        if ($this->values !== null) {
            return $this->values;
        }

        $stored = [];
        try {
            $stored = Cache::rememberForever(self::CACHE_KEY, fn () => Schema::hasTable('settings')
                ? Setting::query()->pluck('value', 'key')->all()
                : []);
        } catch (Throwable) {
            // DB not reachable (e.g. during install) – fall back to config.
        }

        $stored = array_filter($stored, fn ($v) => $v !== null && $v !== '');

        return $this->values = array_merge(config('site', []), $stored);
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->all()[$key] ?? $default;
    }

    public function put(array $values): void
    {
        foreach ($values as $key => $value) {
            Setting::query()->updateOrCreate(['key' => $key], ['value' => $value, 'group' => self::groupFor($key)]);
        }
        $this->flush();
    }

    public function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->values = null;
    }

    public static function groupFor(string $key): string
    {
        return match (true) {
            str_starts_with($key, 'social_') => 'social',
            str_starts_with($key, 'seo_') || $key === 'og_image' => 'seo',
            in_array($key, ['email', 'phone', 'phone_secondary', 'whatsapp', 'address', 'address_secondary', 'response_time', 'lead_notify_email'], true) => 'contact',
            in_array($key, ['order_checkout_url', 'blog_url', 'zopim_key', 'gtm_id', 'meta_pixel_id', 'currency'], true) => 'integrations',
            default => 'brand',
        };
    }

    /** Admin form definition: key => [label, type, help]. */
    public static function schema(): array
    {
        return [
            'brand' => [
                'brand_name' => ['Brand name', 'text'],
                'tagline' => ['Tagline', 'text'],
                'logo' => ['Logo (dark on light) path', 'text', 'Path under /public or full URL'],
                'logo_white' => ['Logo (light on dark) path', 'text'],
                'favicon' => ['Favicon path', 'text'],
                'color_primary' => ['Primary colour', 'color'],
                'color_accent' => ['Accent colour', 'color'],
                'color_ink' => ['Ink / dark colour', 'color'],
                'footer_blurb' => ['Footer text', 'textarea'],
                'copyright' => ['Copyright text', 'text'],
            ],
            'contact' => [
                'email' => ['Public email', 'email'],
                'phone' => ['Primary phone', 'text'],
                'phone_secondary' => ['Secondary phone', 'text'],
                'whatsapp' => ['WhatsApp number (international, digits only)', 'text'],
                'address' => ['Primary address', 'text'],
                'address_secondary' => ['Secondary address', 'text'],
                'response_time' => ['Response time note', 'text'],
                'lead_notify_email' => ['Send new lead alerts to', 'email'],
            ],
            'social' => [
                'social_facebook' => ['Facebook URL', 'url'],
                'social_instagram' => ['Instagram URL', 'url'],
                'social_linkedin' => ['LinkedIn URL', 'url'],
                'social_x' => ['X / Twitter URL', 'url'],
                'social_youtube' => ['YouTube URL', 'url'],
                'social_behance' => ['Behance URL', 'url'],
            ],
            'integrations' => [
                'currency' => ['Currency code', 'text'],
                'order_checkout_url' => ['Checkout URL template', 'text', 'Buy Now redirects here; {slug} is replaced by the package slug'],
                'blog_url' => ['Blog URL', 'url'],
                'zopim_key' => ['Zendesk/Zopim chat key', 'text', 'Leave empty to disable live chat'],
                'gtm_id' => ['Google Tag Manager ID', 'text'],
                'meta_pixel_id' => ['Meta Pixel ID', 'text'],
            ],
            'seo' => [
                'seo_title_suffix' => ['Title suffix', 'text'],
                'seo_description' => ['Default meta description', 'textarea'],
                'og_image' => ['Default social share image path', 'text'],
            ],
        ];
    }
}
