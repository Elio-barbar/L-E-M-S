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

    protected $fillable = ['registration_id','election_id','voter_id','station_id','sequence_no','registered_at_ts'];

    public function voter()
    {
        return $this->belongsTo(Voter::class, 'voter_id', 'voter_id');
    }

    public function station()
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }
}
