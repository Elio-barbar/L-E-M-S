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
    public $timestamps = false;

    protected $fillable = [
        'obs_acc_id',
        'mission_id',
        'badge_no',
        'holder_first_name_ar', // UPDATED: Split name
        'holder_middle_name_ar', // UPDATED: Split name
        'holder_last_name_ar', // UPDATED: Split name
        'holder_first_name_en', // UPDATED: Split name
        'holder_middle_name_en', // UPDATED: Split name
        'holder_last_name_en', // UPDATED: Split name
        'valid_from',
        'valid_to'
    ];

    // Helper accessors for full names
    public function getHolderFullNameArAttribute()
    {
        return trim(implode(' ', array_filter([
            $this->holder_first_name_ar,
            $this->holder_middle_name_ar,
            $this->holder_last_name_ar
        ])));
    }

    public function getHolderFullNameEnAttribute()
    {
        return trim(implode(' ', array_filter([
            $this->holder_first_name_en,
            $this->holder_middle_name_en,
            $this->holder_last_name_en
        ])));
    }

    // Attribute aliases
    protected $appends = ['holder_full_name_en', 'holder_full_name_ar', 'badge_number'];

    protected $casts = [
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
    ];

    // Accessor for full English name (for API compatibility)
    public function getObserverNameAttribute()
    {
        return $this->holder_full_name_en;
    }

    // Mutator to set split names from a single name string
    public function setObserverNameAttribute($value)
    {
        if ($value) {
            $parts = explode(' ', trim($value));
            $this->holder_first_name_en = $parts[0] ?? '';
            $this->holder_middle_name_en = isset($parts[2]) ? $parts[1] : null;
            $this->holder_last_name_en = isset($parts[2]) ? $parts[2] : ($parts[1] ?? '');
        }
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
