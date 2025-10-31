<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Scopes\PartyScope;
use App\Models\Voter;
use App\Models\Party;
use App\Models\User;

class VoterOpinion extends Model
{
    protected $table = 'voter_opinions';
    protected $primaryKey = 'opinion_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'opinion_id', 'voter_id', 'party_id', 'user_id', 'sentiment', 'notes', 'survey_date'
    ];

    protected static function booted()
    {
        static::addGlobalScope(new PartyScope);
    }

    public function voter()
    {
        return $this->belongsTo(Voter::class, 'voter_id');
    }

    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
