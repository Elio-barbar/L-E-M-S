<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable, LogsActivity;

    protected $table = 'user';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'username',
        'password_hash',
        'first_name_en', // UPDATED: Split name
        'middle_name_en', // UPDATED: Split name
        'last_name_en', // UPDATED: Split name
        'first_name_ar', // UPDATED: Split name
        'middle_name_ar', // UPDATED: Split name
        'last_name_ar', // UPDATED: Split name
        'email',
        'phone',
        'dob', // NEW
        'gender', // NEW
        'status',
        'party_id', // NEW: Link to Party for Party Managers
        'staff_id', // NEW: Link to Staff
        'candidate_id', // NEW: Link to Candidate
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password_hash',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'dob' => 'date',
    ];

    // Helper accessor to get full name in Arabic
    public function getFullNameArAttribute()
    {
        return trim(implode(' ', array_filter([
            $this->first_name_ar,
            $this->middle_name_ar,
            $this->last_name_ar
        ])));
    }

    // Helper accessor to get full name in English
    public function getFullNameEnAttribute()
    {
        return trim(implode(' ', array_filter([
            $this->first_name_en,
            $this->middle_name_en,
            $this->last_name_en
        ])));
    }

    public function roleAssignments()
    {
        return $this->hasMany(RoleAssignment::class, 'user_id', 'user_id');
    }

    public function staffRecords()
    {
        return $this->hasMany(Staff::class, 'user_id', 'user_id');
    }

    /**
     * Get user's roles through role_assignment table
     */
    public function roles()
    {
        return $this->belongsToMany(
            Role::class,
            'role_assignment',
            'user_id',
            'role_id',
            'user_id',
            'role_id'
        );
    }

    /**
     * Get the party this user manages (if they are a Party Manager)
     */
    public function party()
    {
        return $this->belongsTo(Party::class, 'party_id', 'party_id');
    }

    /**
     * Get the staff record associated with this user
     */
    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    /**
     * Check if user has a specific role
     */
    public function hasRole($roleCode)
    {
        return $this->roles()->where('code', $roleCode)->exists();
    }

    /**
     * Get the candidate record associated with this user
     */
    public function candidate()
    {
        return $this->belongsTo(Candidate::class, 'candidate_id', 'candidate_id');
    }

    /**
     * Get the password for authentication
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Update last login info (DISABLED - columns don't exist in current schema)
     */
    // public function updateLastLogin($ip): void
    // {
    //     $this->update([
    //         'last_login_at' => now(),
    //         'last_login_ip' => $ip,
    //     ]);
    // }

    /**
     * Configure activity logging options
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'email', 'phone', 'status', 'password'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
