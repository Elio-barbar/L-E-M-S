<?php

namespace App\Services\Party;

use App\Models\Election;
use App\Models\Voter;
use App\Models\VoterOpinion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Demographics Analysis Service for Party Portal
 * 
 * Analyzes voter demographics for party targeting and strategy.
 */
class DemographicsService
{
    /**
     * Get overall demographics summary
     */
    public function getDemographicsSummary(string $electionId): array
    {
        $voters = $this->getPartyVoters($electionId);

        return [
            'total_voters' => $voters->count(),
            'gender_breakdown' => $this->calculateGenderBreakdown($voters),
            'age_breakdown' => $this->calculateAgeBreakdown($voters),
            'religion_breakdown' => $this->calculateReligionBreakdown($voters),
        ];
    }

    /**
     * Get demographics by electoral zone
     */
    public function getDemographicsByZone(string $electionId): Collection
    {
        return Voter::whereHas('voterOpinions', function ($query) use ($electionId) {
                $query->where('election_id', $electionId);
            })
            ->with('electoralZone')
            ->get()
            ->groupBy('electoral_zone_id')
            ->map(function ($voters, $zoneId) {
                return [
                    'zone_id' => $zoneId,
                    'zone_name' => $voters->first()->electoralZone?->name_en ?? 'Unknown',
                    'total_voters' => $voters->count(),
                    'gender_breakdown' => $this->calculateGenderBreakdown($voters),
                    'age_breakdown' => $this->calculateAgeBreakdown($voters),
                    'religion_breakdown' => $this->calculateReligionBreakdown($voters),
                ];
            })
            ->values();
    }

    /**
     * Get age demographics details
     */
    public function getAgeDistribution(string $electionId): array
    {
        $voters = $this->getPartyVoters($electionId);

        $ageGroups = [
            '18-25' => ['min' => 18, 'max' => 25],
            '26-35' => ['min' => 26, 'max' => 35],
            '36-45' => ['min' => 36, 'max' => 45],
            '46-55' => ['min' => 46, 'max' => 55],
            '56-65' => ['min' => 56, 'max' => 65],
            '66+' => ['min' => 66, 'max' => 999],
        ];

        $distribution = [];
        $total = $voters->count();

        foreach ($ageGroups as $label => $range) {
            $count = $voters->filter(function ($voter) use ($range) {
                $age = $voter->age;
                return $age >= $range['min'] && $age <= $range['max'];
            })->count();

            $distribution[$label] = [
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0,
            ];
        }

        return [
            'total_voters' => $total,
            'distribution' => $distribution,
            'average_age' => round($voters->avg('age'), 1),
            'median_age' => $this->calculateMedianAge($voters),
        ];
    }

    /**
     * Get gender breakdown with sentiment correlation
     */
    public function getGenderAnalysis(string $electionId): array
    {
        $voters = $this->getPartyVoters($electionId);

        $genders = ['male', 'female', 'other'];
        $analysis = [];

        foreach ($genders as $gender) {
            $genderVoters = $voters->where('gender', $gender);
            $count = $genderVoters->count();

            // Get sentiment data for this gender
            $sentimentData = VoterOpinion::where('election_id', $electionId)
                ->whereIn('voter_id', $genderVoters->pluck('id'))
                ->selectRaw('sentiment, COUNT(*) as count')
                ->groupBy('sentiment')
                ->pluck('count', 'sentiment');

            // Map detailed sentiments to broad categories
            $pos = $sentimentData->only(['Strong Support', 'Support', 'Leaning', 'With'])->sum();
            $neg = $sentimentData->only(['Opposed', 'Strong Opposition', 'Against'])->sum();
            $neu = $sentimentData->only(['Undecided', 'Unknown', 'Neutral'])->sum();
            $undec = $sentimentData->only(['Undecided'])->sum(); // Keep undecided specific if needed

            $analysis[$gender] = [
                'count' => $count,
                'percentage' => $voters->count() > 0 ? round(($count / $voters->count()) * 100, 2) : 0,
                'sentiment' => [
                    'positive' => $pos,
                    'negative' => $neg,
                    'undecided' => $undec,
                    'neutral' => $neu,
                ],
            ];
        }

        return $analysis;
    }

    /**
     * Get religion breakdown with sentiment correlation
     */
    public function getReligionAnalysis(string $electionId): array
    {
        $voters = $this->getPartyVoters($electionId);

        return $voters->groupBy('religion')->map(function ($religionVoters, $religion) use ($electionId, $voters) {
            $count = $religionVoters->count();

            // Get sentiment data for this religion
            $sentimentData = VoterOpinion::where('election_id', $electionId)
                ->whereIn('voter_id', $religionVoters->pluck('id'))
                ->selectRaw('sentiment, COUNT(*) as count')
                ->groupBy('sentiment')
                ->pluck('count', 'sentiment');
            
            // Map detailed sentiments to broad categories
            // $sentimentData is now a Collection from pluck
            $sentimentColl = $sentimentData; 
            
            $pos = $sentimentColl->only(['Strong Support', 'Support', 'Leaning', 'With'])->sum();
            $neg = $sentimentColl->only(['Opposed', 'Strong Opposition', 'Against'])->sum();
            $neu = $sentimentColl->only(['Undecided', 'Unknown', 'Neutral'])->sum();
            $undec = $sentimentColl->only(['Undecided'])->sum();

            return [
                'religion' => $religion ?? 'Unknown',
                'count' => $count,
                'percentage' => $voters->count() > 0 ? round(($count / $voters->count()) * 100, 2) : 0,
                'sentiment' => [
                    'positive' => $pos,
                    'negative' => $neg,
                    'undecided' => $undec,
                    'neutral' => $neu,
                ],
            ];
        })->values()->toArray();
    }

    /**
     * Get target demographics (underrepresented groups)
     */
    public function getTargetDemographics(string $electionId): array
    {
        $voters = $this->getPartyVoters($electionId);
        $total = $voters->count();

        if ($total === 0) {
            return ['message' => 'No voter data available'];
        }

        $targets = [];

        // Find underrepresented age groups (below 15%)
        $ageBreakdown = $this->calculateAgeBreakdown($voters);
        foreach ($ageBreakdown as $group => $data) {
            if ($data['percentage'] < 15) {
                $targets[] = [
                    'type' => 'age',
                    'group' => $group,
                    'current_percentage' => $data['percentage'],
                    'current_count' => $data['count'],
                    'priority' => 'high',
                ];
            }
        }

        // Find underrepresented genders
        $genderBreakdown = $this->calculateGenderBreakdown($voters);
        foreach ($genderBreakdown as $gender => $data) {
            if ($data['percentage'] < 35) {
                $targets[] = [
                    'type' => 'gender',
                    'group' => ucfirst($gender),
                    'current_percentage' => $data['percentage'],
                    'current_count' => $data['count'],
                    'priority' => 'medium',
                ];
            }
        }

        return [
            'total_voters' => $total,
            'underrepresented_groups' => $targets,
            'recommendation' => count($targets) > 0 
                ? 'Focus outreach on identified underrepresented groups' 
                : 'Demographics are well-balanced',
        ];
    }

    /**
     * Get voters by a specific demographic filter
     */
    public function getVotersByDemographic(string $electionId, array $filters): Collection
    {
        $query = Voter::whereHas('voterOpinions', function ($q) use ($electionId) {
            $q->where('election_id', $electionId);
        });

        if (isset($filters['gender'])) {
            $query->where('gender', $filters['gender']);
        }

        if (isset($filters['min_age'])) {
            $query->whereRaw('YEAR(CURDATE()) - YEAR(date_of_birth) >= ?', [$filters['min_age']]);
        }

        if (isset($filters['max_age'])) {
            $query->whereRaw('YEAR(CURDATE()) - YEAR(date_of_birth) <= ?', [$filters['max_age']]);
        }

        if (isset($filters['religion'])) {
            $query->where('religion', $filters['religion']);
        }

        if (isset($filters['zone_id'])) {
            $query->where('electoral_zone_id', $filters['zone_id']);
        }

        return $query->with(['electoralZone', 'voterOpinions' => function ($q) use ($electionId) {
            $q->where('election_id', $electionId)->latest()->limit(1);
        }])->get();
    }

    /**
     * Get party voters for this election (respects PartyScope)
     */
    protected function getPartyVoters(string $electionId): Collection
    {
        return Voter::whereHas('voterOpinions', function ($query) use ($electionId) {
            $query->where('election_id', $electionId);
        })->get();
    }

    /**
     * Calculate gender breakdown
     */
    protected function calculateGenderBreakdown(Collection $voters): array
    {
        $total = $voters->count();
        $genderCounts = $voters->groupBy('gender')->map->count();

        return [
            'male' => [
                'count' => $genderCounts['male'] ?? 0,
                'percentage' => $total > 0 ? round((($genderCounts['male'] ?? 0) / $total) * 100, 2) : 0,
            ],
            'female' => [
                'count' => $genderCounts['female'] ?? 0,
                'percentage' => $total > 0 ? round((($genderCounts['female'] ?? 0) / $total) * 100, 2) : 0,
            ],
            'other' => [
                'count' => $genderCounts['other'] ?? 0,
                'percentage' => $total > 0 ? round((($genderCounts['other'] ?? 0) / $total) * 100, 2) : 0,
            ],
        ];
    }

    /**
     * Calculate age breakdown into groups
     */
    protected function calculateAgeBreakdown(Collection $voters): array
    {
        $total = $voters->count();

        $groups = [
            '18-25' => $voters->filter(fn($v) => $v->age >= 18 && $v->age <= 25)->count(),
            '26-35' => $voters->filter(fn($v) => $v->age >= 26 && $v->age <= 35)->count(),
            '36-45' => $voters->filter(fn($v) => $v->age >= 36 && $v->age <= 45)->count(),
            '46-55' => $voters->filter(fn($v) => $v->age >= 46 && $v->age <= 55)->count(),
            '56-65' => $voters->filter(fn($v) => $v->age >= 56 && $v->age <= 65)->count(),
            '66+' => $voters->filter(fn($v) => $v->age >= 66)->count(),
        ];

        return collect($groups)->map(function ($count) use ($total) {
            return [
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0,
            ];
        })->toArray();
    }

    /**
     * Calculate religion breakdown
     */
    protected function calculateReligionBreakdown(Collection $voters): array
    {
        $total = $voters->count();
        $religionCounts = $voters->groupBy('religion')->map(function ($group) {
            return $group->count();
        });

        return $religionCounts->map(function ($count) use ($total) {
            return [
                'count' => $count,
                'percentage' => $total > 0 ? round(($count / $total) * 100, 2) : 0,
            ];
        })->toArray();
    }

    /**
     * Calculate median age
     */
    protected function calculateMedianAge(Collection $voters): float
    {
        $ages = $voters->pluck('age')->sort()->values();
        $count = $ages->count();

        if ($count === 0) return 0;

        if ($count % 2 === 0) {
            return ($ages[$count / 2 - 1] + $ages[$count / 2]) / 2;
        }

        return $ages[floor($count / 2)];
    }
}
