<?php

namespace App\Http\Controllers\API\V1\DelegateAccreditation;

use App\Http\Controllers\Controller;
use App\Http\Resources\DelegateAccreditationResource;
use App\Models\DelegateAccreditation;
use App\Http\Requests\DelegateAccreditation\StoreDelegateAccreditationRequest;
use App\Http\Requests\DelegateAccreditation\UpdateDelegateAccreditationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(
    name: 'Delegate Accreditation',
    description: 'Party delegate (field worker) accreditation and badge management for Makina Intikhabiya'
)]
class DelegateAccreditationController extends Controller
{
    #[OA\Get(
        path: '/api/v1/delegate-accreditations',
        summary: 'List all delegate accreditations',
        description: 'Retrieve paginated list of party delegates with accreditation status and assigned zones',
        security: [['sanctum' => []]],
        tags: ['Delegate Accreditation'],
        parameters: [
            new OA\Parameter(
                name: 'page',
                in: 'query',
                required: false,
                description: 'Page number',
                schema: new OA\Schema(type: 'integer', example: 1)
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Delegate accreditations retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            type: 'array',
                            items: new OA\Items(
                                properties: [
                                    new OA\Property(property: 'acc_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                                    new OA\Property(property: 'party_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                                    new OA\Property(property: 'badge_number', type: 'string', example: 'DEL-2022-001'),
                                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'suspended', 'revoked'], example: 'active'),
                                    new OA\Property(property: 'issued_date', type: 'string', format: 'date', example: '2022-04-15')
                                ],
                                type: 'object'
                            )
                        ),
                        new OA\Property(property: 'current_page', type: 'integer', example: 1),
                        new OA\Property(property: 'per_page', type: 'integer', example: 15),
                        new OA\Property(property: 'total', type: 'integer', example: 120)
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated')
        ]
    )]
    public function index()
    {
        $user = Auth::user();
        $query = DelegateAccreditation::with(['station', 'user']);

        if ($user && $user->party_id) {
            $query->whereHas('user', function ($q) use ($user) {
                $q->where('party_id', $user->party_id);
            });
        }

        return DelegateAccreditationResource::collection($query->paginate(15));
    }

    #[OA\Get(
        path: '/api/v1/delegate-accreditations/{id}',
        summary: 'Get delegate accreditation details',
        description: 'Retrieve detailed information for a specific delegate accreditation',
        security: [['sanctum' => []]],
        tags: ['Delegate Accreditation'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Delegate accreditation UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Delegate accreditation details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'acc_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                        new OA\Property(property: 'party_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'badge_number', type: 'string', example: 'DEL-2022-001'),
                        new OA\Property(property: 'status', type: 'string', enum: ['active', 'suspended', 'revoked'], example: 'active'),
                        new OA\Property(property: 'issued_date', type: 'string', format: 'date', example: '2022-04-15'),
                        new OA\Property(property: 'national_id', type: 'string', example: '1234567890'),
                        new OA\Property(property: 'phone', type: 'string', example: '+961-3-123456')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Delegate accreditation not found')
        ]
    )]
    public function show($id)
    {
        $acc = DelegateAccreditation::with('station')->findOrFail($id);
        return new DelegateAccreditationResource($acc);
    }

    #[OA\Post(
        path: '/api/v1/delegate-accreditations',
        summary: 'Create new delegate accreditation',
        description: 'Issue new accreditation badge for party field worker',
        security: [['sanctum' => []]],
        tags: ['Delegate Accreditation'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['delegate_name', 'party_id', 'electoral_zone_id', 'badge_number', 'issued_date'],
                properties: [
                    new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                    new OA\Property(property: 'party_id', type: 'string', format: 'uuid', description: 'Party UUID'),
                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid', description: 'Assigned zone UUID'),
                    new OA\Property(property: 'badge_number', type: 'string', example: 'DEL-2022-001'),
                    new OA\Property(property: 'national_id', type: 'string', example: '1234567890'),
                    new OA\Property(property: 'phone', type: 'string', example: '+961-3-123456'),
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'suspended', 'revoked'], example: 'active'),
                    new OA\Property(property: 'issued_date', type: 'string', format: 'date', example: '2022-04-15')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Delegate accreditation created successfully (acc_id auto-generated)',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'acc_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                        new OA\Property(property: 'badge_number', type: 'string', example: 'DEL-2022-001')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function store(StoreDelegateAccreditationRequest $request)
    {
        $data = $request->validated();
        $data['acc_id'] = $data['acc_id'] ?? (string) Str::uuid();
        $acc = DelegateAccreditation::create($data);
        return (new DelegateAccreditationResource($acc))->response()->setStatusCode(201);
    }

    #[OA\Put(
        path: '/api/v1/delegate-accreditations/{id}',
        summary: 'Update delegate accreditation',
        description: 'Update delegate accreditation information or status (e.g., suspend or revoke)',
        security: [['sanctum' => []]],
        tags: ['Delegate Accreditation'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Delegate accreditation UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                    new OA\Property(property: 'electoral_zone_id', type: 'string', format: 'uuid', description: 'Reassign to different zone'),
                    new OA\Property(property: 'status', type: 'string', enum: ['active', 'suspended', 'revoked'], example: 'suspended'),
                    new OA\Property(property: 'phone', type: 'string', example: '+961-3-123456')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Delegate accreditation updated successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'acc_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'delegate_name', type: 'string', example: 'Ahmad Hassan'),
                        new OA\Property(property: 'status', type: 'string', example: 'suspended')
                    ],
                    type: 'object'
                )
            ),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Delegate accreditation not found'),
            new OA\Response(response: 422, description: 'Validation error')
        ]
    )]
    public function update(UpdateDelegateAccreditationRequest $request, $id)
    {
        $acc = DelegateAccreditation::findOrFail($id);
        $acc->update($request->validated());
        return new DelegateAccreditationResource($acc);
    }

    #[OA\Delete(
        path: '/api/v1/delegate-accreditations/{id}',
        summary: 'Delete delegate accreditation',
        description: 'Permanently remove delegate accreditation record',
        security: [['sanctum' => []]],
        tags: ['Delegate Accreditation'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Delegate accreditation UUID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            )
        ],
        responses: [
            new OA\Response(response: 204, description: 'Delegate accreditation deleted successfully'),
            new OA\Response(response: 401, description: 'Unauthenticated'),
            new OA\Response(response: 404, description: 'Delegate accreditation not found')
        ]
    )]
    public function destroy($id)
    {
        $acc = DelegateAccreditation::findOrFail($id);
        $acc->delete();
        return response()->noContent();
    }
}
