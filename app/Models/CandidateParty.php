<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class CandidateParty extends Pivot
{
    protected $table = 'candidate_party';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'candidate_id',
        'party_id',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date'
    ];

    // This is a pivot model for many-to-many between Candidate and Party
}
