<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class ObserverMission extends Model
{
    use HasFactory, HasUuids, LogsActivity;

    protected $table = 'observer_mission';
    protected $primaryKey = 'mission_id';

    protected $fillable = [
        'org_name',
        'type',
        'contact_person',
        'contact_email',
        'contact_phone',
        'accreditation_status',
        'accred_decree_no',
    ];

    // Attribute aliases for better API naming
    protected $appends = ['organization_name', 'organization_type', 'status'];

    public function getOrganizationNameAttribute()
    {
        return $this->org_name;
    }

    public function setOrganizationNameAttribute($value)
    {
        $this->attributes['org_name'] = $value;
    }

    public function getOrganizationTypeAttribute()
    {
        return $this->type;
    }

    public function setOrganizationTypeAttribute($value)
    {
        $this->attributes['type'] = $value;
    }

    public function getStatusAttribute()
    {
        return $this->accreditation_status;
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['accreditation_status'] = $value;
    }

    public function accreditations(): HasMany
    {
        return $this->hasMany(ObserverAccreditation::class, 'mission_id', 'mission_id');
    }

    /**
     * Configure activity logging options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['organization_name', 'organization_type', 'accreditation_status', 'accreditation_date', 'mandate'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
