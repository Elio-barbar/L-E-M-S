<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ObserverReport extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'observer_report';
    protected $primaryKey = 'obs_report_id';

    protected $fillable = [
        'mission_id',
        'election_id',
        'scope',
        'submitted_ts',
        'findings_json',
        'scorecards_json',
        'url',
    ];

    protected $casts = [
        'findings_json' => 'array',
        'scorecards_json' => 'array',
        'submitted_ts' => 'datetime',
    ];

    public function mission(): BelongsTo
    {
        return $this->belongsTo(ObserverMission::class, 'mission_id', 'mission_id');
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }
}
