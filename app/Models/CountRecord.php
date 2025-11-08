<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CountRecord extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'count_record';
    protected $primaryKey = 'count_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'count_id',
        'batch_id',
        'counted_by_staff_id', // UPDATED: FK to staff table
        'count_ts', // NEW field
        'count_date', // NEW field
        'remarks',
        'signed_protocol_url',
        'status' // NEW field
    ];

    protected $casts = [
        'count_ts' => 'datetime',
        'count_date' => 'date'
    ];

    public function batch()
    {
        return $this->belongsTo(VoteBatch::class, 'batch_id', 'batch_id');
    }

    public function countedByStaff()
    {
        return $this->belongsTo(Staff::class, 'counted_by_staff_id', 'staff_id');
    }

    // One-to-many relationships with normalized count tables
    public function listTotals()
    {
        return $this->hasMany(CountListTotal::class, 'count_id', 'count_id');
    }

    public function candidateTotals()
    {
        return $this->hasMany(CountCandidateTotal::class, 'count_id', 'count_id');
    }
}
