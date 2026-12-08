<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BriefAttachment extends Model
{
    protected $guarded = ['id'];

    public function brief()
    {
        return $this->belongsTo(Brief::class);
    }
}
