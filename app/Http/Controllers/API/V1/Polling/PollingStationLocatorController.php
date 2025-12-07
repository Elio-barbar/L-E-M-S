<?php

namespace App\Http\Controllers\API\V1\Polling;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Models\Registration;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Polling Station Locator',
    description: 'Find polling stations for voters'
)]
class PollingStationLocatorController extends Controller
{
    #[OA\Get(
        path: '/api/v1/polling-stations/find',
        summary: 'Find polling station for a voter',
        description: 'Retrieves the assigned polling station and center details for a voter based on their National ID or Voter ID.',
        tags: ['Polling Station Locator'],
        parameters: [
            new OA\Parameter(
                name: 'national_id',
                in: 'query',
                description: 'Voter National ID',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'voter_id',
                in: 'query',
                description: 'Voter Registration Number (UUID)',
                required: false,
                schema: new OA\Schema(type: 'string')
            ),
            new OA\Parameter(
                name: 'election_id',
                in: 'query',
                description: 'Specific Election ID (optional, defaults to latest active)',
                required: false,
                schema: new OA\Schema(type: 'string')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Polling station found',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(
                            property: 'data',
                            type: 'object',
                            properties: [
                                new OA\Property(property: 'voter_name', type: 'string'),
                                new OA\Property(property: 'station_code', type: 'string'),
                                new OA\Property(property: 'station_no', type: 'string'),
                                new OA\Property(property: 'center_name', type: 'string'),
                                new OA\Property(property: 'address', type: 'string'),
                                new OA\Property(property: 'latitude', type: 'number'),
                                new OA\Property(property: 'longitude', type: 'number'),
                                new OA\Property(property: 'opening_time', type: 'string', example: '07:00'),
                                new OA\Property(property: 'closing_time', type: 'string', example: '19:00'),
                                new OA\Property(property: 'contact_phone', type: 'string'),
                                new OA\Property(property: 'accessibility', type: 'boolean')
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Voter or registration not found')
        ]
    )]
    public function find(Request $request): JsonResponse
    {
        $request->validate([
            'national_id' => 'required_without:voter_id|string',
            'voter_id' => 'required_without:national_id|string',
            'election_id' => 'nullable|string'
        ]);

        // 1. Find Voter
        $voterQuery = Voter::query();
        if ($request->has('national_id')) {
            $voterQuery->where('national_id', $request->national_id);
        } else {
            $voterQuery->where('voter_id', $request->voter_id);
        }
        $voter = $voterQuery->first();

        if (!$voter) {
            return response()->json([
                'success' => false,
                'message' => 'Voter not found'
            ], 404);
        }

        // 2. Find Election (Latest active or specified)
        if ($request->has('election_id')) {
            $election = Election::find($request->election_id);
        } else {
            // Priority 1: Active
            $election = Election::where('status', 'Active')
                ->orderBy('election_date', 'desc')
                ->first();
            
            // Priority 2: Planned or Scheduled (Upcoming)
            if (!$election) {
                $election = Election::whereIn('status', ['Scheduled', 'Planned'])
                    ->orderBy('election_date', 'asc')
                    ->first();
            }

            // Priority 3: Certified or Completed (Most recent past - for reference)
            if (!$election) {
                $election = Election::whereIn('status', ['Certified', 'Completed'])
                    ->orderBy('election_date', 'desc')
                    ->first();
            }
        }

        if (!$election) {
            return response()->json([
                'success' => false,
                'message' => 'No active election found'
            ], 404);
        }

        // 3. Find Registration
        $registration = Registration::with(['station.center'])
            ->where('voter_id', $voter->voter_id)
            ->where('election_id', $election->election_id)
            ->first();

        if (!$registration || !$registration->station) {
            return response()->json([
                'success' => false,
                'message' => 'Voter is not registered for this election or has no assigned station.'
            ], 404);
        }

        $station = $registration->station;
        $center = $station->center;

        return response()->json([
            'success' => true,
            'data' => [
                'voter_name' => $voter->full_name_en, // Or localized based on request
                'station_code' => $station->code,
                'station_no' => $station->station_no,
                'center_name' => $center->name,
                'address' => $center->address,
                'latitude' => $center->geo_lat,
                'longitude' => $center->geo_lng,
                'opening_time' => '07:00', // Hardcoded or from Election/Center settings
                'closing_time' => '19:00',
                'contact_phone' => $center->contact_phone,
                'accessibility' => $station->accessibility
            ]
        ]);
    }
}
