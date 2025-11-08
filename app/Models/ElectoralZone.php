<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectoralZone extends Model
{
    use HasFactory;
    protected $table = 'electoral_zone';
    protected $primaryKey = 'zone_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'zone_id',
        'code',
        'name_ar',
        'name_en',
        'seats_total',
        'diaspora_allowed'
        // REMOVED: seats_by_community_json (now in zone_community_seat table)
        // REMOVED: district_id (now in zone_district many-to-many table)
    ];

    // NEW: One-to-many relationship with zone_community_seat
    public function communitySeats()
    {
        return $this->hasMany(ZoneCommunitySeat::class, 'zone_id', 'zone_id');
    }

    // NEW: Many-to-many relationship with District through zone_district
    public function districts()
    {
        return $this->belongsToMany(District::class, 'zone_district', 'zone_id', 'district_id');
    }

    // Relationship: One zone has many lists
    public function lists()
    {
        return $this->hasMany(ListEntity::class, 'zone_id', 'zone_id');
    }
}
