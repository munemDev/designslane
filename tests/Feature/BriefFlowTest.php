<?php

namespace Tests\Feature;

use App\Mail\BriefConfirmation;
use App\Mail\BriefReceived;
use App\Models\Brief;
use App\Services\BriefWizard;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class BriefFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ContentSeeder::class;

    protected $seed = true;

    /** A complete, human-looking submission (the spam timer token is backdated). */
    private function answers(array $overrides = []): array
    {
        return array_merge([
            'business_name' => 'Acme Bakery',
            'slogan' => 'Baked fresh daily',
            'industry' => array_key_first(BriefWizard::industries()),
            'keyword' => 'Fresh local friendly organic bakery',
            'email' => 'Jane@Example.com',
            'phone_code' => '+44',
            'phone' => '7700 900123',
            '_started' => encrypt(now()->subMinute()->timestamp),
            'website' => '',
        ], $overrides);
    }

    public function test_brief_page_shows_six_questions_and_prefills_the_hero_name(): void
    {
        $this->get('/logo-maker?business_name=Acme+Bakery')
            ->assertOk()
            ->assertSee('data-start="2"', false)
            ->assertSee('value="Acme Bakery"', false)
            ->assertSee('five words', false)
            ->assertSee('phone number', false);
    }

    public function test_full_brief_is_stored_and_emailed(): void
    {
        Mail::fake();

        $this->post('/logo-maker', $this->answers())->assertRedirect(route('thank-you'));

        $brief = Brief::query()->sole();
        $this->assertSame('submitted', $brief->status);
        $this->assertSame('jane@example.com', $brief->email);
        $this->assertSame('+44 7700 900123', $brief->phone);
        $this->assertSame('Baked fresh daily', $brief->slogan);
        $this->assertNotNull($brief->submitted_at);
        Mail::assertQueued(BriefReceived::class);
        Mail::assertQueued(BriefConfirmation::class);

        $this->get(route('thank-you'))->assertOk()->assertSee('Acme Bakery');
    }

    public function test_optional_questions_can_be_left_blank(): void
    {
        Mail::fake();

        $this->post('/logo-maker', $this->answers(['slogan' => '', 'industry' => '', 'phone' => '']))->assertRedirect(route('thank-you'));

        $brief = Brief::query()->sole();
        $this->assertNull($brief->slogan);
        $this->assertNull($brief->industry);
        $this->assertNull($brief->phone);
    }

    public function test_business_stage_from_the_homepage_popup_is_carried_and_stored(): void
    {
        $this->get('/logo-maker?business_name=Acme&business_stage=existing')
            ->assertOk()->assertSee('name="business_stage" value="existing"', false);
        $this->get('/logo-maker?business_name=Acme&business_stage=bogus')
            ->assertOk()->assertSee('name="business_stage" value=""', false);

        Mail::fake();
        $this->post('/logo-maker', $this->answers(['business_stage' => 'new']))->assertRedirect(route('thank-you'));
        $this->assertSame('new', Brief::query()->latest('id')->value('business_stage'));

        $this->post('/logo-maker', $this->answers(['business_stage' => 'bogus']))->assertSessionHasErrors('business_stage');
    }

    public function test_pages_are_noindex_nofollow_until_the_site_is_made_indexable(): void
    {
        $this->get('/')->assertHeader('X-Robots-Tag', 'noindex, nofollow')->assertSee('content="noindex, nofollow"', false);
        $this->get('/robots.txt')->assertSee('Disallow: /');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('/logo-maker');
    }

    public function test_required_answers_are_validated(): void
    {
        $this->post('/logo-maker', $this->answers(['business_name' => '', 'keyword' => '', 'email' => 'not-an-email']))
            ->assertSessionHasErrors(['business_name', 'keyword', 'email']);
        $this->assertSame(0, Brief::query()->count());
    }

    public function test_bots_are_redirected_without_storing_anything(): void
    {
        Mail::fake();

        $this->post('/logo-maker', $this->answers(['website' => 'http://spam.example']))->assertRedirect(route('thank-you'));
        $this->post('/logo-maker', $this->answers(['_started' => encrypt(now()->timestamp)]))->assertRedirect(route('thank-you'));

        $this->assertSame(0, Brief::query()->count());
        Mail::assertNothingQueued();
    }

    public function test_old_step_urls_redirect_to_the_brief(): void
    {
        $this->get('/logo-maker/some-uuid/step/3')->assertRedirect(route('brief.start'));
    }
}
