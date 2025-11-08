<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Registration extends Model
{
    use HasFactory;
    protected $table = 'registration';
    
    protected $primaryKey = 'registration_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'registration_id',
        'election_id',
        'voter_id',
        'station_id',
        'sequence_no',
        'is_diaspora', // NEW field
        'diaspora_country_code', // NEW field
        'registered_at_ts',
        'voting_status',
        'voting_timestamp'
    ];

    protected $casts = [
        'is_diaspora' => 'boolean',
        'registered_at_ts' => 'datetime',
        'voting_timestamp' => 'datetime'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function voter()
    {
        return $this->belongsTo(Voter::class, 'voter_id', 'voter_id');
    }

    public function station()
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }
}
