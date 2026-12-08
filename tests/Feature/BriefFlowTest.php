<?php

namespace Tests\Feature;

use App\Mail\BriefConfirmation;
use App\Mail\BriefReceived;
use App\Models\Brief;
use App\Services\BriefWizard;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BriefFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ContentSeeder::class;

    protected $seed = true;

    private function startBrief(): Brief
    {
        $this->post('/logo-maker', ['business_name' => 'Acme Bakery', 'industry' => array_key_first(BriefWizard::industries())])
            ->assertRedirect();

        return Brief::query()->sole();
    }

    public function test_step_one_requires_a_business_name(): void
    {
        $this->post('/logo-maker', [])->assertSessionHasErrors('business_name');
        $this->assertDatabaseCount('briefs', 0);
    }

    public function test_full_brief_can_be_completed(): void
    {
        Mail::fake();
        Storage::fake('local');

        $brief = $this->startBrief();
        $url = fn ($step) => "/logo-maker/{$brief->uuid}/step/{$step}";

        $this->post($url(2), ['logo_types' => [array_key_first(BriefWizard::LOGO_TYPES)]])->assertRedirect($url(3));
        $this->post($url(3), ['styles' => [array_key_first(BriefWizard::STYLES)]])->assertRedirect($url(4));
        $this->post($url(4), ['custom_colors' => '#196BFF, navy'])->assertRedirect($url(5));
        $this->post($url(5), [])->assertRedirect($url(6));
        $this->post($url(6), ['target_audience' => 'Local families'])->assertRedirect($url(7));
        $this->post($url(7), ['uploads' => [UploadedFile::fake()->image('ref.png')]])->assertRedirect($url(8));
        $this->post($url(8), ['name' => 'Jane', 'email' => 'jane@example.com'])->assertRedirect($url(9));
        $this->post($url(9), ['terms_accepted' => '1'])->assertRedirect(route('thank-you'));

        $brief->refresh();
        $this->assertSame('submitted', $brief->status);
        $this->assertNotNull($brief->submitted_at);
        $this->assertCount(1, $brief->attachments);
        Storage::disk('local')->assertExists($brief->attachments->first()->path);
        Mail::assertQueued(BriefReceived::class);
        Mail::assertQueued(BriefConfirmation::class);

        // A finished brief cannot be submitted twice.
        $this->post($url(9), ['terms_accepted' => '1'])->assertRedirect(route('thank-you'));
        Mail::assertQueued(BriefReceived::class, 1);
    }

    public function test_skip_brief_jumps_to_contact_and_is_marked_skipped(): void
    {
        Mail::fake();

        $brief = $this->startBrief();

        $this->post("/logo-maker/{$brief->uuid}/skip")->assertRedirect("/logo-maker/{$brief->uuid}/step/8");
        $this->post("/logo-maker/{$brief->uuid}/step/8", ['name' => 'Jane', 'email' => 'jane@example.com'])->assertRedirect();
        $this->post("/logo-maker/{$brief->uuid}/step/9", ['terms_accepted' => '1'])->assertRedirect(route('thank-you'));

        $this->assertSame('skipped', $brief->refresh()->status);
        $this->assertNotNull($brief->skipped_at);
    }

    public function test_cannot_jump_ahead_of_furthest_step(): void
    {
        $brief = $this->startBrief();

        $this->get("/logo-maker/{$brief->uuid}/step/9")->assertRedirect("/logo-maker/{$brief->uuid}/step/2");
    }

    public function test_draft_is_private_to_the_session_that_created_it(): void
    {
        $brief = $this->startBrief();

        $this->flushSession();
        $this->get("/logo-maker/{$brief->uuid}/step/2")->assertNotFound();
    }

    public function test_returning_visitor_resumes_their_draft(): void
    {
        $brief = $this->startBrief();

        $this->get('/logo-maker')->assertRedirect("/logo-maker/{$brief->uuid}/step/{$brief->current_step}");
    }
}
