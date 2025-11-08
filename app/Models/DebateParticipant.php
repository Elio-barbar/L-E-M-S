<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebateParticipant extends Model
{
    use HasFactory;

    protected $table = 'debate_participant';
    protected $primaryKey = 'deb_part_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'deb_part_id',
        'debate_id',
        'candidate_id',
        'role'
    ];

    public function debate()
    {
        return $this->belongsTo(Debate::class, 'debate_id', 'debate_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }
}
