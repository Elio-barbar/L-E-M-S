<?php

namespace App\Http\Controllers\Campaign;

use App\Http\Controllers\Controller;
use App\Models\CampaignMaterial;
use App\Http\Resources\Campaign\CampaignMaterialResource;
use Illuminate\Http\Request;
use App\Http\Requests\Campaign\StoreCampaignMaterialRequest;
use App\Http\Requests\Campaign\UpdateCampaignMaterialRequest;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Campaign Materials', description: 'Campaign material submission, review, and approval')]
class CampaignMaterialController extends Controller
{
    #[OA\Get(
        path: '/api/v1/campaign-materials',
        summary: 'List campaign materials',
        description: 'Retrieve paginated list of campaign materials including posters, flyers, and digital content',
        security: [['sanctum' => []]],
        tags: ['Campaign Materials'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number',
                schema: new OA\Schema(type: 'integer', default: 1, example: 1)
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Campaign materials retrieved successfully',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'material_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'subject_type', type: 'string', example: 'candidate'),
                            new OA\Property(property: 'subject_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'material_type', type: 'string', example: 'poster'),
                            new OA\Property(property: 'title', type: 'string', example: 'Vote for Change'),
                            new OA\Property(property: 'approved', type: 'boolean', example: true),
                            new OA\Property(property: 'submission_date', type: 'string', format: 'date'),
                        ]
                    )
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index(Request $request)
    {
        $materials = CampaignMaterial::paginate(15);
        return CampaignMaterialResource::collection($materials);
    }

    #[OA\Get(
        path: '/api/v1/campaign-materials/{id}',
        summary: 'Get campaign material details',
        description: 'Retrieve details for a specific campaign material including approval status',
        security: [['sanctum' => []]],
        tags: ['Campaign Materials'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Material ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Material details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'material_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'material_type', type: 'string'),
                        new OA\Property(property: 'title', type: 'string'),
                        new OA\Property(property: 'description', type: 'string', nullable: true),
                        new OA\Property(property: 'approved', type: 'boolean'),
                        new OA\Property(property: 'file_url', type: 'string', nullable: true),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Material not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show($id)
    {
        $material = CampaignMaterial::where('material_id', $id)->firstOrFail();
        return new CampaignMaterialResource($material);
    }

    #[OA\Post(
        path: '/api/v1/campaign-materials',
        summary: 'Submit campaign material',
        description: 'Submit new campaign material for review with auto-generated material ID',
        security: [['sanctum' => []]],
        tags: ['Campaign Materials'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['election_id', 'subject_type', 'subject_id', 'material_type', 'title'],
                properties: [
                    new OA\Property(property: 'election_id', type: 'string', format: 'uuid'),
                    new OA\Property(property: 'subject_type', type: 'string', example: 'candidate', description: 'Type of submitter'),
                    new OA\Property(property: 'subject_id', type: 'string', format: 'uuid', description: 'Submitter UUID'),
                    new OA\Property(property: 'material_type', type: 'string', example: 'poster', description: 'Type of material (poster, flyer, video, etc.)'),
                    new OA\Property(property: 'title', type: 'string', example: 'Vote for Change Campaign Poster'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                    new OA\Property(property: 'file_url', type: 'string', nullable: true, example: 'https://storage.lems.gov.lb/materials/poster1.pdf'),
                    new OA\Property(property: 'submission_date', type: 'string', format: 'date', example: '2024-03-15'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Campaign material submitted successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'material_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'title', type: 'string'),
                        new OA\Property(property: 'approved', type: 'boolean', example: false),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreCampaignMaterialRequest $request)
    {
        $data = $request->validated();

        $material = CampaignMaterial::create(array_merge($data, [
            'material_id' => (string) \Illuminate\Support\Str::uuid(),
        ]));

        return new CampaignMaterialResource($material);
    }

    #[OA\Put(
        path: '/api/v1/campaign-materials/{id}',
        summary: 'Update campaign material',
        description: 'Update campaign material details or approval status. Changing approval status requires special permission',
        security: [['sanctum' => []]],
        tags: ['Campaign Materials'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Material ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'title', type: 'string'),
                    new OA\Property(property: 'description', type: 'string', nullable: true),
                    new OA\Property(property: 'file_url', type: 'string', nullable: true),
                    new OA\Property(property: 'approved', type: 'boolean', description: 'Requires approve permission'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Campaign material updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'material_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'title', type: 'string'),
                        new OA\Property(property: 'approved', type: 'boolean'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Material not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires update or approve permission'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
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

    #[OA\Delete(
        path: '/api/v1/campaign-materials/{id}',
        summary: 'Delete campaign material',
        description: 'Remove a campaign material from the system',
        security: [['sanctum' => []]],
        tags: ['Campaign Materials'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Material ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Campaign material deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Material not found'),
            new OA\Response(response: 403, description: 'Forbidden - requires delete permission'),
        ]
    )]
    public function destroy($id)
    {
        $material = CampaignMaterial::where('material_id', $id)->firstOrFail();
        $this->authorize('delete', $material);
        $material->delete();
        return response()->noContent();
    }
}
