<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debate extends Model
{
    use HasFactory;

    protected $table = 'debate';
    protected $primaryKey = 'debate_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'debate_id',
        'election_id',
        'topic',
        'host_org',
        'venue',
        'start_ts',
        'end_ts',
        'broadcast_url',
        'status'
    ];

    protected $casts = [
        'start_ts' => 'datetime',
        'end_ts' => 'datetime'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function participants()
    {
        return $this->hasMany(DebateParticipant::class, 'debate_id', 'debate_id');
    }
}
