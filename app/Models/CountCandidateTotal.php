<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CountCandidateTotal extends Model
{
    use HasFactory;

    protected $table = 'count_candidate_total';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'count_id',
        'candidate_id',
        'vote_count'
    ];

    protected $casts = [
        'vote_count' => 'integer'
    ];

    public function countRecord()
    {
        return $this->belongsTo(CountRecord::class, 'count_id', 'count_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }
}
