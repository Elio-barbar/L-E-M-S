<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class MediaTag extends Pivot
{
    protected $table = 'media_tag';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'media_id',
        'tag_id'
    ];

    // This is a pivot model for many-to-many between MediaReport and Tag
}
