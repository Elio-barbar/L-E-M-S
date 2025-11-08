<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class ZoneDistrict extends Pivot
{
    protected $table = 'zone_district';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'zone_id',
        'district_id'
    ];

    // This is a pivot model for many-to-many between ElectoralZone and District
}
