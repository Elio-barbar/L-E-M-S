<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ElectionPhase extends Model
{
    use HasFactory;

    protected $table = 'election_phase';
    protected $primaryKey = 'phase_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'phase_id',
        'election_id',
        'name',
        'start_ts',
        'end_ts',
        'status',
        'remarks'
    ];

    protected $casts = [
        'start_ts' => 'datetime',
        'end_ts' => 'datetime',
    ];

    // Relationship: Belongs to Election
    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }
}
