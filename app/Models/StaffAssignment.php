<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaffAssignment extends Model
{
    use HasFactory;
    protected $table = 'staff_assignment';
    protected $primaryKey = 'staff_asg_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'staff_asg_id',
        'election_id',
        'station_id',
        'staff_id',
        'duty',
        'shift_start_ts',
        'shift_end_ts'
    ];

    protected $casts = [
        'shift_start_ts' => 'datetime',
        'shift_end_ts' => 'datetime'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function station()
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }
}
