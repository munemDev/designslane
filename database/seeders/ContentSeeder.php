<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Page;
use App\Models\PortfolioCategory;
use App\Models\PortfolioItem;
use App\Models\ReviewPlatform;
use App\Models\SeoMetadata;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeds content migrated from designcentura.com (see docs/REFERENCE-AUDIT.md).
 * Data files live in database/data/*.json and were extracted from the live site.
 */
class ContentSeeder extends Seeder
{
    private function data(string $file): array
    {
        return json_decode(file_get_contents(database_path("data/{$file}.json")), true);
    }

    private static function tidy(string $text): string
    {
        return trim(preg_replace(['/\s+([.,;:!?])/u', '/\s{2,}/u'], ['$1', ' '], $text));
    }

    public function run(): void
    {
        DB::transaction(function () {
            $this->services();
            $this->portfolio();
            $this->packages();
            $this->testimonials();
            $this->faqs();
            $this->stats();
            $this->pages();
            $this->seo();
        });
    }

    private function services(): void
    {
        $process = [
            ['title' => 'Share your requirements', 'text' => 'Tell us about your business, audience and goals through the brief or a quick call.'],
            ['title' => 'Select your design direction', 'text' => 'Pick the styles, colours and references that feel right so the team starts in the right place.'],
            ['title' => 'Receive initial concepts', 'text' => 'Designers deliver custom concepts within the timeline of your package.'],
            ['title' => 'Review and refine', 'text' => 'Give feedback and we refine your favourite through the revision rounds included in your package.'],
            ['title' => 'Receive final deliverables', 'text' => 'Get organised, print- and web-ready files with full ownership.'],
        ];

        $services = [
            [
                'slug' => 'logo-design', 'title' => 'Logo Design', 'nav_label' => 'Logo Design', 'sort' => 1,
                'eyebrow' => 'Logo Design Studio',
                'headline' => 'Custom logo design & brand-ready visual identity systems.',
                'summary' => 'Impact-driven logo concepts designed to help your business stand out. Clean vector marks, modern styles, and clear usage guidelines.',
                'intro' => 'Work with Designslane to build a strategic, memorable logo that scales effortlessly across print, digital platforms, and social media.',
                'hero_image' => '/assets/images/services/logo-design-banner.webp',
                'side_image' => '/assets/images/generated/service-logo-design.webp',
                'about_title' => 'We create logos that become the foundation of your brand.',
                'about_body' => 'Your logo is the first impression people form about your business. At Designslane, we develop signature logo systems that clearly express your purpose, personality, and positioning—captured in one distinct visual mark.',
                'benefits' => [
                    ['title' => 'Research first', 'text' => 'Our process starts with deep research into your market, competitors, and customer profile to establish a sharp creative direction.'],
                    ['title' => 'Multiple concepts', 'text' => 'Our designers craft multiple logo concepts with thoughtful typography, color systems, and symbolic structure.'],
                    ['title' => 'Organised files', 'text' => 'Once approved, we deliver fully organized files—vector formats, web exports, and ready-to-use versions for packaging, signage, and social platforms.'],
                    ['title' => 'Room to grow', 'text' => 'You can also add optional brand assets like stationery, social media layouts, headers, and essential style-guide elements.'],
                ],
                'process' => [
                    ['title' => 'Discovery & Creative Direction', 'text' => 'We review your logo brief, study competitors and clarify brand positioning. Together we define the tone, style and design goals so every concept moves your brand in the right direction.', 'icon' => '/assets/images/icons/creative-direction.svg'],
                    ['title' => 'Concept Exploration & Refinement', 'text' => 'Our designers create multiple custom logo routes with strong typography, icons and color ideas. You select your favorites and we refine them through rounds of feedback and revisions.', 'icon' => '/assets/images/icons/exploration-refinement.svg'],
                    ['title' => 'Final Files & Brand-Ready Delivery', 'text' => 'Once approved, we prepare logo files for print, web and social platforms. You receive organized folders, usage guidance and add-on options to extend your new identity across collateral.', 'icon' => '/assets/images/icons/final-files.svg'],
                ],
                'deliverables' => ['AI, PDF, EPS, SVG, PNG and JPG files', 'Multiple custom concepts', 'Revision rounds per package', '100% ownership', 'Optional business card & stationery'],
                'portfolio_category' => 'logo', 'faq_group' => 'logo-design', 'project_type' => 'Logo design',
            ],
            [
                'slug' => 'branding', 'title' => 'Brand Identity', 'nav_label' => 'Branding & Identity', 'sort' => 2,
                'eyebrow' => 'Elite Branding',
                'headline' => 'Brand identity systems built for consistency.',
                'summary' => 'Brand systems built for consistency—color palettes, typography and stationery templates to keep everything cohesive.',
                'intro' => 'Brand transformation is simple when guided with expert hands — and that’s the level of mastery we deliver.',
                'hero_image' => '/assets/images/portfolio/branding/branding-01.webp',
                'side_image' => '/assets/images/generated/service-branding.webp',
                'about_title' => 'One identity, every touchpoint.',
                'about_body' => 'We help startups and established businesses build strong visual identities – from logo and stationery to websites and digital campaigns – so they can show up consistently across every channel.',
                'benefits' => [
                    ['title' => 'Cohesive system', 'text' => 'Color palettes, typography and templates that keep every touchpoint consistent.'],
                    ['title' => 'Print-ready stationery', 'text' => 'Business cards, letterheads and envelopes designed around your logo.'],
                    ['title' => 'Digital presence', 'text' => 'Email signatures, social covers and web banners that match your brand.'],
                    ['title' => 'Dedicated team', 'text' => 'Dedicated project managers & creative team with structured revision cycles.'],
                ],
                'process' => $process,
                'deliverables' => ['Business card design', 'Letterhead & envelope design', 'Email signature', 'Social media covers', 'T-shirt & web banner design', 'Signage & car sticker design'],
                'portfolio_category' => 'branding', 'faq_group' => 'branding', 'project_type' => 'Logo + branding kit',
            ],
            [
                'slug' => 'web-design', 'title' => 'Website Design', 'nav_label' => 'Website Design & Development', 'sort' => 3,
                'eyebrow' => 'Web Design Studio',
                'headline' => 'Conversion-focused web design and modern development.',
                'summary' => 'Responsive websites built for credibility, SEO and conversions. Designed for clarity, mobile-friendly browsing and strong engagement.',
                'intro' => 'Designslane builds responsive, SEO-friendly websites that load fast, tell your brand story clearly and convert visitors into leads, bookings and sales across every device.',
                'hero_image' => '/assets/images/services/web-design-banner.webp',
                'side_image' => '/assets/images/generated/service-web-design.webp',
                'about_title' => 'We design websites that act as your best salesperson.',
                'about_body' => 'Your website is where prospects decide if they trust your brand. Designslane crafts UX-led websites that look premium, explain your offer clearly and guide visitors toward taking action without friction.',
                'benefits' => [
                    ['title' => 'Strategy & structure', 'text' => 'We start by understanding your goals, product, audience and analytics to map a structure that supports your sales funnels and content strategy.'],
                    ['title' => 'Interface design', 'text' => 'Our designers create interface layouts with strong hierarchy, clean typography and on-brand visuals for desktop, tablet and mobile screens.'],
                    ['title' => 'Fast, secure builds', 'text' => 'Developers turn approved designs into fast, secure, SEO-ready pages using platforms like WordPress or custom front-end frameworks.'],
                    ['title' => 'Launch & support', 'text' => 'You receive an easy-to-manage website with training, launch support and optional ongoing optimization and maintenance.'],
                ],
                'process' => [
                    ['title' => 'Discovery, Sitemap & Wireframes', 'text' => 'We review your offers, audience and analytics, then define sitemap, page goals and wireframes. This phase ensures the site structure supports content, SEO and lead flows before design begins.', 'icon' => '/assets/images/icons/sitemap.svg'],
                    ['title' => 'UI Design, Content & Interactions', 'text' => 'Designers craft high-fidelity layouts with clear messaging, visual hierarchy and on-brand imagery. We refine copy, calls-to-action and micro interactions so every page supports conversions.', 'icon' => '/assets/images/icons/ui-design.svg'],
                    ['title' => 'Development, Testing & Launch', 'text' => 'Developers build the site on the chosen platform, implement SEO basics, connect forms and analytics, then test across browsers and devices. After launch, we provide training and support.', 'icon' => '/assets/images/icons/testing.svg'],
                ],
                'deliverables' => ['Fully responsive layouts for mobile, tablet and desktop', 'Optimized for search, speed and conversions', 'Built on scalable, easy-to-manage platforms', 'Analytics & social integration', 'Launch support and training'],
                'portfolio_category' => 'web', 'faq_group' => 'web-design', 'project_type' => 'Website design',
            ],
            [
                'slug' => 'animated-videos', 'title' => 'Animation & Video', 'nav_label' => 'Animation & Video Design', 'sort' => 4,
                'eyebrow' => 'Animation & Motion Design Studio',
                'headline' => 'Animated videos that bring your story to life.',
                'summary' => 'Explainer videos, 2D and 3D animation, whiteboard videos and animated logos that keep your audience engaged.',
                'intro' => 'At Designslane, we create animations that simplify complex ideas, highlight your brand message, and keep your audience engaged from start to finish. Our animation team blends creativity, clarity, and industry-level precision to produce visuals that communicate powerfully across digital platforms.',
                'hero_image' => '/assets/images/services/animation/service-explainer.webp',
                'side_image' => '/assets/images/generated/service-animation.webp',
                'about_title' => 'Ready to create your animated video?',
                'about_body' => 'Bring your ideas to the screen with Designslane’s expert animation team. We deliver visual content that engages, explains, and elevates your brand.',
                'benefits' => [
                    ['title' => '2D Animation', 'text' => 'Character and motion-graphic animation that explains your product or idea in a friendly, approachable style.', 'image' => '/assets/images/services/animation/sample-2d.webp'],
                    ['title' => '3D Animation', 'text' => 'Dimensional product visuals and scenes for launches, demos and premium brand moments.', 'image' => '/assets/images/services/animation/sample-3d.webp'],
                    ['title' => 'Whiteboard Animation', 'text' => 'Hand-drawn storytelling that walks viewers through a process or message step by step.', 'image' => '/assets/images/services/animation/sample-whiteboard.webp'],
                    ['title' => 'Explainer Videos', 'text' => 'Script, storyboard, voice-over and animation combined into a short video that sells your offer.', 'image' => '/assets/images/services/animation/sample-explainer.gif'],
                ],
                'process' => [
                    ['title' => 'Script Writing', 'text' => 'We turn your brief into a clear script that fits your video length and goal.'],
                    ['title' => 'Storyboard', 'text' => 'Scenes are sketched frame by frame so you can approve the story before animation starts.'],
                    ['title' => 'Voice-over', 'text' => 'Professional narrators record the script with royalty-free music and sound effects.'],
                    ['title' => 'Animation & Delivery', 'text' => 'Animators produce the final video and deliver it in HD with revisions in each phase.'],
                ],
                'deliverables' => ['Script writing', 'Storyboarding', 'Professional voice-over', 'Royalty free BG & SFX', 'HD 720p / 1080p delivery', '100% ownership rights'],
                'portfolio_category' => 'animation', 'faq_group' => 'animated-videos', 'project_type' => 'Animated video',
            ],
            [
                'slug' => 'social-digital', 'title' => 'Social & Digital', 'nav_label' => 'Social & Digital Design', 'sort' => 5,
                'eyebrow' => 'Social & Digital Design',
                'headline' => 'Social and digital creatives that stay on brand.',
                'summary' => 'Social media posts, ads and digital creatives that represent your brand consistently across channels.',
                'intro' => 'Social media posts, ads and digital creatives that represent your brand consistently across channels.',
                'hero_image' => '/assets/images/portfolio/branding/branding-05.webp',
                'side_image' => '/assets/images/generated/service-social-digital.webp',
                'about_title' => 'Consistent creative for every channel.',
                'about_body' => 'From social covers to web banners, we design digital assets that match your identity so your brand looks the same everywhere your customers find you.',
                'benefits' => [
                    ['title' => 'Social covers & posts', 'text' => 'Cover images and post templates sized for each platform.'],
                    ['title' => 'Ads & banners', 'text' => 'Web banners and ad creatives designed around your brand system.'],
                    ['title' => 'Consistent identity', 'text' => 'Every asset follows your logo, colours and typography.'],
                ],
                'process' => $process,
                'deliverables' => ['Social media cover designs', 'Post and ad creatives', 'Web banner design', 'Email signature'],
                'portfolio_category' => 'branding', 'faq_group' => 'social-digital', 'project_type' => 'Social media creatives',
            ],
        ];

        foreach ($services as $s) {
            Service::query()->updateOrCreate(['slug' => $s['slug']], $s);
        }
    }

    private function portfolio(): void
    {
        $cats = [
            'logo' => ['Logo', 1], 'branding' => ['Branding', 2], 'web' => ['Web', 3], 'animation' => ['Animated Logo', 4],
        ];
        $ids = [];
        foreach ($cats as $slug => [$name, $sort]) {
            $ids[$slug] = PortfolioCategory::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'sort' => $sort])->id;
        }

        $featuredPerCat = ['logo' => 5, 'branding' => 4, 'web' => 3, 'animation' => 2];
        $count = [];
        foreach ($this->data('portfolio') as $i => $item) {
            $c = $item['category'];
            $count[$c] = ($count[$c] ?? 0) + 1;
            PortfolioItem::query()->updateOrCreate(['image' => $item['image']], [
                'portfolio_category_id' => $ids[$c],
                'title' => $item['title'],
                'thumb' => $item['thumb'],
                'alt' => $item['title'].' — Designslane portfolio',
                'width' => $item['width'],
                'height' => $item['height'],
                'is_animated' => $item['animated'] || str_ends_with($item['image'], '.gif'),
                'is_featured' => $count[$c] <= $featuredPerCat[$c],
                'sort' => $i,
            ]);
        }
    }

    private function packages(): void
    {
        $homeCats = ['logo', 'branding', 'web', 'video'];
        foreach ($this->data('packages') as $ci => $cat) {
            $category = PackageCategory::query()->updateOrCreate(['slug' => $cat['slug']], [
                'name' => $cat['name'],
                'anchor' => $cat['anchor'],
                'service_slug' => $cat['service'],
                'eyebrow' => $cat['eyebrow'],
                'title' => $cat['title'],
                'subtitle' => $cat['subtitle'],
                'sort' => $ci + 1,
                'show_on_home' => in_array($cat['slug'], $homeCats, true),
            ]);
            foreach ($cat['packages'] as $pi => $p) {
                $package = Package::query()->updateOrCreate(['slug' => $p['slug']], [
                    'package_category_id' => $category->id,
                    'name' => $p['name'],
                    'tagline' => $cat['per'] ?? null,
                    'price_cents' => $p['price'] * 100,
                    'currency' => 'USD',
                    'is_featured' => $p['featured'],
                    'sort' => $pi + 1,
                ]);
                $package->features()->delete();
                $rows = [];
                foreach ($p['features'] as $fi => $label) {
                    $rows[] = ['label' => $label, 'is_heading' => (bool) preg_match('/:$/', $label), 'sort' => $fi];
                }
                foreach ($p['samples'] as $si => $sample) {
                    $rows[] = ['label' => $sample['label'], 'url' => $sample['url'], 'sort' => 100 + $si];
                }
                $package->features()->createMany($rows);
            }
        }
    }

    private function testimonials(): void
    {
        $platforms = [
            ['Google Reviews', 'google', 'https://share.google/FQHuNasj78WBG8oln'],
            ['Trustpilot', 'trustpilot', 'https://www.trustpilot.com/review/designcentura.com?stars=5'],
            ['DesignRush', 'designrush', 'https://www.designrush.com/agency/profile/design-centura'],
            ['TechReviewer', 'techreviewer', 'https://techreviewer.co/companies/design-centura'],
            ['Reviews.io', 'reviewsio', 'https://www.reviews.io/company-reviews/store/www.designcentura.com'],
        ];
        foreach ($platforms as $i => [$name, $slug, $url]) {
            ReviewPlatform::query()->updateOrCreate(['slug' => $slug], ['name' => $name, 'url' => $url, 'rating_label' => 'Rated 4.9/5', 'sort' => $i]);
        }

        foreach ($this->data('reviews') as $i => $r) {
            $isPlatformLabel = in_array(strtolower((string) $r['source_label']), ['trustpilot', 'google reviews'], true);
            Testimonial::query()->updateOrCreate(['author' => $r['name'], 'body' => self::tidy($r['body'])], [
                'platform' => $r['platform'],
                'location' => $isPlatformLabel ? null : $r['source_label'],
                'review_date' => $r['date'],
                'rating' => $r['rating'],
                'avatar' => $r['image'] ? '/assets/images/testimonials/d-joseph.webp' : null,
                'is_featured' => $i < 8,
                'sort' => 10 + $i,
            ]);
        }

        foreach (['Brian Kenzo', 'Kim', 'Ben Grinder', 'Elizabeth'] as $i => $name) {
            $n = $i + 1;
            Testimonial::query()->updateOrCreate(['author' => $name, 'platform' => 'video'], [
                'video' => "/assets/videos/testimonials/testimonial-{$n}.mp4",
                'poster' => "/assets/videos/testimonials/testimonial-{$n}-poster.webp",
                'is_featured' => true,
                'sort' => $i,
            ]);
        }
    }

    private function faqs(): void
    {
        $data = $this->data('faqs');
        $data['animated-videos'] = [
            ['q' => 'How long does an animated video take?', 'a' => 'Timelines depend on the package: from 2 weeks (Ultimate) to 6 weeks (Premium) for a 60-second video, including revision rounds in each phase.'],
            ['q' => 'What is included in every video package?', 'a' => 'Script writing, storyboarding, professional voice-over, animation and royalty-free background music and sound effects, with 100% ownership rights.'],
            ['q' => 'Which resolution will I receive?', 'a' => 'Professional and Corporate are delivered in HD 720p; Ultimate and Premium in HD 1080p.'],
        ];
        $data['branding'] = array_values(array_filter($data['home'], fn ($f) => str_contains($f['q'], 'existing brand') || str_contains($f['q'], 'final files')));
        $data['branding'][] = ['q' => 'What does a branding kit include?', 'a' => 'Depending on the plan: business card, letterhead and envelope design, email signature, social covers, T-shirt, web banner, signage and car sticker designs — with 100% ownership of every file.'];
        $data['social-digital'] = [
            ['q' => 'Which platforms do you design for?', 'a' => 'We size covers, posts and banners for the platforms you use, such as Facebook, Instagram, LinkedIn and X.'],
            ['q' => 'Can social creatives be bundled with my logo?', 'a' => 'Yes. Branding plans include social covers, and you can request additional creatives through a custom quote.'],
        ];

        $data['pricing'] = [
            ['q' => 'Are these the same packages as on your rate card?', 'a' => 'Yes. Tier names, prices and core inclusions match our standard packages. Tell us which tier you are ordering when you get in touch.'],
            ['q' => 'Can I combine services?', 'a' => 'Ask for a custom bundle on the contact page. We often stack logo, website and marketing scopes.'],
            ['q' => 'How do I pay?', 'a' => 'Click Start now on any package to pay securely online by card. Prefer to talk first? Contact us and we will confirm scope, then send a payment link. Bundles and packages are one-time unless we agree a retainer in writing.'],
        ];

        foreach ($data as $group => $items) {
            foreach ($items as $i => $f) {
                Faq::query()->updateOrCreate(['group' => $group, 'question' => self::tidy($f['q'])], ['answer' => self::tidy($f['a']), 'sort' => $i]);
            }
        }
    }

    private function stats(): void
    {
        foreach ([['Happy clients', 580, '+'], ['Client satisfaction', 95, '%'], ['Projects delivered', 180, '+'], ['Years experience', 10, '+']] as $i => [$label, $value, $suffix]) {
            Stat::query()->updateOrCreate(['label' => $label], ['value' => $value, 'suffix' => $suffix, 'sort' => $i]);
        }
    }

    private function pages(): void
    {
        foreach ($this->data('legal') as $slug => $page) {
            Page::query()->updateOrCreate(['slug' => $slug], ['title' => $page['title'], 'body' => $page['body']]);
        }
    }

    private function seo(): void
    {
        $rows = [
            // Titles stay under ~46 characters so "<title> | Designslane" fits in 60; descriptions aim for 140–160.
            '/' => ['Custom Logo Maker | Online Logo Maker', 'Need a custom logo maker that converts? Get a powerful, memorable logo built for growth and brand authority, start designing now with Designslane!'],
<<<<<<< HEAD
            '/logo-design' => ['Custom Logo Design Services from $49', 'Custom logo design by professional designers: strategic, memorable marks that scale across print, web and social media. Logo packages start at just $49.'],
            '/branding' => ['Brand Identity & Stationery Design', 'Brand identity kits with business cards, letterheads, envelopes, email signatures and social covers, designed to keep your brand consistent everywhere.'],
            '/web-design' => ['Web Design & Development Services', 'Responsive, SEO-friendly website design and development that loads fast, works on every device and turns visitors into leads, bookings and sales.'],
            '/animated-videos' => ['Animated Explainer Videos & Logo Animation', '2D, 3D, whiteboard and explainer videos plus animated logos, with script, storyboard and professional voice-over included. Bring your story to life.'],
            '/social-digital' => ['Social Media & Digital Design Services', 'Social media posts, ad creatives and digital designs that keep your brand consistent across Instagram, Facebook, LinkedIn and every other channel.'],
            '/portfolio' => ['Portfolio: Logos, Branding & Websites', 'Browse the Designslane portfolio of custom logo design, brand identity, website and animated logo projects created for startups and growing businesses.'],
            '/pricing' => ['Logo, Branding & Website Design Pricing', 'Transparent pricing for logo design, branding, websites, video animation and combo packages. Compare what each plan includes and start your project today.'],
            '/reviews' => ['Client Reviews & Testimonials', 'Read verified client reviews and video testimonials for Designslane from Google, Trustpilot and more, and see why businesses trust us with their brand.'],
            '/about' => ['About Us: Logo, Branding & Web Design Studio', 'Designslane is a design studio building strong visual identities: custom logo design, brand systems, websites and animation for businesses of every size.'],
            '/contact' => ['Contact Us: Get a Free Design Quote', 'Contact Designslane by phone, email or the project form. Share your brief for a logo, brand or website and receive a tailored proposal within 24 hours.'],
            '/ai-agent' => ['AI Agent Development Services', 'Custom AI agents for WhatsApp, Calendly, HubSpot and Shopify that automate customer support, lead capture, bookings and sales for your business 24/7.'],
=======
            '/logo-design' => ['Custom Logo Design Services', 'Strategic, memorable custom logos that scale across print, digital platforms and social media. Packages from $49.'],
            '/branding' => ['Brand Identity & Stationery Design', 'Business cards, letterheads, social covers and complete brand identity kits designed for consistency.'],
            '/web-design' => ['Web Design & Development', 'Responsive, SEO-friendly websites that load fast and convert visitors into leads, bookings and sales.'],
            '/animated-videos' => ['Animated Explainer Videos', '2D, 3D, whiteboard and explainer videos with script, storyboard and professional voice-over.'],
            '/social-digital' => ['Social Media & Digital Design', 'Social media posts, ads and digital creatives that represent your brand consistently across channels.'],
            '/portfolio' => ['Portfolio — Logos, Branding & Websites', 'Browse custom logo, brand identity, website and animated logo projects by Designslane. Filter by category and see the work before you start your brief.'],
            '/pricing' => ['Logo, Branding & Website Pricing', 'Compare logo design, branding, website, video and bundle packages from $49. Clear prices, what each package includes, and a brief that takes minutes.'],
            '/reviews' => ['Client Reviews', 'Read what clients say about Designslane logo design, branding and website projects, with reviews from Google, Trustpilot and other platforms.'],
            '/about' => ['About Us', 'Meet Designslane: a creative team designing custom logos, brand identities, websites and animated videos for startups and growing businesses.'],
            '/contact' => ['Contact Us', 'Tell us about your logo, branding or website project. Send a message, call or chat with the Designslane team and get a tailored proposal.'],
            '/ai-agent' => ['AI Agent Services', 'AI agents for WhatsApp, Calendly, HubSpot and Shopify that answer customers, capture leads and book calls, built and set up by Designslane.'],
>>>>>>> fdab2d5836e5a0abccba252c5f232e7a21f9f3df
        ];
        foreach ($rows as $path => [$title, $desc]) {
            SeoMetadata::query()->updateOrCreate(['path' => $path], ['title' => $title, 'description' => $desc]);
        }
    }
}
