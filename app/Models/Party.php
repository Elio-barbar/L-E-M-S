<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    use HasFactory;

    protected $table = 'party';
    protected $primaryKey = 'party_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false; // Disable timestamps - table doesn't have created_at/updated_at

    protected $fillable = [
        'party_id',
        'name',
        'acronym',
        'registration_no',
        'founded_on',
        'hq_address',
        'logo_url', // NEW field
        'website'
    ];

    // Relationship: Many-to-many with Candidate through candidate_party
    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'candidate_party', 'party_id', 'candidate_id')
            ->withPivot('start_date', 'end_date');
    }

    // Relationship: Many-to-many with Alliance through party_alliance
    public function alliances()
    {
        return $this->belongsToMany(Alliance::class, 'party_alliance', 'party_id', 'alliance_id')
            ->withPivot('role', 'start_on', 'end_on');
    }
}
