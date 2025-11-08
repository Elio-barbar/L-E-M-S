<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;
    protected $table = 'staff';
    protected $primaryKey = 'staff_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'staff_id',
        'user_id', // NEW field - FK to user table
        'national_id',
        // UPDATED: Split names into first, middle, last for AR and EN
        'first_name_ar',
        'middle_name_ar',
        'last_name_ar',
        'first_name_en',
        'middle_name_en',
        'last_name_en',
        'role_type',
        'contact_phone',
        'email'
        // REMOVED: trainings_json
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

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function staffAssignments()
    {
        return $this->hasMany(StaffAssignment::class, 'staff_id', 'staff_id');
    }

    // Count records counted by this staff member
    public function countRecords()
    {
        return $this->hasMany(CountRecord::class, 'counted_by_staff_id', 'staff_id');
    }
}
