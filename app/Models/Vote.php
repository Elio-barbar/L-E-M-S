<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vote extends Model
{
    use HasFactory;

    protected $table = 'vote';
    protected $primaryKey = 'vote_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'vote_id',
        'batch_id',
        'ballot_id',
        'voter_id', // NEW field
        'list_id',
        'preferential_candidate_id',
        'recorded_ts',
        'is_valid',
        'invalid_reason'
    ];

    protected $casts = [
        'recorded_ts' => 'datetime',
        'is_valid' => 'boolean'
    ];

    public function batch()
    {
        return $this->belongsTo(VoteBatch::class, 'batch_id', 'batch_id');
    }

    public function ballot()
    {
        return $this->belongsTo(Ballot::class, 'ballot_id', 'ballot_id');
    }

    public function voter()
    {
        return $this->belongsTo(Voter::class, 'voter_id', 'voter_id');
    }

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }

    public function preferentialCandidate()
    {
        return $this->belongsTo(Candidate::class, 'preferential_candidate_id', 'candidate_id');
    }
}
