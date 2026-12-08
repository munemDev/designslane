<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMetadata extends Model
{
    protected $table = 'seo_metadata';

    protected $guarded = ['id'];

    protected $casts = ['noindex' => 'boolean'];
}
