<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean'];

    public const PLATFORMS = ['google' => 'Google Reviews', 'trustpilot' => 'Trustpilot', 'designrush' => 'DesignRush', 'techreviewer' => 'TechReviewer', 'reviewsio' => 'Reviews.io', 'video' => 'Video testimonial'];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    public function platformLabel(): ?string
    {
        return self::PLATFORMS[$this->platform] ?? $this->platform;
    }

    public function initials(): string
    {
        return collect(preg_split('/\s+/', trim($this->author)))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
    }
}
