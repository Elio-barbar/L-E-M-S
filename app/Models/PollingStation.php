<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PollingStation extends Model
{
    use HasFactory;
    protected $table = 'polling_station';
    protected $primaryKey = 'station_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'station_id',
        'center_id',
        'code',
        'station_no',
        'capacity',
        'accessibility'
    ];

    protected $casts = [
        'capacity' => 'integer',
        'accessibility' => 'boolean'
    ];

    public function center()
    {
        return $this->belongsTo(PollingCenter::class, 'center_id', 'center_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'station_id', 'station_id');
    }

    public function staffAssignments()
    {
        return $this->hasMany(StaffAssignment::class, 'station_id', 'station_id');
    }

    public function voteBatches()
    {
        return $this->hasMany(VoteBatch::class, 'station_id', 'station_id');
    }
}
