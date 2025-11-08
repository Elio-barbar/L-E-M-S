<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VoteBatch extends Model
{
    use HasFactory;

    protected $table = 'vote_batch';
    protected $primaryKey = 'batch_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'batch_id',
        'station_id',
        'ballot_id',
        'opened_ts',
        'closed_ts',
        'batch_no',
        'sealed_bag_no'
    ];

    protected $casts = [
        'opened_ts' => 'datetime',
        'closed_ts' => 'datetime',
        'batch_no' => 'integer'
    ];

    public function ballot()
    {
        return $this->belongsTo(Ballot::class, 'ballot_id', 'ballot_id');
    }

    public function station()
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }

    public function votes()
    {
        return $this->hasMany(Vote::class, 'batch_id', 'batch_id');
    }

    public function countRecords()
    {
        return $this->hasMany(CountRecord::class, 'batch_id', 'batch_id');
    }
}
