<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_animated' => 'boolean', 'is_featured' => 'boolean', 'is_active' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(PortfolioCategory::class, 'portfolio_category_id');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort')->orderBy('id');
    }

    public function thumbUrl(): string
    {
        return asset($this->thumb ?: $this->image);
    }

    public function imageUrl(): string
    {
        return asset($this->image);
    }

    public function altText(): string
    {
        return $this->alt ?: $this->title;
    }
}
