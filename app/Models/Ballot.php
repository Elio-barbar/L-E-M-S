<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ballot extends Model
{
    use HasFactory;

    protected $table = 'ballot';
    protected $primaryKey = 'ballot_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ballot_id',
        'election_id',
        'zone_id',
        'design_version',
        'security_features' // TEXT field (watermarks, special inks, paper type)
    ];

    protected $casts = [
        'design_version' => 'integer'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function zone()
    {
        return $this->belongsTo(ElectoralZone::class, 'zone_id', 'zone_id');
    }

    public function voteBatches()
    {
        return $this->hasMany(VoteBatch::class, 'ballot_id', 'ballot_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'ballot_id', 'ballot_id');
    }
}
