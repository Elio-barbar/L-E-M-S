<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotingEligibility extends Model
{
    use HasFactory;

    protected $table = 'voting_eligibility';
    protected $primaryKey = 'elig_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['elig_id','election_id','voter_id','zone_id','district_id','is_eligible','reason','assigned_by_rule_version'];

    public function voter()
    {
        return $this->belongsTo(Voter::class, 'voter_id', 'voter_id');
    }

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }
}
