<?php

namespace App\Services\Party;

use App\Models\CountRecord;
use App\Models\Election;
use App\Models\VotingEligibility;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Turnout Analysis Service for Party Portal
 * 
 * Tracks and analyzes voter turnout for party strategy.
 */
class TurnoutService
{
    /**
     * Get turnout statistics for an election
     */
    public function getTurnoutStatistics(string $electionId): array
    {
        $election = Election::findOrFail($electionId);

        // Get total eligible voters (party-specific due to PartyScope)
        $eligibleVoters = VotingEligibility::where('election_id', $electionId)
            ->where('is_eligible', true)
            ->count();

        // Get actual votes cast from registration table (voting_status = 'Voted')
        $votesCast = DB::table('registration')
            ->where('election_id', $electionId)
            ->where('voting_status', 'Voted')
            ->count();

        $turnoutRate = $eligibleVoters > 0 
            ? round(($votesCast / $eligibleVoters) * 100, 2) 
            : 0;

        return [
            'election_id' => $electionId,
            'election_name' => $election->name,
            'eligible_voters' => $eligibleVoters,
            'votes_cast' => $votesCast,
            'turnout_rate' => $turnoutRate,
            'votes_remaining' => max(0, $eligibleVoters - $votesCast),
        ];
    }

    /**
     * Get turnout by electoral zone
     */
    public function getTurnoutByZone(string $electionId): Collection
    {
        // Get eligible voters per zone
        // Note: zone_id is in voting_eligibility, not voter table
        $eligibleByZone = DB::table('voting_eligibility as ve')
            ->leftJoin('electoral_zone as ez', 've.zone_id', '=', 'ez.zone_id')
            ->where('ve.election_id', $electionId)
            ->where('ve.is_eligible', true)
            ->select([
                'ez.zone_id as zone_id',
                'ez.name_en as zone_name',
                DB::raw('COUNT(DISTINCT ve.voter_id) as eligible_voters'),
            ])
            ->groupBy('ez.zone_id', 'ez.name_en')
            ->get()
            ->keyBy('zone_id');

        // Get votes cast per zone from registration table (voting_status = 'Voted')
        // Join through voting_eligibility to get zone_id
        $votesByZone = DB::table('registration as r')
            ->join('voting_eligibility as ve', function($join) use ($electionId) {
                $join->on('ve.voter_id', '=', 'r.voter_id')
                     ->where('ve.election_id', '=', $electionId);
            })
            ->where('r.election_id', $electionId)
            ->where('r.voting_status', 'Voted')
            ->select([
                've.zone_id',
                DB::raw('COUNT(*) as votes_cast'),
            ])
            ->groupBy('ve.zone_id')
            ->get()
            ->keyBy('zone_id');

        return $eligibleByZone->map(function ($zone) use ($votesByZone) {
            $votesCast = $votesByZone->get($zone->zone_id)->votes_cast ?? 0;
            $turnoutRate = $zone->eligible_voters > 0 
                ? round(($votesCast / $zone->eligible_voters) * 100, 2) 
                : 0;

            return [
                'zone_id' => $zone->zone_id,
                'zone_name' => $zone->zone_name ?? 'Unknown',
                'eligible_voters' => $zone->eligible_voters,
                'votes_cast' => $votesCast,
                'turnout_rate' => $turnoutRate,
                'votes_remaining' => max(0, $zone->eligible_voters - $votesCast),
            ];
        })->values();
    }

    /**
     * Get hourly turnout trends
     * 
     * Note: Based on voting_timestamp in registration table
     * Uses CAST(strftime()) for SQLite, HOUR() for MySQL
     */
    public function getHourlyTurnout(string $electionId): Collection
    {
        // Database-agnostic hour extraction (works with both MySQL and SQLite)
        $hourExpression = DB::getDriverName() === 'sqlite' 
            ? "CAST(strftime('%H', voting_timestamp) AS INTEGER)"
            : "HOUR(voting_timestamp)";

        return DB::table('registration')
            ->where('election_id', $electionId)
            ->where('voting_status', 'Voted')
            ->whereNotNull('voting_timestamp')
            ->selectRaw("{$hourExpression} as hour, COUNT(*) as count")
            ->groupBy(DB::raw($hourExpression))
            ->orderBy('hour')
            ->get()
            ->map(function ($item) {
                return [
                    'hour' => $item->hour,
                    'time_label' => sprintf('%02d:00 - %02d:00', $item->hour, $item->hour + 1),
                    'votes_cast' => $item->count,
                ];
            });
    }

    /**
     * Get turnout by polling station
     */
    public function getTurnoutByStation(string $electionId, ?string $zoneId = null): Collection
    {
        // Get eligible voters per station
        // Note: station_id is in registration table, not voter table
        $eligibleQuery = DB::table('registration as r')
            ->join('voting_eligibility as ve', function($join) use ($electionId) {
                $join->on('r.voter_id', '=', 've.voter_id')
                     ->where('ve.election_id', '=', $electionId)
                     ->where('ve.is_eligible', '=', true);
            })
            ->join('polling_station as ps', 'r.station_id', '=', 'ps.station_id')
            ->join('polling_center as pc', 'ps.center_id', '=', 'pc.center_id')
            ->where('r.election_id', $electionId);

        if ($zoneId) {
            $eligibleQuery->where('pc.zone_id', $zoneId);
        }

        // Database-agnostic string concatenation
        $stationNameExpression = DB::getDriverName() === 'sqlite'
            ? "(pc.name || ' - Station ' || ps.station_no)"
            : "CONCAT(pc.name, ' - Station ', ps.station_no)";

        $eligibleByStation = $eligibleQuery
            ->select([
                'ps.station_id as station_id',
                DB::raw("{$stationNameExpression} as station_name"),
                DB::raw('COUNT(DISTINCT r.voter_id) as eligible_voters'),
            ])
            ->groupBy('ps.station_id', 'pc.name', 'ps.station_no')
            ->get()
            ->keyBy('station_id');

        // Get votes cast per station from registration table (voting_status = 'Voted')
        $votesQuery = DB::table('registration as r2')
            ->join('polling_station as ps', 'r2.station_id', '=', 'ps.station_id')
            ->join('polling_center as pc', 'ps.center_id', '=', 'pc.center_id')
            ->where('r2.election_id', $electionId)
            ->where('r2.voting_status', 'Voted');

        if ($zoneId) {
            $votesQuery->where('pc.zone_id', $zoneId);
        }

        $votesByStation = $votesQuery
            ->select([
                'ps.station_id as station_id',
                DB::raw('COUNT(*) as votes_cast'),
            ])
            ->groupBy('ps.station_id')
            ->get()
            ->keyBy('station_id');

        return $eligibleByStation->map(function ($station) use ($votesByStation) {
            $votesCast = $votesByStation->get($station->station_id)->votes_cast ?? 0;
            $turnoutRate = $station->eligible_voters > 0 
                ? round(($votesCast / $station->eligible_voters) * 100, 2) 
                : 0;

            return [
                'station_id' => $station->station_id,
                'station_name' => $station->station_name,
                'eligible_voters' => $station->eligible_voters,
                'votes_cast' => $votesCast,
                'turnout_rate' => $turnoutRate,
                'status' => $this->getStationStatus($turnoutRate),
            ];
        })
        ->sortByDesc('turnout_rate')
        ->values();
    }

    /**
     * Get low turnout areas (for mobilization efforts)
     */
    public function getLowTurnoutAreas(string $electionId, float $threshold = 40.0): Collection
    {
        return $this->getTurnoutByZone($electionId)
            ->filter(function ($zone) use ($threshold) {
                return $zone['turnout_rate'] < $threshold;
            })
            ->sortBy('turnout_rate')
            ->values();
    }

    /**
     * Get mobilization targets (eligible voters)
     * 
     * Note: Without individual vote tracking, returns all eligible voters
     * In production, integrate with polling station check-in system
     */
    public function getMobilizationTargets(string $electionId, ?string $zoneId = null): Collection
    {
        $query = VotingEligibility::where('election_id', $electionId)
            ->where('is_eligible', true)
            ->with(['voter.electoralZone', 'voter.pollingStation']);

        if ($zoneId) {
            $query->whereHas('voter', function ($q) use ($zoneId) {
                $q->where('electoral_zone_id', $zoneId);
            });
        }

        return $query->limit(1000)->get()->map(function ($eligibility) {
            return [
                'voter_id' => $eligibility->voter_id,
                'voter_name' => $eligibility->voter->full_name ?? 'N/A',
                'phone' => $eligibility->voter->phone ?? 'N/A',
                'zone' => $eligibility->voter->electoralZone?->name_en ?? 'Unknown',
                'polling_station' => $eligibility->voter->pollingStation?->name ?? 'Unknown',
            ];
        });
    }

    /**
     * Get turnout comparison with previous elections
     */
    public function getTurnoutComparison(string $currentElectionId): array
    {
        $currentStats = $this->getTurnoutStatistics($currentElectionId);

        // Get previous elections
        $currentElection = Election::findOrFail($currentElectionId);
        $previousElections = Election::where('election_date', '<', $currentElection->election_date)
            ->orderBy('election_date', 'desc')
            ->limit(5)
            ->get();

        $historicalData = $previousElections->map(function ($election) {
            return $this->getTurnoutStatistics($election->election_id);
        });

        // Calculate trend
        $trend = 'stable';
        if ($historicalData->isNotEmpty()) {
            $latestHistorical = $historicalData->first();
            $turnoutDiff = $currentStats['turnout_rate'] - $latestHistorical['turnout_rate'];
            
            if ($turnoutDiff > 5) {
                $trend = 'increasing';
            } elseif ($turnoutDiff < -5) {
                $trend = 'decreasing';
            }
        }

        return [
            'current_election' => $currentStats,
            'historical_elections' => $historicalData->toArray(),
            'trend' => $trend,
        ];
    }

    /**
     * Determine station status based on turnout rate
     */
    protected function getStationStatus(float $turnoutRate): string
    {
        if ($turnoutRate >= 70) return 'excellent';
        if ($turnoutRate >= 50) return 'good';
        if ($turnoutRate >= 30) return 'moderate';
        return 'needs_mobilization';
    }
}
