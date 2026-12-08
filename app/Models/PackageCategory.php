<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PackageCategory extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_active' => 'boolean', 'show_on_home' => 'boolean'];

    public function packages()
    {
        return $this->hasMany(Package::class)->orderBy('sort')->chaperone('category');
    }

    public function activePackages()
    {
        return $this->packages()->where('is_active', true)->with('features');
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort');
    }
}
