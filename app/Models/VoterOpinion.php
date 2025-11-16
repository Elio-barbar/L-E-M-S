<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\PartyScope;
use App\Models\Voter;
use App\Models\Election;
use App\Models\Party;
use App\Models\Candidate;
use App\Models\ListEntity;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class VoterOpinion extends Model
{
    protected $table = 'voter_opinion';
    protected $primaryKey = 'opinion_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'opinion_id', 'voter_id', 'election_id', 'subject_type', 'subject_id', 'sentiment', 'survey_date', 'notes'
    ];

    protected $casts = [
        'survey_date' => 'date',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new PartyScope);
    }

    public function voter()
    {
        return $this->belongsTo(Voter::class, 'voter_id');
    }

    public function recordedBy()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id');
    }

    public function subject(): MorphTo
    {
        return $this->morphTo('subject', 'subject_type', 'subject_id');
    }
}
