<?php

/*
| Brand & business defaults. Every key here can be overridden from
| Admin → Settings (stored in the `settings` table); env vars set the
| initial values so a new brand can be launched without code changes.
*/

return [
    // Brand
    'brand_name' => env('SITE_BRAND_NAME', 'Designslane'),
    'tagline' => env('SITE_TAGLINE', 'Logo, Branding & Web Design Studio'),
    'logo' => env('SITE_LOGO', '/assets/images/brand/logo-color.svg'),
    'logo_white' => env('SITE_LOGO_WHITE', '/assets/images/brand/logo-white.svg'),
    'favicon' => env('SITE_FAVICON', '/assets/images/brand/favicon.png'),
    'color_primary' => env('SITE_COLOR_PRIMARY', '#196BFF'),
    'color_accent' => env('SITE_COLOR_ACCENT', '#FFB400'),
    'color_ink' => env('SITE_COLOR_INK', '#0B1220'),
    'footer_blurb' => 'Our creative force is motivated by the goal of achieving digital excellence for your brand. Our design services are optimized to give your brand dominance in the digital fraternity.',
    'copyright' => env('SITE_COPYRIGHT', 'Designslane. All rights reserved.'),

    // Contact
    'email' => env('SITE_EMAIL', 'info@designslane.com'),
    'phone' => env('SITE_PHONE', '(646) 808-3216'),
    'phone_secondary' => env('SITE_PHONE_SECONDARY', '323-283-8729'),
    'whatsapp' => env('SITE_WHATSAPP', ''),
    'address' => env('SITE_ADDRESS', '560 Montgomery Street, San Francisco, CA 94111'),
    'address_secondary' => env('SITE_ADDRESS_SECONDARY', 'RevoluSys Inc, 8 The Green Ste 400, Dover, DE 19901'),
    'response_time' => 'Typical response time: under 24 hours',

    // Social
    'social_facebook' => env('SITE_SOCIAL_FACEBOOK', ''),
    'social_instagram' => env('SITE_SOCIAL_INSTAGRAM', ''),
    'social_linkedin' => env('SITE_SOCIAL_LINKEDIN', ''),
    'social_x' => env('SITE_SOCIAL_X', ''),
    'social_youtube' => env('SITE_SOCIAL_YOUTUBE', ''),
    'social_behance' => env('SITE_SOCIAL_BEHANCE', ''),

    // Commerce & integrations
    'currency' => env('SITE_CURRENCY', 'USD'),
    'order_checkout_url' => env('ORDER_CHECKOUT_URL', 'https://www.designcentura.com/order?package={slug}'),
    'blog_url' => env('BLOG_URL', 'https://www.designslane.com/blog/'),
    'lead_notify_email' => env('LEAD_NOTIFY_EMAIL', env('SITE_EMAIL', 'info@designslane.com')),
    'zopim_key' => env('ZOPIM_KEY', ''),
    'gtm_id' => env('GTM_ID', ''),
    'meta_pixel_id' => env('META_PIXEL_ID', ''),

    // SEO
    'seo_title_suffix' => env('SEO_TITLE_SUFFIX', ' | Designslane'),
    'seo_description' => env('SEO_DESCRIPTION') ?: 'Custom logo design, brand identity, websites and animated videos by Designslane. Start your logo brief in minutes.',
    'og_image' => env('SEO_OG_IMAGE', '/assets/images/brand/og-default.png'),

    // When false the site sends noindex everywhere (staging). Only enable for the approved production launch.
    'indexable' => (bool) env('SITE_INDEXABLE', false),
];
