<?php

namespace Tests\Feature;

use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ContentSeeder::class;

    protected $seed = true;

    public static function pages(): array
    {
        return array_map(fn ($p) => [$p], [
            '/', '/logo-design', '/branding', '/web-design', '/animated-videos', '/social-digital',
            '/portfolio', '/pricing', '/about', '/contact', '/reviews', '/ai-agent', '/logo-maker',
            '/privacy-policy', '/terms-and-conditions', '/refund-policy', '/cancellation-policy',
        ]);
    }

    #[DataProvider('pages')]
    public function test_public_page_renders(string $path): void
    {
        $response = $this->get($path)->assertOk()->assertSee('Designslane', false);

        // Brand chrome must use the new name (client review quotes are left verbatim).
        $this->assertDoesNotMatchRegularExpression('/<title>[^<]*Centura|og:site_name" content="Design Centura/i', $response->getContent());

        if ($path !== '/logo-maker') {
            $response->assertSee('<link rel="canonical"', false);
        }
    }

    public function test_non_production_pages_are_noindex(): void
    {
        $this->get('/')->assertSee('noindex, nofollow', false);
    }

    public function test_unknown_page_returns_branded_404(): void
    {
        $this->get('/this-page-does-not-exist')
            ->assertNotFound()
            ->assertSee('This page took a different lane.');
    }

    public function test_inactive_service_is_hidden(): void
    {
        \App\Models\Service::query()->where('slug', 'branding')->update(['is_active' => false]);

        $this->get('/branding')->assertNotFound();
    }

    public function test_sitemap_lists_services_and_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('/logo-design', false)
            ->assertSee('/privacy-policy', false);
    }

    public function test_robots_blocks_crawlers_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
    }

    public function test_portfolio_load_more_returns_json(): void
    {
        $this->getJson('/portfolio?page=2')
            ->assertOk()
            ->assertJsonStructure(['html', 'next_page', 'total']);
    }

    public function test_legacy_php_urls_redirect_permanently(): void
    {
        $this->get('/logo-design.php')->assertStatus(301)->assertRedirect('/logo-design');
        $this->get('/privacy-policy.php')->assertStatus(301)->assertRedirect('/privacy-policy');
    }
}
