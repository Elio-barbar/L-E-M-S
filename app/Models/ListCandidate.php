<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ListCandidate extends Model
{
    protected $table = 'list_candidate';
    protected $primaryKey = 'list_candidate_id';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['list_candidate_id','list_id','candidate_id','order_on_list','preferred_seat_quota_code','eligibility_checked','disqualified_reason'];

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }
}
