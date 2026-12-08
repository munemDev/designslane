<?php

namespace App\Services;

use App\Models\SeoMetadata;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Per-request SEO state. Controllers call set(); the admin can override any
 * path's title/description/OG image via the seo_metadata table.
 */
class Seo
{
    private array $data = [];

    private array $breadcrumbs = [];

    private array $schemas = [];

    public function set(array $data): static
    {
        $this->data = array_merge($this->data, array_filter($data, fn ($v) => $v !== null));

        return $this;
    }

    public function breadcrumbs(array $items): static
    {
        $this->breadcrumbs = $items; // [label => url|null]

        return $this;
    }

    public function schema(array $schema): static
    {
        $this->schemas[] = $schema;

        return $this;
    }

    public function resolve(): array
    {
        $path = '/'.trim(request()->path(), '/');
        $path = $path === '/' ? '/' : rtrim($path, '/');

        $override = null;
        try {
            $override = Cache::remember('seo.'.md5($path), 600, fn () => SeoMetadata::query()->where('path', $path)->first()?->toArray());
        } catch (Throwable) {
        }

        $title = $override['title'] ?? $this->data['title'] ?? site('brand_name');
        $fullTitle = str_contains($title, site('brand_name')) ? $title : $title.site('seo_title_suffix');
        $noindex = ! site('indexable') || ! app()->isProduction() || ($override['noindex'] ?? false) || ($this->data['noindex'] ?? false);

        return [
            'title' => $fullTitle,
            'description' => $override['description'] ?? $this->data['description'] ?? site('seo_description'),
            'image' => site_asset($override['og_image'] ?? $this->data['image'] ?? site('og_image')),
            'canonical' => $this->data['canonical'] ?? url()->current(),
            'robots' => $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large',
            'type' => $this->data['type'] ?? 'website',
            'breadcrumbs' => $this->breadcrumbs,
            'schemas' => array_merge([$this->organizationSchema()], $this->breadcrumbSchema(), $this->schemas),
        ];
    }

    private function organizationSchema(): array
    {
        $sameAs = array_values(array_filter([site('social_facebook'), site('social_instagram'), site('social_linkedin'), site('social_x'), site('social_youtube'), site('social_behance')]));

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => site('brand_name'),
            'url' => url('/'),
            'logo' => site_asset(site('logo')),
            'email' => site('email'),
            'telephone' => site('phone'),
            'sameAs' => $sameAs ?: null,
        ]);
    }

    private function breadcrumbSchema(): array
    {
        if (! $this->breadcrumbs) {
            return [];
        }
        $i = 0;

        return [[
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect(['Home' => url('/')] + $this->breadcrumbs)->map(fn ($url, $label) => array_filter([
                '@type' => 'ListItem', 'position' => ++$i, 'name' => $label, 'item' => $url,
            ]))->values()->all(),
        ]];
    }
}
