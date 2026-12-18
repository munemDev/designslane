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

    public function test_direct_order_links_open_the_package_on_the_pricing_page(): void
    {
        $package = Package::query()->available()->firstOrFail();

        $this->get('/order?package='.$package->slug)
            ->assertRedirect(route('pricing', ['order' => $package->slug]));
        $this->get('/pricing?order='.$package->slug)->assertOk()->assertSee('data-order="'.$package->slug.'"', false)->assertSee('id="orderModal"', false);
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
