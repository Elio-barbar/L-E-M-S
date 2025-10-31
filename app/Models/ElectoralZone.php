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

    protected $fillable = [
        'zone_id',
        'code',
        'name_ar',
        'name_en',
        'seats_total',
        'seats_by_community_json',
        'diaspora_allowed',
        'district_id',
    ];

    public function district()
    {
        return $this->belongsTo(District::class, 'district_id', 'district_id');
    }
}
