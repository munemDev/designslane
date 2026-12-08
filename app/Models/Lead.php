<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['nda' => 'boolean', 'utm' => 'array'];

    public const STATUSES = ['new' => 'New', 'contacted' => 'Contacted', 'won' => 'Won', 'lost' => 'Lost', 'spam' => 'Spam'];

    public const TYPES = ['contact' => 'Contact form', 'quote' => 'Quote / brief', 'ai-agent' => 'AI Agent', 'package' => 'Package inquiry'];

    public const PROJECT_TYPES = ['Logo design', 'Logo + branding kit', 'Website design', 'Logo + website bundle', 'Social media creatives', 'Animated video', 'AI Agent'];

    public const BUDGETS = ['$100 – $200', '$200 – $500', '$500 – $1,000', '$1,000+'];
}
