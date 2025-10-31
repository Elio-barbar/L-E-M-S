<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Models\CampaignMaterial;
use App\Http\Resources\Campaign\CampaignMaterialResource;
use Illuminate\Http\Request;
use App\Http\Requests\Campaign\StoreCampaignMaterialRequest;
use App\Http\Requests\Campaign\UpdateCampaignMaterialRequest;

class CampaignMaterialController extends Controller
{
    public function index(Request $request)
    {
        $materials = CampaignMaterial::paginate(15);
        return CampaignMaterialResource::collection($materials);
    }

    public function show($id)
    {
        $material = CampaignMaterial::where('material_id', $id)->firstOrFail();
        return new CampaignMaterialResource($material);
    }

    public function store(StoreCampaignMaterialRequest $request)
    {
        $data = $request->validated();

        $material = CampaignMaterial::create(array_merge($data, [
            'material_id' => (string) \Illuminate\Support\Str::uuid(),
        ]));

        return new CampaignMaterialResource($material);
    }

    public function update(UpdateCampaignMaterialRequest $request, $id)
    {
        $material = CampaignMaterial::where('material_id', $id)->firstOrFail();
        $data = $request->validated();

        // if trying to change approval, ensure user can approve
        if (array_key_exists('approved', $data)) {
            $this->authorize('approve', $material);
        } else {
            $this->authorize('update', $material);
        }

        $material->update($data);
        return new CampaignMaterialResource($material);
    }

    public function destroy($id)
    {
        $material = CampaignMaterial::where('material_id', $id)->firstOrFail();
        $this->authorize('delete', $material);
        $material->delete();
        return response()->noContent();
    }
}
