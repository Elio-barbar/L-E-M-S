<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ObserverAccreditation extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'observer_accreditation';
    protected $primaryKey = 'obs_acc_id';

    protected $fillable = [
        'mission_id',
        'election_id',
        'holder_name',
        'observer_id_number',
        'badge_no',
        'valid_from',
        'valid_to',
        'status',
    ];

    // Attribute aliases
    protected $appends = ['observer_name', 'badge_number'];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
    ];

    public function getObserverNameAttribute()
    {
        return $this->holder_name;
    }

    public function setObserverNameAttribute($value)
    {
        $this->attributes['holder_name'] = $value;
    }

    public function getBadgeNumberAttribute()
    {
        return $this->badge_no;
    }

    public function setBadgeNumberAttribute($value)
    {
        $this->attributes['badge_no'] = $value;
    }

    public function observerMission(): BelongsTo
    {
        return $this->belongsTo(ObserverMission::class, 'mission_id', 'mission_id');
    }

    public function election(): BelongsTo
    {
        return $this->belongsTo(Election::class, 'election_id', 'election_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ObserverReport::class, 'mission_id', 'mission_id');
    }
}
