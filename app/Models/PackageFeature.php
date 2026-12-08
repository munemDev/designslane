<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageFeature extends Model
{
    public $timestamps = false;

    protected $guarded = ['id'];

    protected $casts = ['is_heading' => 'boolean'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}
