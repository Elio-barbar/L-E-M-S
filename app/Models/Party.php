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
        'leader', // NEW
        'ideology', // NEW
        'hq_address',
        'logo_url',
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

    // Custom accessor: Get all lists that this party's candidates are in
    public function lists()
    {
        return ListEntity::whereHas('candidates', function ($query) {
            $query->whereHas('parties', function ($subQuery) {
                $subQuery->where('party.party_id', $this->party_id);
            });
        });
    }

    // Relationship: Users who manage this party
    public function managers()
    {
        return $this->hasMany(User::class, 'party_id', 'party_id');
    }
}
