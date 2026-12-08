<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Brief extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'logo_types' => 'array',
        'styles' => 'array',
        'colors' => 'array',
        'typography' => 'array',
        'personality' => 'array',
        'inspiration_items' => 'array',
        'utm' => 'array',
        'terms_accepted' => 'boolean',
        'skipped_at' => 'datetime',
        'submitted_at' => 'datetime',
    ];

    public const REVIEW_STATUSES = ['new' => 'New', 'in_progress' => 'In progress', 'needs_info' => 'Needs info', 'done' => 'Done', 'spam' => 'Spam'];

    protected static function booted(): void
    {
        static::creating(fn (Brief $b) => $b->uuid ??= (string) Str::uuid());
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    public function attachments()
    {
        return $this->hasMany(BriefAttachment::class);
    }

    public function package()
    {
        return $this->belongsTo(Package::class, 'package_slug', 'slug');
    }

    public function scopeFinished(Builder $q): Builder
    {
        return $q->whereIn('status', ['submitted', 'skipped']);
    }

    public function isFinished(): bool
    {
        return in_array($this->status, ['submitted', 'skipped'], true);
    }

    public function wasSkipped(): bool
    {
        return $this->skipped_at !== null;
    }
}
