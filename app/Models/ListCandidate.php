<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListCandidate extends Model
{
    protected $table = 'list_candidate';
    protected $primaryKey = 'list_candidate_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'list_candidate_id',
        'list_id',
        'candidate_id',
        'order_on_list', // Now nullable
        'eligibility_checked'
        // REMOVED: preferred_seat_quota_code, disqualified_reason
    ];

    protected $casts = [
        'eligibility_checked' => 'boolean'
    ];

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }
}
