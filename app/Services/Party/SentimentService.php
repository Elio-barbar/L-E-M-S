<?php

namespace App\Services\Party;

use App\Models\VoterOpinion;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Sentiment Analysis Service for Party Portal (Makina Intikhabiya)
 * 
 * Analyzes voter sentiment based on door-to-door visits and interactions.
 */
class SentimentService
{
    /**
     * Get sentiment summary for authenticated party
     */
    public function getSentimentSummary(string $electionId): array
    {
        $opinions = VoterOpinion::where('election_id', $electionId)
            ->selectRaw('sentiment, COUNT(*) as count')
            ->groupBy('sentiment')
            ->get();

        $total = $opinions->sum('count');
        
        // Map sentiment values to expected keys
        $positiveCount = $opinions->where('sentiment', 'With')->sum('count');
        $neutralCount = $opinions->where('sentiment', 'Neutral')->sum('count');
        $negativeCount = $opinions->where('sentiment', 'Against')->sum('count');

        return [
            'positive' => $positiveCount,
            'neutral' => $neutralCount,
            'negative' => $negativeCount,
            'total_recorded' => $total,
        ];
    }

    /**
     * Get sentiment trends over time
     */
    public function getSentimentTrends(string $electionId, int $days = 30): Collection
    {
        $startDate = now()->subDays($days);

        return VoterOpinion::where('election_id', $electionId)
            ->where('survey_date', '>=', $startDate)
            ->selectRaw('DATE(survey_date) as date, sentiment, COUNT(*) as count')
            ->groupBy('date', 'sentiment')
            ->orderBy('date')
            ->get()
            ->groupBy('date')
            ->map(function ($dailyOpinions, $date) {
                $total = $dailyOpinions->sum('count');
                return [
                    'date' => $date,
                    'total' => $total,
                    'breakdown' => $dailyOpinions->map(function ($opinion) use ($total) {
                        return [
                            'sentiment' => $opinion->sentiment,
                            'count' => $opinion->count,
                            'percentage' => round(($opinion->count / $total) * 100, 2),
                        ];
                    })->values(),
                ];
            })
            ->values();
    }

    /**
     * Get sentiment by electoral zone
     */
    public function getSentimentByZone(string $electionId): Collection
    {
        return VoterOpinion::where('election_id', $electionId)
            ->with(['voter.electoralZone'])
            ->get()
            ->groupBy('voter.electoral_zone_id')
            ->map(function ($opinions, $zoneId) {
                $zone = $opinions->first()->voter->electoralZone ?? null;
                $total = $opinions->count();
                
                $breakdown = $opinions->groupBy('sentiment')->map(function ($sentimentGroup) use ($total) {
                    return [
                        'sentiment' => $sentimentGroup->first()->sentiment,
                        'count' => $sentimentGroup->count(),
                        'percentage' => round(($sentimentGroup->count() / $total) * 100, 2),
                    ];
                })->values();

                return [
                    'zone_id' => $zoneId,
                    'zone_name' => $zone?->name_en ?? 'Unknown',
                    'total_interactions' => $total,
                    'breakdown' => $breakdown,
                    'positive_ratio' => $this->calculatePositiveRatioFromCollection($opinions),
                ];
            })
            ->values();
    }

    /**
     * Get sentiment by delegate
     */
    public function getSentimentByDelegate(string $electionId): Collection
    {
        return VoterOpinion::where('election_id', $electionId)
            ->with(['recordedBy'])
            ->get()
            ->groupBy('recorded_by')
            ->map(function ($opinions, $userId) {
                $user = $opinions->first()->recordedBy;
                $total = $opinions->count();
                
                $breakdown = $opinions->groupBy('sentiment')->map(function ($sentimentGroup) use ($total) {
                    return [
                        'sentiment' => $sentimentGroup->first()->sentiment,
                        'count' => $sentimentGroup->count(),
                        'percentage' => round(($sentimentGroup->count() / $total) * 100, 2),
                    ];
                })->values();

                return [
                    'delegate_id' => $userId,
                    'delegate_name' => $user?->name ?? 'Unknown',
                    'total_interactions' => $total,
                    'breakdown' => $breakdown,
                    'positive_ratio' => $this->calculatePositiveRatioFromCollection($opinions),
                ];
            })
            ->sortByDesc('total_interactions')
            ->values();
    }

    /**
     * Get voters needing follow-up (undecided or negative sentiment)
     */
    public function getFollowUpList(string $electionId, ?string $zoneId = null): Collection
    {
        $query = VoterOpinion::where('election_id', $electionId)
            ->whereIn('sentiment', ['undecided', 'negative'])
            ->with(['voter', 'recordedBy'])
            ->orderBy('survey_date', 'desc');

        if ($zoneId) {
            $query->whereHas('voter', function ($q) use ($zoneId) {
                $q->where('electoral_zone_id', $zoneId);
            });
        }

        return $query->get()->map(function ($opinion) {
            return [
                'voter_id' => $opinion->voter_id,
                'voter_name' => $opinion->voter->full_name ?? 'N/A',
                'sentiment' => $opinion->sentiment,
                'last_interaction' => $opinion->survey_date,
                'notes' => $opinion->notes,
                'delegate' => $opinion->recordedBy?->name,
                'priority' => $this->calculateFollowUpPriority($opinion),
            ];
        });
    }

    /**
     * Calculate positive ratio from opinion collection
     */
    protected function calculatePositiveRatio(Collection $opinions, int $total): float
    {
        $positive = $opinions->firstWhere('sentiment', 'positive')?->count ?? 0;
        return $total > 0 ? round(($positive / $total) * 100, 2) : 0;
    }

    /**
     * Calculate positive ratio from VoterOpinion collection
     */
    protected function calculatePositiveRatioFromCollection(Collection $opinions): float
    {
        $total = $opinions->count();
        $positive = $opinions->where('sentiment', 'positive')->count();
        return $total > 0 ? round(($positive / $total) * 100, 2) : 0;
    }

    /**
     * Calculate follow-up priority
     */
    protected function calculateFollowUpPriority(VoterOpinion $opinion): string
    {
        $daysSinceInteraction = now()->diffInDays($opinion->survey_date);
        
        if ($opinion->sentiment === 'undecided' && $daysSinceInteraction > 14) {
            return 'high';
        }
        
        if ($opinion->sentiment === 'negative' && $daysSinceInteraction > 7) {
            return 'high';
        }
        
        if ($opinion->sentiment === 'undecided') {
            return 'medium';
        }
        
        return 'low';
    }
}
