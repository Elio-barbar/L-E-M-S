<?php

namespace App\Http\Controllers\API\V1\Registration;

use App\Http\Controllers\Controller;
use App\Http\Requests\Registration\StoreRegistrationRequest;
use App\Http\Requests\Registration\UpdateRegistrationRequest;
use App\Http\Resources\RegistrationResource;
use App\Models\Registration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $regs = Registration::with(['voter'])->paginate(25);
        return response()->json(['success' => true, 'data' => RegistrationResource::collection($regs)]);
    }

    public function show($id): JsonResponse
    {
        $reg = Registration::findOrFail($id);
        return response()->json(['success' => true, 'data' => new RegistrationResource($reg)]);
    }

    public function store(StoreRegistrationRequest $request): JsonResponse
    {
        $this->authorize('create', Registration::class);

        $data = $request->validated();
        $data['registration_id'] = \Ramsey\Uuid\Uuid::uuid4()->toString();

        $reg = Registration::create($data);

        return response()->json(['success' => true, 'data' => new RegistrationResource($reg)], 201);
    }

    public function update(UpdateRegistrationRequest $request, $id): JsonResponse
    {
        $reg = Registration::findOrFail($id);
        $this->authorize('update', $reg);

        $reg->update($request->validated());

        return response()->json(['success' => true, 'data' => new RegistrationResource($reg)]);
    }

    public function destroy($id): JsonResponse
    {
        $reg = Registration::findOrFail($id);
        $this->authorize('delete', $reg);
        $reg->delete();
        return response()->json(['success' => true], 204);
    }
}
