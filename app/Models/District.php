<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class District extends Model
{
    use HasFactory;
    protected $table = 'district';
    protected $primaryKey = 'district_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'district_id',
        'gov_id',
        'code',
        'name_ar',
        'name_en'
    ];

    public function governorate()
    {
        return $this->belongsTo(Governorate::class, 'gov_id', 'gov_id');
    }

    public function cities()
    {
        return $this->hasMany(City::class, 'district_id', 'district_id');
    }

    public function pollingCenters()
    {
        return $this->hasMany(PollingCenter::class, 'district_id', 'district_id');
    }

    // Many-to-many relationship with ElectoralZone through zone_district
    public function electoralZones()
    {
        return $this->belongsToMany(ElectoralZone::class, 'zone_district', 'district_id', 'zone_id');
    }

    // Voters with this district as domicile
    public function voters()
    {
        return $this->hasMany(Voter::class, 'domicile_district_id', 'district_id');
    }
}
