<?php

namespace App\Http\Controllers\API\V1\Party;

use App\Http\Controllers\Controller;
use App\Http\Requests\Party\LogVoterOpinionRequest;
use App\Http\Resources\VoterOpinionResource;
use App\Models\VoterOpinion;
use App\Models\Voter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoterSentimentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        // list opinions for current party with pagination
        $opinions = VoterOpinion::with('voter')->paginate(25);

        return response()->json(['success' => true, 'data' => VoterOpinionResource::collection($opinions)]);
    }

    public function store(LogVoterOpinionRequest $request, Voter $voter): JsonResponse
    {
        $this->authorize('create', VoterOpinion::class);

        $data = $request->validated();
        $data['opinion_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();
        $data['voter_id'] = $voter->voter_id;
        $data['party_id'] = auth()->user()->party_id;
        $data['user_id'] = auth()->id();

        $opinion = VoterOpinion::create($data);

        return response()->json(['success' => true, 'data' => new VoterOpinionResource($opinion)], 201);
    }
}
