<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Frontend;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public site
|--------------------------------------------------------------------------
*/
Route::get('/', [Frontend\HomeController::class, 'index'])->name('home');
Route::get('/about', [Frontend\PageController::class, 'about'])->name('about');
Route::get('/ai-agent', [Frontend\PageController::class, 'aiAgent'])->name('ai-agent');
Route::get('/reviews', [Frontend\PageController::class, 'reviews'])->name('reviews');
Route::get('/contact', [Frontend\PageController::class, 'contact'])->name('contact');
Route::get('/thank-you', [Frontend\PageController::class, 'thankYou'])->name('thank-you');
Route::get('/portfolio', [Frontend\PortfolioController::class, 'index'])->name('portfolio');
Route::get('/pricing', [Frontend\PricingController::class, 'index'])->name('pricing');
Route::get('/{slug}', [Frontend\PageController::class, 'legal'])
    ->whereIn('slug', ['privacy-policy', 'terms-and-conditions', 'refund-policy', 'cancellation-policy'])
    ->name('legal');

// Leads
Route::post('/leads', [Frontend\LeadController::class, 'store'])->middleware('throttle:leads')->name('leads.store');

// Logo maker / brief wizard
Route::get('/logo-maker', [Frontend\BriefController::class, 'start'])->name('brief.start');
Route::post('/logo-maker', [Frontend\BriefController::class, 'create'])->middleware('throttle:brief-start')->name('brief.create');
Route::middleware('throttle:brief')->prefix('logo-maker/{brief}')->name('brief.')->group(function () {
    Route::get('/step/{step}', [Frontend\BriefController::class, 'show'])->whereNumber('step')->name('step');
    Route::post('/step/{step}', [Frontend\BriefController::class, 'save'])->whereNumber('step')->name('save');
    Route::post('/skip', [Frontend\BriefController::class, 'skip'])->name('skip');
    Route::delete('/attachments/{attachment}', [Frontend\BriefController::class, 'removeAttachment'])->name('attachments.destroy');
});

// Buy Now → existing CRM checkout (owner decision: no local checkout)
Route::get('/order/{slug?}', [Frontend\OrderController::class, 'redirect'])->name('order');

// Blog lives on WordPress
Route::get('/blog', fn () => redirect()->away(site('blog_url')))->name('blog');

// SEO
Route::get('/sitemap.xml', [Frontend\SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [Frontend\SeoController::class, 'robots'])->name('robots');

// Legacy reference URLs (301)
Route::get('/{legacy}.php', [Frontend\LegacyRedirectController::class, 'handle'])->where('legacy', '[A-Za-z0-9_-]+');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:admin-login')->name('login.attempt');
    });

    Route::middleware(['auth', 'can:admin'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::get('/leads', [Admin\LeadController::class, 'index'])->name('leads.index');
        Route::get('/leads/export', [Admin\LeadController::class, 'export'])->name('leads.export');
        Route::get('/leads/{lead}', [Admin\LeadController::class, 'show'])->name('leads.show');
        Route::patch('/leads/{lead}', [Admin\LeadController::class, 'update'])->name('leads.update');
        Route::delete('/leads/{lead}', [Admin\LeadController::class, 'destroy'])->name('leads.destroy');

        Route::get('/briefs', [Admin\BriefController::class, 'index'])->name('briefs.index');
        Route::get('/briefs/{brief:id}', [Admin\BriefController::class, 'show'])->name('briefs.show');
        Route::patch('/briefs/{brief:id}', [Admin\BriefController::class, 'update'])->name('briefs.update');
        Route::delete('/briefs/{brief:id}', [Admin\BriefController::class, 'destroy'])->name('briefs.destroy');
        Route::get('/briefs/{brief:id}/attachments/{attachment}', [Admin\BriefController::class, 'download'])->name('briefs.attachment');

        Route::get('/customers', [Admin\CustomerController::class, 'index'])->name('customers.index');

        foreach ([
            'services' => Admin\ServiceController::class,
            'portfolio-categories' => Admin\PortfolioCategoryController::class,
            'portfolio' => Admin\PortfolioItemController::class,
            'package-categories' => Admin\PackageCategoryController::class,
            'packages' => Admin\PackageController::class,
            'testimonials' => Admin\TestimonialController::class,
            'review-platforms' => Admin\ReviewPlatformController::class,
            'faqs' => Admin\FaqController::class,
            'stats' => Admin\StatController::class,
            'pages' => Admin\PageController::class,
            'seo' => Admin\SeoController::class,
            'users' => Admin\UserController::class,
        ] as $uri => $controller) {
            Route::resource($uri, $controller)->except('show')->parameters([$uri => 'record']);
        }

        Route::get('/media', [Admin\MediaController::class, 'index'])->name('media.index');
        Route::post('/media', [Admin\MediaController::class, 'store'])->name('media.store');
        Route::delete('/media/{media}', [Admin\MediaController::class, 'destroy'])->name('media.destroy');

        Route::get('/settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
    });
});

// Service pages (DB-driven slugs) — keep last so it never shadows other routes
Route::get('/{service:slug}', [Frontend\ServiceController::class, 'show'])->name('services.show');
