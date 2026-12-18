<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_featured' => 'boolean', 'is_active' => 'boolean', 'price_cents' => 'integer'];

    public function category()
    {
        return $this->belongsTo(PackageCategory::class, 'package_category_id');
    }

    public function features()
    {
        return $this->hasMany(PackageFeature::class)->orderBy('sort');
    }

    public function scopeAvailable(Builder $q): Builder
    {
        return $q->where('is_active', true)->whereHas('category', fn ($c) => $c->where('is_active', true));
    }

    public function formattedPrice(): string
    {
        $symbol = $this->currency === 'USD' ? '$' : $this->currency.' ';
        $amount = $this->price_cents / 100;

        return $symbol.(fmod($amount, 1.0) === 0.0 ? number_format($amount) : number_format($amount, 2));
    }

    /** "Logo Design Bronze": category and tier, as shown on orders and emails. */
    public function label(): string
    {
        return trim($this->category?->name.' '.$this->name);
    }

    public function orderUrl(): string
    {
        return route('order', ['package' => $this->slug]);
    }
}
