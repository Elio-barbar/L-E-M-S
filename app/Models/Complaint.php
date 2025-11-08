<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Complaint extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'complaint';
    protected $primaryKey = 'complaint_id';
    public $timestamps = false;

    protected $fillable = [
        'complaint_id',
        'election_id',
        'filed_by_type',
        'filed_by_ref',
        'station_id',
        'filed_ts',
        'category',
        'description',
        'evidence_url',
        'status',
        'priority'
    ];

    protected $casts = [
        'filed_ts' => 'datetime'
    ];

    protected $appends = ['id'];

    /**
     * Get 'id' as an alias for 'complaint_id'
     */
    public function getIdAttribute()
    {
        return $this->complaint_id;
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function pollingStation(): BelongsTo
    {
        return $this->belongsTo(PollingStation::class, 'station_id', 'station_id');
    }

    public function adjudication(): HasOne
    {
        return $this->hasOne(Adjudication::class, 'complaint_id', 'complaint_id');
    }

    /**
     * Configure activity logging options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['category', 'status', 'priority', 'description'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
