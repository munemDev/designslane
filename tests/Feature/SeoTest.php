<?php

namespace Tests\Feature;

use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ContentSeeder::class;

    protected $seed = true;

    /** @return array<int, array<string, mixed>> the page's JSON-LD @graph nodes */
    private function graph(string $path): array
    {
        $html = $this->get($path)->assertOk()->getContent();
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $this->assertCount(1, $m[1], 'one JSON-LD block per page');
        $data = json_decode($m[1][0], true, flags: JSON_THROW_ON_ERROR);

        return $data['@graph'];
    }

    private function types(string $path): array
    {
        return array_column($this->graph($path), '@type');
    }

    public function test_every_page_is_noindex_nofollow_while_not_indexable(): void
    {
        foreach (['/', '/pricing', '/logo-maker', '/privacy-policy', '/sitemap.xml', '/llms.txt', '/robots.txt'] as $path) {
            $this->get($path)->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        }
        $this->get('/logo-maker')->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_indexable_production_site_allows_indexing_and_ai_crawlers(): void
    {
        config(['site.indexable' => true]);
        $this->app['env'] = 'production';

        $this->get('/')->assertHeaderMissing('X-Robots-Tag')->assertSee('index, follow, max-image-preview:large', false);
        $this->get('/thank-you')->assertHeader('X-Robots-Tag', 'noindex, nofollow');
        $this->get('/robots.txt')
            ->assertSee('User-agent: GPTBot', false)
            ->assertSee('Disallow: /admin', false)
            ->assertSee('Sitemap: ', false)
            ->assertDontSee("Disallow: /\n", false);
    }

    public function test_structured_data_graph(): void
    {
        $this->assertSame(['Organization', 'WebSite', 'WebPage', 'FAQPage'], $this->types('/'));
        $this->assertContains('FAQPage', $this->types('/pricing'));
        $this->assertContains('OfferCatalog', $this->types('/pricing'));
        $this->assertContains('ContactPage', $this->types('/contact'));
        $this->assertContains('AboutPage', $this->types('/about'));

        $service = collect($this->graph('/logo-design'))->firstWhere('@type', 'Service');
        $this->assertSame(49, $service['offers']['lowPrice']);
        $this->assertSame(url('/').'#organization', $service['provider']['@id']);

        $crumbs = collect($this->graph('/logo-design'))->firstWhere('@type', 'BreadcrumbList')['itemListElement'];
        foreach ($crumbs as $crumb) {
            $this->assertArrayHasKey('item', $crumb, 'every breadcrumb needs a URL');
        }
    }

    public function test_social_meta_and_clean_legal_titles(): void
    {
        $this->get('/terms-and-conditions')
            ->assertSee('<title>Terms and Conditions | Designslane</title>', false)
            ->assertSee('property="og:image:alt"', false)
            ->assertSee('name="twitter:title"', false);
    }

    public function test_llms_txt_summarises_services_and_prices(): void
    {
        $this->get('/llms.txt')
            ->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# Designslane')
            ->assertSee('## Services')
            ->assertSee('$49');
    }
}
