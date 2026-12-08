<?php

namespace App\Providers;

use App\Models\Service;
use App\Models\User;
use App\Services\Settings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Settings::class);
        $this->app->scoped(\App\Services\Seo::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::define('admin', fn (User $user) => $user->is_admin);

        RateLimiter::for('leads', fn (Request $request) => [
            Limit::perMinute(3)->by($request->ip()),
            Limit::perDay(30)->by($request->ip()),
        ]);
        RateLimiter::for('brief', fn (Request $request) => Limit::perMinute(40)->by($request->session()->getId() ?: $request->ip()));
        RateLimiter::for('brief-start', fn (Request $request) => Limit::perHour(30)->by($request->ip()));
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)->by($request->ip().'|'.$request->input('email')));

        // The composer fires for every partial; resolve the nav list once per request.
        $navServices = null;
        View::composer(['layouts.app', 'partials.*'], function ($view) use (&$navServices) {
            $view->with('navServices', $navServices ??= $this->navServices());
        });
    }

    private function navServices()
    {
        try {
            // Cache plain arrays: the cache store does not unserialize model objects.
            $rows = Cache::remember('nav.services', 600, fn () => Service::query()->active()->where('show_in_nav', true)
                ->get(['slug', 'title', 'nav_label', 'summary'])->toArray());

            return collect($rows)->map(fn ($r) => (object) $r);
        } catch (Throwable) {
            return collect();
        }
    }
}
