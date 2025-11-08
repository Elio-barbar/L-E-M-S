<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ZoneCommunitySeat extends Model
{
    use HasFactory;

    protected $table = 'zone_community_seat';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'zone_id',
        'community_name',
        'seat_count'
    ];

    // Composite primary key is handled in migration
    // Laravel doesn't fully support composite PKs, but queries will work

    public function zone()
    {
        return $this->belongsTo(ElectoralZone::class, 'zone_id', 'zone_id');
    }
}
