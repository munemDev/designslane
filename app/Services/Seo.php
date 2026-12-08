<?php

namespace App\Services;

use App\Models\SeoMetadata;
use Illuminate\Support\Facades\Cache;
use Throwable;

/**
 * Per-request SEO state. Controllers call set(); the admin can override any
 * path's title/description/OG image via the seo_metadata table.
 *
 * Structured data is emitted as one linked JSON-LD @graph (Organization → WebSite →
 * WebPage → BreadcrumbList, plus FAQPage / Service / offers where a page has them)
 * so search engines and answer engines can read who we are, what each page is and
 * which questions it answers.
 */
class Seo
{
    private array $data = [];

    private array $breadcrumbs = [];

    private array $schemas = [];

    private array $faqs = [];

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
        unset($schema['@context']); // the graph carries a single @context
        $this->schemas[] = $schema;

        return $this;
    }

    /** Question/answer pairs shown on the page, published as FAQPage (AEO). */
    public function faqs(iterable $faqs): static
    {
        foreach ($faqs as $faq) {
            $q = trim(strip_tags((string) data_get($faq, 'question')));
            $a = trim(strip_tags((string) data_get($faq, 'answer')));
            if ($q !== '' && $a !== '') {
                $this->faqs[$q] = $a;
            }
        }

        return $this;
    }

    /** Robots policy: noindex everywhere unless SITE_INDEXABLE is on in production. */
    public static function indexable(): bool
    {
        return (bool) site('indexable') && app()->isProduction();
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

        $brand = site('brand_name');
        $title = $override['title'] ?? $this->data['title'] ?? $brand;
        $fullTitle = str_contains($title, $brand) ? $title : $title.site('seo_title_suffix');
        $noindex = ! self::indexable() || ($override['noindex'] ?? false) || ($this->data['noindex'] ?? false);
        $description = $override['description'] ?? $this->data['description'] ?? site('seo_description');
        $imagePath = $override['og_image'] ?? $this->data['image'] ?? site('og_image');
        $canonical = $this->data['canonical'] ?? url()->current();
        $dims = img_dims($imagePath);
        preg_match_all('/(width|height)="(\d+)"/', $dims, $m);

        return [
            'title' => $fullTitle,
<<<<<<< HEAD
            'description' => $description,
            'image' => site_asset($imagePath),
            'image_width' => $m[2][0] ?? null,
            'image_height' => $m[2][1] ?? null,
            'image_alt' => $this->data['image_alt'] ?? $title,
            'canonical' => $canonical,
            'robots' => $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
=======
            'description' => $override['description'] ?? $this->data['description'] ?? site('seo_description'),
            'image' => site_asset($override['og_image'] ?? $this->data['image'] ?? site('og_image')),
            'canonical' => $this->data['canonical'] ?? url()->current(),
            'robots' => $noindex ? 'noindex, nofollow' : 'index, follow, max-image-preview:large',
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
            'type' => $this->data['type'] ?? 'website',
            'locale' => str_replace('-', '_', app()->getLocale() === 'en' ? 'en_US' : app()->getLocale()),
            'breadcrumbs' => $this->breadcrumbs,
            'schemas' => [[
                '@context' => 'https://schema.org',
                '@graph' => array_values(array_filter(array_merge(
                    [$this->organizationSchema(), $this->websiteSchema(), $this->webPageSchema($fullTitle, $description, $canonical, site_asset($imagePath))],
                    $this->breadcrumbSchema($canonical),
                    $this->faqSchema($canonical),
                    $this->schemas,
                ))),
            ]],
        ];
    }

    public static function orgId(): string
    {
        return url('/').'#organization';
    }

    private function organizationSchema(): array
    {
        $sameAs = array_values(array_filter([site('social_facebook'), site('social_instagram'), site('social_linkedin'), site('social_x'), site('social_youtube'), site('social_behance')]));

        return array_filter([
            '@type' => 'Organization',
            '@id' => self::orgId(),
            'name' => site('brand_name'),
            'description' => site('seo_description'),
            'slogan' => site('tagline'),
            'url' => url('/'),
            'logo' => array_filter(['@type' => 'ImageObject', 'url' => site_asset(site('logo'))]),
            'image' => site_asset(site('og_image')),
            'email' => site('email'),
            'telephone' => site('phone'),
            'address' => $this->postalAddress((string) site('address')),
            'contactPoint' => array_filter([
                '@type' => 'ContactPoint',
                'contactType' => 'customer service',
                'telephone' => site('phone'),
                'email' => site('email'),
                'availableLanguage' => ['English'],
            ]),
            'knowsAbout' => ['Logo design', 'Brand identity design', 'Website design', 'Web development', 'Animated explainer videos', 'Logo animation', 'Social media design', 'AI agents'],
            'sameAs' => $sameAs ?: null,
        ]);
    }

    private function websiteSchema(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => url('/').'#website',
            'name' => site('brand_name'),
            'url' => url('/'),
            'inLanguage' => str_replace('_', '-', app()->getLocale()),
            'publisher' => ['@id' => self::orgId()],
        ];
    }

    private function webPageSchema(string $title, string $description, string $canonical, string $image): array
    {
        return array_filter([
            '@type' => $this->data['page_type'] ?? 'WebPage',
            '@id' => $canonical.'#webpage',
            'url' => $canonical,
            'name' => $title,
            'description' => $description,
            'inLanguage' => str_replace('_', '-', app()->getLocale()),
            'isPartOf' => ['@id' => url('/').'#website'],
            'about' => ['@id' => self::orgId()],
            'primaryImageOfPage' => $image ? ['@type' => 'ImageObject', 'url' => $image] : null,
            'breadcrumb' => $this->breadcrumbs ? ['@id' => $canonical.'#breadcrumb'] : null,
            // Voice assistants / answer engines: the page headline and its intro answer "what is this page?"
            'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['h1', '.page-hero__lead', '.hero__lead']],
        ]);
    }

    private function breadcrumbSchema(string $canonical): array
    {
        if (! $this->breadcrumbs) {
            return [];
        }
        $i = 0;
        $items = ['Home' => url('/')] + $this->breadcrumbs;
        $last = array_key_last($items);

        return [[
            '@type' => 'BreadcrumbList',
            '@id' => $canonical.'#breadcrumb',
            'itemListElement' => collect($items)->map(fn ($url, $label) => array_filter([
                '@type' => 'ListItem', 'position' => ++$i, 'name' => $label,
                // The current page is the last crumb; give it its own URL so the trail is complete.
                'item' => $url ?? ($label === $last ? $canonical : null),
            ]))->values()->all(),
        ]];
    }

    private function faqSchema(string $canonical): array
    {
        if (! $this->faqs) {
            return [];
        }

        return [[
            '@type' => 'FAQPage',
            '@id' => $canonical.'#faq',
            'isPartOf' => ['@id' => $canonical.'#webpage'],
            'mainEntity' => collect($this->faqs)->map(fn ($a, $q) => [
                '@type' => 'Question',
                'name' => $q,
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $a],
            ])->values()->all(),
        ]];
    }

    /** "560 Montgomery Street, San Francisco, CA 94111" → PostalAddress; null when it can't be parsed. */
    private function postalAddress(string $address): ?array
    {
        if (! preg_match('/^(.+?),\s*([^,]+?),\s*([A-Z]{2})\s+(\d{5}(?:-\d{4})?)$/', trim($address), $m)) {
            return null;
        }

        return [
            '@type' => 'PostalAddress',
            'streetAddress' => $m[1],
            'addressLocality' => $m[2],
            'addressRegion' => $m[3],
            'postalCode' => $m[4],
            'addressCountry' => 'US',
        ];
    }
}
