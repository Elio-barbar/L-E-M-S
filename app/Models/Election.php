<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Election extends Model
{
    use HasFactory, LogsActivity;

    protected $table = 'election';
    protected $primaryKey = 'election_id';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'election_id', 'code', 'name', 'type', 'decree_no', 'announcement_date', 'election_date', 'start_time', 'end_time', 'status', 'law_version', 'notes'
    ];

    protected $casts = [
        'election_date' => 'date',
        'announcement_date' => 'date',
    ];

    // Relationships
    public function phases()
    {
        return $this->hasMany(ElectionPhase::class, 'election_id', 'election_id');
    }

    public function lists()
    {
        return $this->hasMany(ListEntity::class, 'election_id', 'election_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'election_id', 'election_id');
    }

    public function eligibilities()
    {
        return $this->hasMany(VotingEligibility::class, 'election_id', 'election_id');
    }

    // Get all candidates for this election (through lists)
    public function candidates()
    {
        return $this->hasManyThrough(
            Candidate::class,
            ListEntity::class,
            'election_id',    // Foreign key on lists table
            'candidate_id',   // Foreign key on list_candidate pivot
            'election_id',    // Local key on elections table
            'list_id'         // Local key on lists table
        )->distinct();
    }

    // Get statistics for this election
    public function getStatistics()
    {
        // Get all electoral zones (all 15 constituencies in Lebanon)
        // Eager load community seats and districts for detailed view
        $allZones = ElectoralZone::with(['communitySeats', 'districts'])->get();
        
        // Get unique zones from lists (zones that have lists in this election)
        $zonesWithListsIds = $this->lists()->distinct('zone_id')->pluck('zone_id');
        $zonesWithLists = ElectoralZone::with(['communitySeats', 'districts'])
            ->whereIn('zone_id', $zonesWithListsIds)
            ->get();
        
        // Count candidates (distinct candidates in any list for this election)
        $candidatesCount = DB::table('list_candidate')
            ->join('list', 'list_candidate.list_id', '=', 'list.list_id')
            ->where('list.election_id', $this->election_id)
            ->distinct('list_candidate.candidate_id')
            ->count('list_candidate.candidate_id');

        // Total seats from all zones (128 total for Lebanon)
        $totalSeats = $allZones->sum('seats_total');

        // Calculate registered voters: registrations + candidates
        $registrationsCount = $this->registrations()->count();
        $totalRegisteredVoters = $registrationsCount + $candidatesCount;

        return [
            'constituencies_count' => $allZones->count(),
            'constituencies' => $allZones,
            'constituencies_with_lists' => $zonesWithLists,
            'lists_count' => $this->lists()->count(),
            'candidates_count' => $candidatesCount,
            'total_seats' => $totalSeats,
            'registered_voters' => $totalRegisteredVoters,
            'eligible_voters' => $this->eligibilities()->where('is_eligible', true)->count(),
            'phases_count' => $this->phases()->count(),
        ];
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'type', 'election_date', 'status', 'decree_no'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
