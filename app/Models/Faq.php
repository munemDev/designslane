<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean'];

    public const GROUPS = ['home' => 'Homepage', 'logo-design' => 'Logo Design', 'web-design' => 'Web Design', 'animated-videos' => 'Animation', 'branding' => 'Branding', 'social-digital' => 'Social & Digital', 'contact' => 'Contact', 'ai-agent' => 'AI Agent'];

    public function scopeGroup(Builder $q, string $group): Builder
    {
        return $q->where('group', $group)->where('is_active', true)->orderBy('sort');
    }
}
