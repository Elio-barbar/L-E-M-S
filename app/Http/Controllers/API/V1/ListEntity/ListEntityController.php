<?php

namespace App\Http\Controllers\API\V1\ListEntity;

use App\Http\Controllers\Controller;
use App\Http\Requests\ListEntity\StoreListEntityRequest;
use App\Http\Requests\ListEntity\UpdateListEntityRequest;
use App\Http\Resources\ListEntityResource;
use App\Models\ListEntity;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class ListEntityController extends Controller
{
    public function index(): JsonResponse
    {
        $items = ListEntity::paginate(25);
        return response()->json(['success' => true, 'data' => ListEntityResource::collection($items)]);
    }

    public function show(string $id): JsonResponse
    {
        $item = ListEntity::findOrFail($id);
        return response()->json(['success' => true, 'data' => new ListEntityResource($item)]);
    }

    public function store(StoreListEntityRequest $request): JsonResponse
    {
        $this->authorize('create', ListEntity::class);
        $data = $request->validated();
        $data['list_id'] = (string) Str::uuid();

        $item = ListEntity::create($data);
        return response()->json(['success' => true, 'data' => new ListEntityResource($item)], 201);
    }

    public function update(UpdateListEntityRequest $request, string $id): JsonResponse
    {
        $item = ListEntity::findOrFail($id);
        $this->authorize('update', $item);
        $item->update($request->validated());
        return response()->json(['success' => true, 'data' => new ListEntityResource($item)]);
    }

    public function destroy(string $id): JsonResponse
    {
        $item = ListEntity::findOrFail($id);
        $this->authorize('delete', $item);
        $item->delete();
        return response()->json(['success' => true], 204);
    }
}
