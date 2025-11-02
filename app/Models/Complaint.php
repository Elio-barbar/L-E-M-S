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

    protected $fillable = [
        'election_id',
        'filed_by',
        'polling_station_id',
        'complaint_type',
        'description',
        'complainant_name',
        'complainant_contact',
        'evidence',
        'status',
        'priority',
        'filed_at',
    ];

    protected $casts = [
        'evidence' => 'array',
        'filed_at' => 'datetime',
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
        return $this->belongsTo(Election::class);
    }

    public function filedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'filed_by');
    }

    public function pollingStation(): BelongsTo
    {
        return $this->belongsTo(PollingStation::class);
    }

    public function adjudication(): HasOne
    {
        return $this->hasOne(Adjudication::class);
    }

    /**
     * Configure activity logging options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['complaint_type', 'status', 'priority', 'description'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
