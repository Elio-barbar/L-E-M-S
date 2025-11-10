<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SearchController extends Controller
{
    /**
     * Global search across all entities
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function search(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'q' => 'required|string|min:2',
            'types' => 'sometimes|array',
            'types.*' => 'string|in:parties,candidates,elections,lists,voters,staff,polling_centers,polling_stations,zones,districts,governorates,campaign_events,campaign_materials,donors,surveys,media_reports,debates',
            'limit' => 'sometimes|integer|min:1|max:100',
            'election_id' => 'sometimes|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $query = $request->input('q');
        $types = $request->input('types', [
            'parties', 'candidates', 'elections', 'lists', 
            'voters', 'staff', 'polling_centers', 'polling_stations'
        ]);
        $limit = $request->input('limit', 10);
        $electionId = $request->input('election_id');

        $results = [];

        // Search Parties
        if (in_array('parties', $types)) {
            $results['parties'] = $this->searchParties($query, $limit);
        }

        // Search Candidates
        if (in_array('candidates', $types)) {
            $results['candidates'] = $this->searchCandidates($query, $limit, $electionId);
        }

        // Search Elections
        if (in_array('elections', $types)) {
            $results['elections'] = $this->searchElections($query, $limit);
        }

        // Search Lists
        if (in_array('lists', $types)) {
            $results['lists'] = $this->searchLists($query, $limit, $electionId);
        }

        // Search Voters
        if (in_array('voters', $types)) {
            $results['voters'] = $this->searchVoters($query, $limit);
        }

        // Search Staff
        if (in_array('staff', $types)) {
            $results['staff'] = $this->searchStaff($query, $limit);
        }

        // Search Polling Centers
        if (in_array('polling_centers', $types)) {
            $results['polling_centers'] = $this->searchPollingCenters($query, $limit);
        }

        // Search Polling Stations
        if (in_array('polling_stations', $types)) {
            $results['polling_stations'] = $this->searchPollingStations($query, $limit);
        }

        // Search Electoral Zones
        if (in_array('zones', $types)) {
            $results['zones'] = $this->searchZones($query, $limit);
        }

        // Search Districts
        if (in_array('districts', $types)) {
            $results['districts'] = $this->searchDistricts($query, $limit);
        }

        // Search Governorates
        if (in_array('governorates', $types)) {
            $results['governorates'] = $this->searchGovernorates($query, $limit);
        }

        // Search Campaign Events
        if (in_array('campaign_events', $types)) {
            $results['campaign_events'] = $this->searchCampaignEvents($query, $limit, $electionId);
        }

        // Search Campaign Materials
        if (in_array('campaign_materials', $types)) {
            $results['campaign_materials'] = $this->searchCampaignMaterials($query, $limit, $electionId);
        }

        // Search Donors
        if (in_array('donors', $types)) {
            $results['donors'] = $this->searchDonors($query, $limit);
        }

        // Search Surveys
        if (in_array('surveys', $types)) {
            $results['surveys'] = $this->searchSurveys($query, $limit);
        }

        // Search Media Reports
        if (in_array('media_reports', $types)) {
            $results['media_reports'] = $this->searchMediaReports($query, $limit);
        }

        // Search Debates
        if (in_array('debates', $types)) {
            $results['debates'] = $this->searchDebates($query, $limit);
        }

        // Calculate total results
        $totalResults = 0;
        foreach ($results as $type => $items) {
            $totalResults += count($items);
        }

        return response()->json([
            'success' => true,
            'query' => $query,
            'total_results' => $totalResults,
            'results' => $results
        ]);
    }

    /**
     * Search Parties
     */
    protected function searchParties($query, $limit)
    {
        return DB::table('party')
            ->select('party_id', 'name', 'acronym', 'logo_url', 'founded_on', 'website')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('acronym', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($party) {
                return [
                    'id' => $party->party_id,
                    'type' => 'party',
                    'name' => $party->name,
                    'acronym' => $party->acronym,
                    'logo_url' => $party->logo_url,
                    'founded_date' => $party->founded_on,
                    'website' => $party->website,
                ];
            })
            ->toArray();
    }

    /**
     * Search Candidates
     */
    protected function searchCandidates($query, $limit, $electionId = null)
    {
        $queryBuilder = DB::table('candidate')
            ->select(
                'candidate_id', 
                'first_name_en', 'middle_name_en', 'last_name_en',
                'first_name_ar', 'middle_name_ar', 'last_name_ar',
                'photo_url', 'religion_community', 'status'
            )
            ->where(function($q) use ($query) {
                $q->where('first_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('middle_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('last_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('first_name_ar', 'LIKE', "%{$query}%")
                  ->orWhere('middle_name_ar', 'LIKE', "%{$query}%")
                  ->orWhere('last_name_ar', 'LIKE', "%{$query}%")
                  ->orWhereRaw("first_name_en || ' ' || middle_name_en || ' ' || last_name_en LIKE ?", ["%{$query}%"])
                  ->orWhereRaw("first_name_ar || ' ' || middle_name_ar || ' ' || last_name_ar LIKE ?", ["%{$query}%"]);
            });

        $candidates = $queryBuilder
            ->limit($limit)
            ->get()
            ->map(function($candidate) {
                // Get party affiliation for this candidate
                $party = DB::table('candidate_party')
                    ->join('party', 'candidate_party.party_id', '=', 'party.party_id')
                    ->where('candidate_party.candidate_id', $candidate->candidate_id)
                    ->whereNull('candidate_party.end_date')
                    ->select('party.name', 'party.acronym')
                    ->first();
                
                return [
                    'id' => $candidate->candidate_id,
                    'type' => 'candidate',
                    'full_name_en' => trim("{$candidate->first_name_en} {$candidate->middle_name_en} {$candidate->last_name_en}"),
                    'full_name_ar' => trim("{$candidate->first_name_ar} {$candidate->middle_name_ar} {$candidate->last_name_ar}"),
                    'photo_url' => $candidate->photo_url,
                    'religion_community' => $candidate->religion_community,
                    'status' => $candidate->status,
                    'party' => $party ? [
                        'name' => $party->name,
                        'acronym' => $party->acronym,
                    ] : null,
                ];
            })
            ->toArray();

        return $candidates;
    }

    /**
     * Search Elections
     */
    protected function searchElections($query, $limit)
    {
        return DB::table('election')
            ->select('election_id', 'name', 'election_date', 'type', 'status')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('type', 'LIKE', "%{$query}%");
            })
            ->orderBy('election_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($election) {
                return [
                    'id' => $election->election_id,
                    'type' => 'election',
                    'name' => $election->name,
                    'date' => $election->election_date,
                    'election_type' => $election->type,
                    'status' => $election->status,
                ];
            })
            ->toArray();
    }

    /**
     * Search Lists
     */
    protected function searchLists($query, $limit, $electionId = null)
    {
        $queryBuilder = DB::table('list')
            ->select('list_id', 'name', 'slogan', 'color', 'logo_url', 'election_id', 'zone_id')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('slogan', 'LIKE', "%{$query}%");
            });

        if ($electionId) {
            $queryBuilder->where('election_id', $electionId);
        }

        return $queryBuilder
            ->limit($limit)
            ->get()
            ->map(function($list) {
                // Get candidate count
                $candidateCount = DB::table('list_candidate')
                    ->where('list_id', $list->list_id)
                    ->count();

                return [
                    'id' => $list->list_id,
                    'type' => 'list',
                    'name' => $list->name,
                    'slogan' => $list->slogan,
                    'color' => $list->color,
                    'logo_url' => $list->logo_url,
                    'election_id' => $list->election_id,
                    'zone_id' => $list->zone_id,
                    'candidate_count' => $candidateCount,
                ];
            })
            ->toArray();
    }

    /**
     * Search Voters
     */
    protected function searchVoters($query, $limit)
    {
        return DB::table('voter')
            ->select(
                'voter_id', 'national_id',
                'first_name_en', 'middle_name_en', 'last_name_en',
                'first_name_ar', 'middle_name_ar', 'last_name_ar',
                'religion_community', 'domicile_district_id'
            )
            ->where(function($q) use ($query) {
                $q->where('national_id', 'LIKE', "%{$query}%")
                  ->orWhere('first_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('last_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('first_name_ar', 'LIKE', "%{$query}%")
                  ->orWhere('last_name_ar', 'LIKE', "%{$query}%")
                  ->orWhereRaw("first_name_en || ' ' || middle_name_en || ' ' || last_name_en LIKE ?", ["%{$query}%"])
                  ->orWhereRaw("first_name_ar || ' ' || middle_name_ar || ' ' || last_name_ar LIKE ?", ["%{$query}%"]);
            })
            ->limit($limit)
            ->get()
            ->map(function($voter) {
                return [
                    'id' => $voter->voter_id,
                    'type' => 'voter',
                    'national_id' => $voter->national_id,
                    'full_name_en' => trim("{$voter->first_name_en} {$voter->middle_name_en} {$voter->last_name_en}"),
                    'full_name_ar' => trim("{$voter->first_name_ar} {$voter->middle_name_ar} {$voter->last_name_ar}"),
                    'religion_community' => $voter->religion_community,
                    'domicile_district_id' => $voter->domicile_district_id,
                ];
            })
            ->toArray();
    }

    /**
     * Search Staff
     */
    protected function searchStaff($query, $limit)
    {
        return DB::table('staff')
            ->select(
                'staff_id', 'national_id',
                'first_name_en', 'middle_name_en', 'last_name_en',
                'first_name_ar', 'middle_name_ar', 'last_name_ar',
                'role', 'contact_email', 'phone'
            )
            ->where(function($q) use ($query) {
                $q->where('national_id', 'LIKE', "%{$query}%")
                  ->orWhere('first_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('last_name_en', 'LIKE', "%{$query}%")
                  ->orWhere('first_name_ar', 'LIKE', "%{$query}%")
                  ->orWhere('last_name_ar', 'LIKE', "%{$query}%")
                  ->orWhere('contact_email', 'LIKE', "%{$query}%")
                  ->orWhere('role', 'LIKE', "%{$query}%")
                  ->orWhereRaw("first_name_en || ' ' || middle_name_en || ' ' || last_name_en LIKE ?", ["%{$query}%"])
                  ->orWhereRaw("first_name_ar || ' ' || middle_name_ar || ' ' || last_name_ar LIKE ?", ["%{$query}%"]);
            })
            ->limit($limit)
            ->get()
            ->map(function($staff) {
                return [
                    'id' => $staff->staff_id,
                    'type' => 'staff',
                    'national_id' => $staff->national_id,
                    'full_name_en' => trim("{$staff->first_name_en} {$staff->middle_name_en} {$staff->last_name_en}"),
                    'full_name_ar' => trim("{$staff->first_name_ar} {$staff->middle_name_ar} {$staff->last_name_ar}"),
                    'role' => $staff->role,
                    'contact_email' => $staff->contact_email,
                    'phone' => $staff->phone,
                ];
            })
            ->toArray();
    }

    /**
     * Search Polling Centers
     */
    protected function searchPollingCenters($query, $limit)
    {
        return DB::table('polling_center')
            ->select('center_id', 'name', 'address', 'district_id', 'capacity')
            ->where(function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%")
                  ->orWhere('address', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($center) {
                return [
                    'id' => $center->center_id,
                    'type' => 'polling_center',
                    'name' => $center->name,
                    'address' => $center->address,
                    'district_id' => $center->district_id,
                    'capacity' => $center->capacity,
                ];
            })
            ->toArray();
    }

    /**
     * Search Polling Stations
     */
    protected function searchPollingStations($query, $limit)
    {
        return DB::table('polling_station')
            ->select('station_id', 'station_number', 'center_id', 'capacity')
            ->where(function($q) use ($query) {
                $q->where('station_number', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($station) {
                // Get center name
                $center = DB::table('polling_center')
                    ->where('center_id', $station->center_id)
                    ->select('name')
                    ->first();

                return [
                    'id' => $station->station_id,
                    'type' => 'polling_station',
                    'station_number' => $station->station_number,
                    'center_id' => $station->center_id,
                    'center_name' => $center->name ?? null,
                    'capacity' => $station->capacity,
                ];
            })
            ->toArray();
    }

    /**
     * Search Electoral Zones
     */
    protected function searchZones($query, $limit)
    {
        return DB::table('electoral_zone')
            ->select('zone_id', 'name_en', 'name_ar', 'seats_total')
            ->where(function($q) use ($query) {
                $q->where('name_en', 'LIKE', "%{$query}%")
                  ->orWhere('name_ar', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($zone) {
                return [
                    'id' => $zone->zone_id,
                    'type' => 'electoral_zone',
                    'name_en' => $zone->name_en,
                    'name_ar' => $zone->name_ar,
                    'total_seats' => $zone->seats_total,
                ];
            })
            ->toArray();
    }

    /**
     * Search Districts
     */
    protected function searchDistricts($query, $limit)
    {
        return DB::table('district')
            ->select('district_id', 'name_en', 'name_ar')
            ->where(function($q) use ($query) {
                $q->where('name_en', 'LIKE', "%{$query}%")
                  ->orWhere('name_ar', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($district) {
                return [
                    'id' => $district->district_id,
                    'type' => 'district',
                    'name_en' => $district->name_en,
                    'name_ar' => $district->name_ar,
                ];
            })
            ->toArray();
    }

    /**
     * Search Governorates
     */
    protected function searchGovernorates($query, $limit)
    {
        return DB::table('governorate')
            ->select('governorate_id', 'name_en', 'name_ar')
            ->where(function($q) use ($query) {
                $q->where('name_en', 'LIKE', "%{$query}%")
                  ->orWhere('name_ar', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($governorate) {
                return [
                    'id' => $governorate->governorate_id,
                    'type' => 'governorate',
                    'name_en' => $governorate->name_en,
                    'name_ar' => $governorate->name_ar,
                ];
            })
            ->toArray();
    }

    /**
     * Search Campaign Events
     */
    protected function searchCampaignEvents($query, $limit, $electionId = null)
    {
        $queryBuilder = DB::table('campaign_event')
            ->select('event_id', 'event_title', 'event_type', 'event_date', 'location', 'election_id', 'organizer_id')
            ->where(function($q) use ($query) {
                $q->where('event_title', 'LIKE', "%{$query}%")
                  ->orWhere('event_type', 'LIKE', "%{$query}%")
                  ->orWhere('location', 'LIKE', "%{$query}%");
            });

        if ($electionId) {
            $queryBuilder->where('election_id', $electionId);
        }

        return $queryBuilder
            ->orderBy('event_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($event) {
                return [
                    'id' => $event->event_id,
                    'type' => 'campaign_event',
                    'title' => $event->event_title,
                    'event_type' => $event->event_type,
                    'date' => $event->event_date,
                    'location' => $event->location,
                    'election_id' => $event->election_id,
                    'organizer_id' => $event->organizer_id,
                ];
            })
            ->toArray();
    }

    /**
     * Search Campaign Materials
     */
    protected function searchCampaignMaterials($query, $limit, $electionId = null)
    {
        $queryBuilder = DB::table('campaign_material')
            ->select('material_id', 'title', 'type', 'content_url', 'publish_date', 'election_id', 'creator_id')
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('type', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%");
            });

        if ($electionId) {
            $queryBuilder->where('election_id', $electionId);
        }

        return $queryBuilder
            ->orderBy('publish_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($material) {
                return [
                    'id' => $material->material_id,
                    'type' => 'campaign_material',
                    'title' => $material->title,
                    'material_type' => $material->type,
                    'content_url' => $material->content_url,
                    'publish_date' => $material->publish_date,
                    'election_id' => $material->election_id,
                    'creator_id' => $material->creator_id,
                ];
            })
            ->toArray();
    }

    /**
     * Search Donors
     */
    protected function searchDonors($query, $limit)
    {
        return DB::table('donor')
            ->select('donor_id', 'donor_name', 'donor_type', 'contact_email', 'phone', 'country')
            ->where(function($q) use ($query) {
                $q->where('donor_name', 'LIKE', "%{$query}%")
                  ->orWhere('contact_email', 'LIKE', "%{$query}%")
                  ->orWhere('phone', 'LIKE', "%{$query}%");
            })
            ->limit($limit)
            ->get()
            ->map(function($donor) {
                return [
                    'id' => $donor->donor_id,
                    'type' => 'donor',
                    'name' => $donor->donor_name,
                    'donor_type' => $donor->donor_type,
                    'contact_email' => $donor->contact_email,
                    'phone' => $donor->phone,
                    'country' => $donor->country,
                ];
            })
            ->toArray();
    }

    /**
     * Search Surveys
     */
    protected function searchSurveys($query, $limit)
    {
        return DB::table('survey')
            ->select('survey_id', 'survey_title', 'conducted_by', 'survey_date', 'sample_size', 'methodology')
            ->where(function($q) use ($query) {
                $q->where('survey_title', 'LIKE', "%{$query}%")
                  ->orWhere('conducted_by', 'LIKE', "%{$query}%");
            })
            ->orderBy('survey_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($survey) {
                return [
                    'id' => $survey->survey_id,
                    'type' => 'survey',
                    'title' => $survey->survey_title,
                    'conducted_by' => $survey->conducted_by,
                    'date' => $survey->survey_date,
                    'sample_size' => $survey->sample_size,
                    'methodology' => $survey->methodology,
                ];
            })
            ->toArray();
    }

    /**
     * Search Media Reports
     */
    protected function searchMediaReports($query, $limit)
    {
        return DB::table('media_report')
            ->select('media_id', 'title', 'author', 'publish_date', 'source', 'url', 'content_type')
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('author', 'LIKE', "%{$query}%")
                  ->orWhere('source', 'LIKE', "%{$query}%");
            })
            ->orderBy('publish_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($report) {
                return [
                    'id' => $report->media_id,
                    'type' => 'media_report',
                    'title' => $report->title,
                    'author' => $report->author,
                    'publish_date' => $report->publish_date,
                    'source' => $report->source,
                    'url' => $report->url,
                    'content_type' => $report->content_type,
                ];
            })
            ->toArray();
    }

    /**
     * Search Debates
     */
    protected function searchDebates($query, $limit)
    {
        return DB::table('debate')
            ->select('debate_id', 'debate_title', 'debate_date', 'location', 'organizer', 'broadcast_channel')
            ->where(function($q) use ($query) {
                $q->where('debate_title', 'LIKE', "%{$query}%")
                  ->orWhere('location', 'LIKE', "%{$query}%")
                  ->orWhere('organizer', 'LIKE', "%{$query}%")
                  ->orWhere('broadcast_channel', 'LIKE', "%{$query}%");
            })
            ->orderBy('debate_date', 'desc')
            ->limit($limit)
            ->get()
            ->map(function($debate) {
                // Get participant count
                $participantCount = DB::table('debate_participant')
                    ->where('debate_id', $debate->debate_id)
                    ->count();

                return [
                    'id' => $debate->debate_id,
                    'type' => 'debate',
                    'title' => $debate->debate_title,
                    'date' => $debate->debate_date,
                    'location' => $debate->location,
                    'organizer' => $debate->organizer,
                    'broadcast_channel' => $debate->broadcast_channel,
                    'participant_count' => $participantCount,
                ];
            })
            ->toArray();
    }
}
