<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Result extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $fillable = [
        'election_id',
        'electoral_zone_id',
        'candidate_id',
        'list_id',
        'total_votes',
        'preferential_votes',
        'vote_percentage',
        'seats_won',
        'rank',
        'is_winner',
        'is_published',
        'published_at',
        'notes',
    ];

    protected $casts = [
        'is_winner' => 'boolean',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'vote_percentage' => 'decimal:2',
    ];

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class);
    }

    public function electoralZone(): BelongsTo
    {
        return $this->belongsTo(ElectoralZone::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function list(): BelongsTo
    {
        return $this->belongsTo(ListEntity::class, 'list_id');
    }

    public function history(): HasMany
    {
        return $this->hasMany(ResultHistory::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['total_votes', 'seats_won', 'is_winner', 'is_published', 'rank'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
