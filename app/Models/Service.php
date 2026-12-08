<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'benefits' => 'array',
        'process' => 'array',
        'deliverables' => 'array',
        'is_active' => 'boolean',
        'show_in_nav' => 'boolean',
    ];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort');
    }

    public function packageCategories()
    {
        return $this->hasMany(PackageCategory::class, 'service_slug', 'slug')->orderBy('sort');
    }

    public function url(): string
    {
        return route('services.show', $this->slug);
    }
}
