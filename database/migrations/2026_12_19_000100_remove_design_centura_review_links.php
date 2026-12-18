<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** The review badges linked to the old Design Centura profiles. Only those exact links are cleared. */
return new class extends Migration
{
    private const URLS = [
        'google' => 'https://share.google/FQHuNasj78WBG8oln',
        'trustpilot' => 'https://www.trustpilot.com/review/designcentura.com?stars=5',
        'designrush' => 'https://www.designrush.com/agency/profile/design-centura',
        'techreviewer' => 'https://techreviewer.co/companies/design-centura',
        'reviewsio' => 'https://www.reviews.io/company-reviews/store/www.designcentura.com',
    ];

    public function up(): void
    {
        DB::table('review_platforms')->whereIn('url', array_values(self::URLS))->update(['url' => null]);
    }

    public function down(): void
    {
        foreach (self::URLS as $slug => $url) {
            DB::table('review_platforms')->where('slug', $slug)->whereNull('url')->update(['url' => $url]);
        }
    }
};
