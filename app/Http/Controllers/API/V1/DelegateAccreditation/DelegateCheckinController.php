<?php

namespace App\Http\Controllers\API\V1\DelegateAccreditation;

use App\Http\Controllers\Controller;
use App\Models\DelegateCheckin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Delegate Checkins',
    description: 'Management of delegate check-ins at polling stations'
)]
class DelegateCheckinController extends Controller
{
    #[OA\Get(
        path: '/api/v1/delegate-checkins',
        summary: 'List delegate check-ins',
        description: 'Retrieve a list of delegate check-ins',
        security: [['sanctum' => []]],
        tags: ['Delegate Checkins'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of check-ins',
                content: new OA\JsonContent(type: 'array', items: new OA\Items(ref: '#/components/schemas/DelegateCheckin'))
            )
        ]
    )]
    public function index()
    {
        $user = Auth::user();
        $query = DelegateCheckin::with(['user', 'station']);

        if ($user->party_id) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('party_id', $user->party_id);
            });
        }

        return response()->json($query->paginate(15));
    }

    #[OA\Post(
        path: '/api/v1/delegate-checkins',
        summary: 'Check in at a polling station',
        description: 'Record a delegate check-in',
        security: [['sanctum' => []]],
        tags: ['Delegate Checkins'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['station_id'],
                properties: [
                    new OA\Property(property: 'station_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'location_lat', type: 'number', format: 'float'),
                    new OA\Property(property: 'location_long', type: 'number', format: 'float')
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: 'Check-in recorded successfully'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'station_id' => 'required|exists:polling_station,station_id',
            'location_lat' => 'nullable|numeric',
            'location_long' => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $checkin = DelegateCheckin::create([
            'user_id' => Auth::id(),
            'station_id' => $request->station_id,
            'checkin_time' => now(),
            'location_lat' => $request->location_lat,
            'location_long' => $request->location_long,
        ]);

        return response()->json($checkin, 201);
    }
}
