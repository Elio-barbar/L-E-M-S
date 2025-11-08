<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ListEntity extends Model
{
    use HasFactory;
    protected $table = 'list';
    protected $primaryKey = 'list_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'list_id',
        'election_id',
        'zone_id',
        'name',
        'slogan',
        'list_no',
        'submitting_agent_voter_id', // UPDATED: Changed from submitting_agent_name to FK
        'deposit_receipt_no',
        'approved',
        'color',
        'logo_url' // NEW field
    ];

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'list_candidate', 'list_id', 'candidate_id')
            ->withPivot('order_on_list', 'eligibility_checked');
    }

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function zone()
    {
        return $this->belongsTo(ElectoralZone::class, 'zone_id', 'zone_id');
    }

    // NEW: Relationship to submitting agent (voter)
    public function submittingAgent()
    {
        return $this->belongsTo(Voter::class, 'submitting_agent_voter_id', 'voter_id');
    }
}
