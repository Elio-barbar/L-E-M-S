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

    protected $table = 'result';
    protected $primaryKey = 'result_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'result_id',
        'election_id',
        'zone_id',
        'candidate_id',
        'list_id',
        'total_list_votes_in_zone',
        'total_preferential_votes',
        'rank_in_list',
        'seats_won',
        'is_winner',
        'status',
        'published_at'
    ];

    protected $casts = [
        'is_winner' => 'boolean',
        'published_at' => 'datetime',
        'total_list_votes_in_zone' => 'integer',
        'total_preferential_votes' => 'integer',
        'rank_in_list' => 'integer',
        'seats_won' => 'integer'
    ];

    public function election()
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function zone()
    {
        return $this->belongsTo(ElectoralZone::class, 'zone_id', 'zone_id');
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }

    public function list()
    {
        return $this->belongsTo(ListEntity::class, 'list_id', 'list_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['total_votes', 'seats_won', 'is_winner', 'is_published', 'rank_position'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
