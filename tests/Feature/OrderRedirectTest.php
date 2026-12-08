<?php

namespace Tests\Feature;

use App\Models\Package;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderRedirectTest extends TestCase
{
    use RefreshDatabase;

    protected $seeder = ContentSeeder::class;

    protected $seed = true;

    public function test_buy_now_hands_off_to_the_crm_checkout_with_the_package_slug(): void
    {
        config(['site.order_checkout_url' => 'https://crm.example.test/order?package={slug}']);
        $package = Package::query()->available()->firstOrFail();

        $this->get('/order?package='.$package->slug)
            ->assertRedirect('https://crm.example.test/order?package='.$package->slug);
    }

    public function test_unknown_or_inactive_packages_go_back_to_pricing(): void
    {
        $this->get('/order?package=does-not-exist')->assertRedirect(route('pricing'))->assertSessionHas('pricing_notice');

        $package = Package::query()->firstOrFail();
        $package->update(['is_active' => false]);
        $this->get('/order?package='.$package->slug)->assertRedirect(route('pricing'));
    }

    public function test_pricing_buttons_link_to_order_route(): void
    {
        $package = Package::query()->available()->firstOrFail();

        $this->get('/pricing')->assertSee(route('order', ['package' => $package->slug]), false);
    }
}
