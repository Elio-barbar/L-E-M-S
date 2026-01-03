<?php

namespace App\Http\Controllers\API\V1\DelegateAccreditation;

use App\Http\Controllers\Controller;
use App\Models\IrregularityReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Irregularity Reports',
    description: 'Management of election irregularity reports submitted by delegates'
)]
class IrregularityReportController extends Controller
{
    #[OA\Get(
        path: '/api/v1/irregularity-reports',
        summary: 'List irregularity reports',
        description: 'Retrieve a list of irregularity reports',
        security: [['sanctum' => []]],
        tags: ['Irregularity Reports'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of reports',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/IrregularityReport'))
            )
        ]
    )]
    public function index()
    {
        $user = Auth::user();
        $query = IrregularityReport::with(['user', 'station', 'election']);

        if ($user->party_id) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('party_id', $user->party_id);
            });
        }

        return response()->json($query->paginate(15));
    }

    #[OA\Post(
        path: '/api/v1/irregularity-reports',
        summary: 'Submit an irregularity report',
        description: 'Create a new irregularity report',
        security: [['sanctum' => []]],
        tags: ['Irregularity Reports'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['station_id', 'election_id', 'type', 'description'],
                properties: [
                    new OA\Property(property: 'station_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'type', type: 'string', enum: ['fraud', 'procedural', 'violence', 'other']),
                    new OA\Property(property: 'description', type: 'string'),
                    new OA\Property(property: 'media_url', type: 'string', nullable: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Report created successfully'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'station_id' => 'required|exists:polling_station,station_id',
            'election_id' => 'required|exists:election,election_id',
            'type' => 'required|string|in:fraud,procedural,violence,other',
            'description' => 'required|string',
            'media_url' => 'nullable|string|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $report = IrregularityReport::create([
            'user_id' => Auth::id(), // Assumes authenticated user
            'station_id' => $request->station_id,
            'election_id' => $request->election_id,
            'type' => $request->type,
            'description' => $request->description,
            'status' => 'pending',
            'media_url' => $request->media_url,
        ]);

        return response()->json($report, 201);
    }
}
