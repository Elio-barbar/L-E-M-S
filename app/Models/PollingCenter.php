<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingCenter extends Model
{
    use HasFactory;
    protected $table = 'polling_center';
    protected $primaryKey = 'center_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'center_id',
        'district_id',
        'city_id',
        'code',
        'name',
        'address',
        'geo_lat',
        'geo_lng',
        'type',
        'capacity',
        'contact_phone'
    ];

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id', 'city_id');
    }

    protected $casts = [
        'geo_lat' => 'decimal:6',
        'geo_lng' => 'decimal:6',
        'capacity' => 'integer'
    ];

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }

    public function pollingStations()
    {
        return $this->hasMany(PollingStation::class, 'center_id', 'center_id');
    }

    // Access zones through district
    public function zones()
    {
        return $this->hasManyThrough(
            ElectoralZone::class,
            'zone_district', // pivot table
            'district_id', // Foreign key on pivot table
            'zone_id', // Foreign key on ElectoralZone table
            'district_id', // Local key on PollingCenter
            'zone_id' // Local key on pivot table
        );
    }
}
