<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Voter extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'voter';
    protected $primaryKey = 'voter_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'voter_id',
        'national_id',
        // UPDATED: Split names into first, middle, last for AR and EN
        'first_name_ar',
        'middle_name_ar',
        'last_name_ar',
        'first_name_en',
        'middle_name_en',
        'last_name_en',
        'dob',
        'gender',
        'religion_community',
        'domicile_district_id', // UPDATED: Changed from domicile_district_code to FK
        'disability',
        'preferred_lang',
        'phone',
        'details' // NEW field
    ];

    protected $casts = [
        'dob' => 'date',
        'disability' => 'boolean'
    ];

    // Helper accessor for full name in Arabic
    public function getFullNameArAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name_ar,
            $this->middle_name_ar,
            $this->last_name_ar
        ])));
    }

    // Helper accessor for full name in English
    public function getFullNameEnAttribute(): string
    {
        return trim(implode(' ', array_filter([
            $this->first_name_en,
            $this->middle_name_en,
            $this->last_name_en
        ])));
    }

    public function domicileDistrict()
    {
        return $this->belongsTo(District::class, 'domicile_district_id', 'district_id');
    }

    public function district()
    {
        return $this->belongsTo(District::class, 'domicile_district_id', 'district_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'voter_id', 'voter_id');
    }

    public function votingEligibilities()
    {
        return $this->hasMany(VotingEligibility::class, 'voter_id', 'voter_id');
    }

    public function voterOpinions()
    {
        return $this->hasMany(VoterOpinion::class, 'voter_id', 'voter_id');
    }

    // NEW: Lists submitted by this voter as agent
    public function submittedLists()
    {
        return $this->hasMany(ListEntity::class, 'submitting_agent_voter_id', 'voter_id');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['national_id', 'first_name_en', 'middle_name_en', 'last_name_en', 'phone', 'domicile_district_id', 'religion_community'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
