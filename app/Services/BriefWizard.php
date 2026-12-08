<?php

namespace App\Services;

use App\Models\Brief;
use App\Models\Package;
use App\Models\PortfolioItem;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

/**
 * Step schema, validation and persistence for the logo-maker brief.
 * Steps 1 (business) and 8 (contact) carry the reference site's original questions;
 * steps 2–7 are optional creative questions that "Skip Brief" jumps over.
 */
class BriefWizard
{
    public const LAST = 9;

    /** Answers to the homepage "new or existing business?" popup. */
    public const BUSINESS_STAGES = ['new' => 'New business', 'existing' => 'Existing business'];

    public const CONTACT_STEP = 8;

    public const SKIPPABLE = [2, 3, 4, 5, 6, 7];

    public const STEPS = [
        1 => ['key' => 'business', 'label' => 'Business', 'title' => 'Tell us about your business', 'help' => 'Your company name is all we need to start — the rest helps our designers.'],
        2 => ['key' => 'logo-type', 'label' => 'Logo type', 'title' => 'Which kind of logo do you like?', 'help' => 'Pick one or more. Not sure? Choose “Let the designer decide”.'],
        3 => ['key' => 'style', 'label' => 'Style', 'title' => 'Choose your visual direction', 'help' => 'Select up to three styles that feel right for your brand.'],
        4 => ['key' => 'colors', 'label' => 'Colours', 'title' => 'Pick your colour preferences', 'help' => 'Choose palettes you like, add your own colours, or leave it to our designers.'],
        5 => ['key' => 'typography', 'label' => 'Typography', 'title' => 'What lettering suits your brand?', 'help' => 'Previewed with your business name.'],
        6 => ['key' => 'audience', 'label' => 'Audience', 'title' => 'Who are you designing for?', 'help' => 'A sentence or two is plenty.'],
        7 => ['key' => 'inspiration', 'label' => 'Inspiration', 'title' => 'Share some inspiration', 'help' => 'Pick work you like from our portfolio, upload references or paste links.'],
        8 => ['key' => 'contact', 'label' => 'Contact', 'title' => 'Where should we send your concepts?', 'help' => 'We only use these details to discuss your project.'],
        9 => ['key' => 'review', 'label' => 'Review', 'title' => 'Review your brief', 'help' => 'Check your answers, choose a package if you’re ready, and submit.'],
    ];

    public const LOGO_TYPES = [
        'wordmark' => ['Wordmark', 'Your name in distinctive lettering', 'Aa'],
        'lettermark' => ['Lettermark', 'Initials or monogram', 'AB'],
        'icon' => ['Icon-based', 'A symbol that stands alone', '◆'],
        'combination' => ['Combination mark', 'Icon paired with your name', '◆ Aa'],
        'emblem' => ['Emblem', 'Name inside a badge or crest', '⬡'],
        'mascot' => ['Mascot', 'An illustrated character', '☺'],
        'designer' => ['Let the designer decide', 'We’ll recommend the best fit', '✦'],
    ];

    public const STYLES = [
        'modern' => ['Modern', 'Clean, current, confident'],
        'minimal' => ['Minimal', 'Less is more'],
        'professional' => ['Professional', 'Trustworthy and established'],
        'luxury' => ['Luxury', 'Elegant and refined'],
        'bold' => ['Bold', 'Loud, high-impact'],
        'playful' => ['Playful', 'Friendly and fun'],
        'vintage' => ['Vintage', 'Classic, heritage feel'],
    ];

    public const PALETTES = [
        'ocean' => ['Ocean blues', ['#0B2545', '#13315C', '#196BFF', '#8DA9C4']],
        'sunset' => ['Sunset warm', ['#7A1E1E', '#E4572E', '#FFB400', '#FFE8C2']],
        'earth' => ['Earthy greens', ['#283618', '#606C38', '#DDA15E', '#FEFAE0']],
        'mono' => ['Monochrome', ['#0B0B0B', '#4A4A4A', '#A3A3A3', '#F5F5F5']],
        'royal' => ['Royal luxe', ['#1B1035', '#4B2A84', '#C9A227', '#F3E9D2']],
        'vibrant' => ['Vibrant pop', ['#FF2E63', '#08D9D6', '#FFD23F', '#252A34']],
        'pastel' => ['Soft pastel', ['#F7C5CC', '#CDE7BE', '#BFD7EA', '#FFF1C1']],
        'designer' => ['Let the designer decide', []],
    ];

    public const TYPOGRAPHY = [
        'serif' => ['Serif', 'Classic, editorial', "font-family: var(--f-serif); font-style: italic;"],
        'sans' => ['Sans-serif', 'Clean and versatile', "font-family: var(--f-body); font-weight: 500;"],
        'script' => ['Script', 'Handwritten, personal', "font-family: 'Segoe Script', 'Brush Script MT', cursive;"],
        'bold' => ['Bold', 'Heavy and impactful', "font-family: var(--f-display); font-weight: 800; letter-spacing: -.03em;"],
        'modern' => ['Modern', 'Geometric, airy', "font-family: var(--f-display); font-weight: 300; letter-spacing: .12em; text-transform: uppercase;"],
        'custom' => ['Custom lettering', 'Bespoke, hand-crafted type', "font-family: var(--f-display); font-weight: 600; font-style: italic;"],
    ];

    public const PERSONALITY = ['Friendly', 'Trustworthy', 'Innovative', 'Premium', 'Energetic', 'Calm', 'Youthful', 'Traditional', 'Adventurous', 'Sophisticated'];

    public const CONTACT_METHODS = ['email' => 'Email', 'phone' => 'Phone call', 'whatsapp' => 'WhatsApp'];

    public const MAX_ATTACHMENTS = 5;

    /** The public logo-maker brief: one question per screen. */
    public const QUICK_STEPS = [
        1 => ['key' => 'business_name', 'label' => 'Company', 'title' => 'Enter your <em>company name</em>', 'optional' => false],
        2 => ['key' => 'slogan', 'label' => 'Slogan', 'title' => 'Enter your <em>slogan</em>', 'optional' => true],
        3 => ['key' => 'industry', 'label' => 'Industry', 'title' => 'Select your <em>industry</em>', 'optional' => true],
        4 => ['key' => 'keyword', 'label' => 'Five words', 'title' => 'Describe your business in <em>five words</em>', 'optional' => false],
        5 => ['key' => 'email', 'label' => 'Email', 'title' => 'Enter your <em>email address</em>', 'optional' => false],
        6 => ['key' => 'phone', 'label' => 'Phone', 'title' => 'Enter your <em>phone number</em>', 'optional' => true],
    ];

    /** Country dialling codes offered on the phone step (label => code). */
    public const DIAL_CODES = [
        'United States' => '+1', 'Canada' => '+1', 'United Kingdom' => '+44', 'Australia' => '+61', 'New Zealand' => '+64',
        'Ireland' => '+353', 'Germany' => '+49', 'France' => '+33', 'Spain' => '+34', 'Italy' => '+39', 'Netherlands' => '+31',
        'Belgium' => '+32', 'Switzerland' => '+41', 'Sweden' => '+46', 'Norway' => '+47', 'Denmark' => '+45', 'Poland' => '+48',
        'Portugal' => '+351', 'United Arab Emirates' => '+971', 'Saudi Arabia' => '+966', 'Qatar' => '+974', 'Kuwait' => '+965',
        'Pakistan' => '+92', 'India' => '+91', 'Bangladesh' => '+880', 'Singapore' => '+65', 'Malaysia' => '+60', 'Philippines' => '+63',
        'Hong Kong' => '+852', 'Japan' => '+81', 'South Africa' => '+27', 'Nigeria' => '+234', 'Kenya' => '+254', 'Egypt' => '+20',
        'Mexico' => '+52', 'Brazil' => '+55', 'Argentina' => '+54', 'Colombia' => '+57', 'Turkey' => '+90',
    ];

    public function quickRules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:120'],
            'business_stage' => ['nullable', Rule::in(array_keys(self::BUSINESS_STAGES))],
            'slogan' => ['nullable', 'string', 'max:160'],
            'industry' => ['nullable', Rule::in(array_keys(self::industries()))],
            'keyword' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone_code' => ['nullable', Rule::in(array_values(self::DIAL_CODES))],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9()\-.\s]{5,30}$/'],
        ];
    }

    public static function industries(): array
    {
        static $list;

        return $list ??= collect(json_decode(file_get_contents(database_path('data/industries.json')), true))
            ->pluck('label', 'value')->all();
    }

    public static function packages(): Collection
    {
        return Package::query()->available()->with('category')
            ->whereHas('category', fn ($q) => $q->whereIn('slug', ['logo', 'award-winning', 'extensive-premium', 'bundles', 'branding']))
            ->get()->sortBy(fn ($p) => [$p->category->sort, $p->sort])->values();
    }

    public static function stylePreviews(): array
    {
        // Real portfolio work used as visual references for each style.
        $items = PortfolioItem::query()->active()->whereHas('category', fn ($q) => $q->where('slug', 'logo'))->limit(24)->get()->values();
        $map = ['modern' => 8, 'minimal' => 17, 'professional' => 0, 'luxury' => 23, 'bold' => 15, 'playful' => 4, 'vintage' => 11];

        return collect($map)->map(fn ($i) => $items[$i] ?? $items->first())->all();
    }

    public function rules(int $step, bool $lenient = false): array
    {
        $req = $lenient ? 'nullable' : 'required';

        $rules = match ($step) {
            1 => [
                'business_name' => [$req, 'string', 'max:120'],
                'slogan' => ['nullable', 'string', 'max:160'],
                'industry' => ['nullable', Rule::in(array_keys(self::industries()))],
                'keyword' => ['nullable', 'string', 'max:120'],
                'description' => ['nullable', 'string', 'max:2000'],
            ],
            2 => ['logo_types' => ['nullable', 'array', 'max:7'], 'logo_types.*' => [Rule::in(array_keys(self::LOGO_TYPES))]],
            3 => ['styles' => ['nullable', 'array', 'max:3'], 'styles.*' => [Rule::in(array_keys(self::STYLES))]],
            4 => [
                'colors' => ['nullable', 'array', 'max:8'], 'colors.*' => [Rule::in(array_keys(self::PALETTES))],
                'custom_colors' => ['nullable', 'string', 'max:200', 'regex:/^[#0-9a-zA-Z,\s]*$/'],
            ],
            5 => ['typography' => ['nullable', 'array', 'max:6'], 'typography.*' => [Rule::in(array_keys(self::TYPOGRAPHY))]],
            6 => [
                'target_audience' => ['nullable', 'string', 'max:2000'],
                'brand_values' => ['nullable', 'string', 'max:2000'],
                'personality' => ['nullable', 'array', 'max:5'], 'personality.*' => [Rule::in(self::PERSONALITY)],
                'competitors' => ['nullable', 'string', 'max:2000'],
            ],
            7 => [
                'inspiration_items' => ['nullable', 'array', 'max:6'],
                'inspiration_items.*' => ['integer', Rule::exists('portfolio_items', 'id')->where('is_active', true)],
                'uploads' => ['nullable', 'array', 'max:'.self::MAX_ATTACHMENTS],
                'uploads.*' => ['file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'mimetypes:image/jpeg,image/png,image/webp,image/gif,application/pdf'],
                'reference_urls' => ['nullable', 'string', 'max:2000'],
                'notes' => ['nullable', 'string', 'max:3000'],
            ],
            8 => [
                'name' => [$req, 'string', 'min:2', 'max:120'],
                'email' => [$req, 'email:rfc', 'max:190'],
                'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{6,40}$/'],
                'country' => ['nullable', 'string', 'max:80'],
                'preferred_contact' => ['nullable', Rule::in(array_keys(self::CONTACT_METHODS))],
            ],
            9 => [
                'package_slug' => ['nullable', Rule::in(self::packages()->pluck('slug')->all())],
                'terms_accepted' => [$lenient ? 'nullable' : 'accepted'],
            ],
            default => [],
        };

        return $rules;
    }

    public function messages(): array
    {
        return [
            'business_name.required' => 'Please enter your business name.',
            'keyword.required' => 'Please describe your business in a few words.',
            'name.required' => 'Please enter your name.',
            'email.required' => 'Please enter your email address so we can send your concepts.',
            'email.email' => 'Please enter a valid email address.',
            'phone.regex' => 'Please enter a valid phone number.',
            'terms_accepted.accepted' => 'Please accept the terms to submit your brief.',
            'styles.max' => 'Please choose up to three styles.',
            'inspiration_items.max' => 'Please choose up to six examples.',
            'uploads.max' => 'You can upload up to '.self::MAX_ATTACHMENTS.' files.',
            'uploads.*.max' => 'Each file must be 5 MB or smaller.',
            'uploads.*.mimes' => 'Upload JPG, PNG, WebP, GIF or PDF files only.',
            'custom_colors.regex' => 'Use colour names or hex codes separated by commas.',
        ];
    }

    /** Persist validated step data. Array fields not present are cleared (checkbox semantics). */
    public function save(Brief $brief, int $step, array $data, Request $request): void
    {
        $fields = collect($this->rules($step))->keys()->reject(fn ($k) => str_contains($k, '.') || $k === 'uploads')->all();

        foreach ($fields as $field) {
            $value = $data[$field] ?? null;
            if (is_string($value)) {
                $value = trim($value) === '' ? null : trim($value);
            }
            if ($field === 'email' && $value) {
                $value = strtolower($value);
            }
            if ($field === 'terms_accepted') {
                $value = (bool) $value;
            }
            if (is_array($value)) {
                $value = array_values(array_unique($value));
            }
            $brief->{$field} = $value;
        }

        if ($step === 7 && $request->hasFile('uploads')) {
            $remaining = self::MAX_ATTACHMENTS - $brief->attachments()->count();
            foreach (array_slice($request->file('uploads'), 0, max(0, $remaining)) as $file) {
                $path = $file->store('briefs/'.$brief->id, 'local'); // private disk
                $brief->attachments()->create([
                    'path' => $path,
                    'original_name' => mb_substr($file->getClientOriginalName(), 0, 200),
                    'mime' => $file->getMimeType(),
                    'size' => $file->getSize(),
                ]);
            }
        }

        $brief->current_step = $step;
        $brief->furthest_step = max($brief->furthest_step, min($step + 1, self::LAST));
        $brief->save();
    }

    /** Answers for the review screen, grouped by step. */
    public function summary(Brief $brief): array
    {
        $labels = fn (?array $keys, array $map) => collect($keys ?? [])->map(fn ($k) => is_array($map[$k] ?? null) ? $map[$k][0] : ($map[$k] ?? $k))->implode(', ');
        $inspiration = $brief->inspiration_items ? PortfolioItem::query()->whereIn('id', $brief->inspiration_items)->pluck('title')->implode(', ') : null;

        return [
            1 => ['Business name' => $brief->business_name, 'Business' => self::BUSINESS_STAGES[$brief->business_stage] ?? null,'Slogan' => $brief->slogan, 'Industry' => self::industries()[$brief->industry] ?? null, 'Keyword' => $brief->keyword, 'Description' => $brief->description],
            2 => ['Logo types' => $labels($brief->logo_types, self::LOGO_TYPES)],
            3 => ['Styles' => $labels($brief->styles, self::STYLES)],
            4 => ['Palettes' => $labels($brief->colors, self::PALETTES), 'Custom colours' => $brief->custom_colors],
            5 => ['Typography' => $labels($brief->typography, self::TYPOGRAPHY)],
            6 => ['Target customers' => $brief->target_audience, 'Brand values' => $brief->brand_values, 'Personality' => implode(', ', $brief->personality ?? []), 'Competitors' => $brief->competitors],
            7 => ['Portfolio picks' => $inspiration, 'Uploads' => $brief->attachments->pluck('original_name')->implode(', '), 'Reference links' => $brief->reference_urls, 'Notes' => $brief->notes],
            8 => ['Name' => $brief->name, 'Email' => $brief->email, 'Phone' => $brief->phone, 'Country' => $brief->country, 'Preferred contact' => self::CONTACT_METHODS[$brief->preferred_contact] ?? null],
        ];
    }

    public function progress(int $step): int
    {
        return (int) round(($step - 1) / (self::LAST - 1) * 100);
    }
}
