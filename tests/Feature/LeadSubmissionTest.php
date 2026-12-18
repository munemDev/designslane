<?php

namespace Tests\Feature;

use App\Mail\LeadConfirmation;
use App\Mail\LeadReceived;
use App\Models\Lead;
use App\Models\Package;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class LeadSubmissionTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ContentSeeder::class;

    protected $seed = true;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Jane Tester',
            'email' => 'Jane@Example.com',
            'phone' => '+1 (555) 123-4567',
            'project_type' => Lead::PROJECT_TYPES[0],
            'budget' => Lead::BUDGETS[1],
            'message' => 'We need a new logo for our bakery.',
            'source_url' => 'http://localhost/logo-design',
            'utm' => json_encode(['utm_source' => 'google', 'utm_campaign' => 'spring', 'evil' => 'x']),
            'website' => '',
            '_started' => encrypt(now()->subSeconds(30)->timestamp),
        ], $overrides);
    }

    public function test_valid_lead_is_stored_and_emails_are_queued(): void
    {
        Mail::fake();

        $this->from('/contact')->post('/leads', $this->payload())
            ->assertRedirect('/contact')
            ->assertSessionHas('lead_success');

        $lead = Lead::query()->sole();
        $this->assertSame('new', $lead->status);
        $this->assertSame('jane@example.com', $lead->email);
        $this->assertSame('google', $lead->utm['utm_source']);
        $this->assertArrayNotHasKey('evil', $lead->utm);

        Mail::assertQueued(LeadReceived::class);
        Mail::assertQueued(LeadConfirmation::class, fn ($m) => $m->hasTo('jane@example.com'));
    }

    public function test_json_submission_returns_success_payload(): void
    {
        Mail::fake();

        $this->postJson('/leads', $this->payload())->assertOk()->assertJson(['status' => 'success']);
    }

    public function test_invalid_lead_returns_field_errors_and_stores_nothing(): void
    {
        $this->postJson('/leads', $this->payload(['email' => 'not-an-email', 'phone' => 'abc', 'budget' => 'free']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'phone', 'budget']);

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_honeypot_submission_is_flagged_as_spam_without_email(): void
    {
        Mail::fake();

        $this->post('/leads', $this->payload(['website' => 'http://spam.example']));

        $this->assertSame('spam', Lead::query()->sole()->status);
        Mail::assertNothingQueued();
    }

    public function test_too_fast_submission_is_flagged_as_spam(): void
    {
        Mail::fake();

        $this->post('/leads', $this->payload(['_started' => encrypt(now()->timestamp)]));

        $this->assertSame('spam', Lead::query()->sole()->status);
        Mail::assertNothingQueued();
    }

    public function test_unknown_package_slug_is_rejected(): void
    {
        $this->postJson('/leads', $this->payload(['package_slug' => 'made-up-package']))
            ->assertJsonValidationErrors('package_slug');
    }

    private function order(array $overrides = []): array
    {
        return array_merge([
            'type' => 'package',
            'package_slug' => Package::query()->available()->firstOrFail()->slug,
            'name' => 'Jane Tester',
            'email' => 'jane@example.com',
            'phone' => '+1 555 123 4567',
            'website' => '',
            '_started' => encrypt(now()->subSeconds(30)->timestamp),
        ], $overrides);
    }

    public function test_package_order_needs_only_contact_details(): void
    {
        Mail::fake();
        $package = Package::query()->available()->firstOrFail();

        $response = $this->postJson('/leads', $this->order())->assertOk();
        $this->assertStringContainsString($package->label(), $response->json('message'));

        $lead = Lead::query()->sole();
        $this->assertSame(['package', 'new', $package->slug], [$lead->type, $lead->status, $lead->package_slug]);

        Mail::assertQueued(LeadReceived::class, fn ($m) => str_contains($m->envelope()->subject, 'New order') && str_contains($m->render(), $package->label()));
        Mail::assertQueued(LeadConfirmation::class, fn ($m) => str_contains($m->render(), 'No payment has been taken'));
    }

    public function test_package_order_requires_an_available_package(): void
    {
        $this->postJson('/leads', $this->order(['package_slug' => '']))->assertJsonValidationErrors('package_slug');

        $order = $this->order();
        Package::query()->where('slug', $order['package_slug'])->update(['is_active' => false]);
        $this->postJson('/leads', $order)->assertJsonValidationErrors('package_slug');

        $this->assertDatabaseCount('leads', 0);
    }

    public function test_lead_endpoint_is_rate_limited(): void
    {
        Mail::fake();

        for ($i = 0; $i < 3; $i++) {
            $this->postJson('/leads', $this->payload())->assertOk();
        }
        $this->postJson('/leads', $this->payload())->assertStatus(429);
    }
}
