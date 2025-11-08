<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Candidate extends Model
{
    use HasFactory, LogsActivity;
    
    protected $table = 'candidate';
    protected $primaryKey = 'candidate_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'candidate_id',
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
        'photo_url',
        'education',
        'contact_email',
        'phone',
        'website',
        'status'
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

    public function lists()
    {
        return $this->belongsToMany(ListEntity::class, 'list_candidate', 'candidate_id', 'list_id');
    }

    // NEW: Many-to-many relationship with Party through candidate_party
    public function parties()
    {
        return $this->belongsToMany(Party::class, 'candidate_party', 'candidate_id', 'party_id')
            ->withPivot('start_date', 'end_date');
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['first_name_en', 'middle_name_en', 'last_name_en', 'status', 'contact_email', 'phone', 'religion_community'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
