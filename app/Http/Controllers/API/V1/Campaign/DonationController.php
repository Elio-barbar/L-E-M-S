<?php

namespace App\Http\Controllers\API\V1\Campaign;

use App\Http\Controllers\Controller;
use App\Http\Requests\Campaign\StoreDonationRequest;
use App\Http\Resources\DonationResource;
use App\Models\Donation;
use Illuminate\Support\Str;
use OpenApi\Attributes as OA;

#[OA\Tag(name: 'Campaign Donations', description: 'Campaign finance and donation tracking')]
class DonationController extends Controller
{
    #[OA\Get(
        path: '/api/v1/donations',
        summary: 'List campaign donations',
        description: 'Retrieve paginated list of campaign donations with donor information',
        security: [['sanctum' => []]],
        tags: ['Campaign Donations'],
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
                description: 'Donations retrieved successfully',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(
                        properties: [
                            new OA\Property(property: 'donation_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'donor_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'recipient_type', type: 'string', example: 'candidate'),
                            new OA\Property(property: 'recipient_id', type: 'string', format: 'uuid'),
                            new OA\Property(property: 'amount', type: 'number', format: 'decimal', example: 5000.00),
                            new OA\Property(property: 'donation_date', type: 'string', format: 'date'),
                            new OA\Property(property: 'payment_method', type: 'string', example: 'bank_transfer'),
                        ]
                    )
                )
            ),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function index()
    {
        return DonationResource::collection(Donation::paginate(15));
    }

    #[OA\Post(
        path: '/api/v1/donations',
        summary: 'Record campaign donation',
        description: 'Register a new campaign donation with auto-generated donation ID',
        security: [['sanctum' => []]],
        tags: ['Campaign Donations'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['donor_id', 'recipient_type', 'recipient_id', 'amount', 'donation_date'],
                properties: [
                    new OA\Property(property: 'donor_id', type: 'string', format: 'uuid', description: 'Donor UUID'),
                    new OA\Property(property: 'recipient_type', type: 'string', example: 'candidate', description: 'Type of recipient (candidate, party, list)'),
                    new OA\Property(property: 'recipient_id', type: 'string', format: 'uuid', description: 'Recipient UUID'),
                    new OA\Property(property: 'amount', type: 'number', format: 'decimal', example: 5000.00, description: 'Donation amount in LBP'),
                    new OA\Property(property: 'donation_date', type: 'string', format: 'date', example: '2024-03-15'),
                    new OA\Property(property: 'payment_method', type: 'string', example: 'bank_transfer', description: 'Payment method used'),
                    new OA\Property(property: 'transaction_reference', type: 'string', nullable: true, example: 'TXN-12345'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Donation recorded successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'donation_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'amount', type: 'number'),
                    ]
                )
            ),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(StoreDonationRequest $request)
    {
        $data = $request->validated();
        $data['donation_id'] = $data['donation_id'] ?? (string) Str::uuid();

        $donation = Donation::create($data);
        return (new DonationResource($donation))->response()->setStatusCode(201);
    }

    #[OA\Get(
        path: '/api/v1/donations/{id}',
        summary: 'Get donation details',
        description: 'Retrieve details for a specific campaign donation including donor and recipient information',
        security: [['sanctum' => []]],
        tags: ['Campaign Donations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Donation ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Donation details retrieved successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'donation_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'donor_id', type: 'string', format: 'uuid'),
                        new OA\Property(property: 'amount', type: 'number', format: 'decimal'),
                        new OA\Property(property: 'donation_date', type: 'string', format: 'date'),
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'Donation not found'),
            new OA\Response(response: 401, description: 'Unauthorized'),
        ]
    )]
    public function show($id)
    {
        $donation = Donation::findOrFail($id);
        return new DonationResource($donation);
    }

    #[OA\Delete(
        path: '/api/v1/donations/{id}',
        summary: 'Delete donation record',
        description: 'Remove a donation record from the system',
        security: [['sanctum' => []]],
        tags: ['Campaign Donations'],
        parameters: [
            new OA\Parameter(
                name: 'id',
                in: 'path',
                required: true,
                description: 'Donation ID',
                schema: new OA\Schema(type: 'string', format: 'uuid')
            ),
        ],
        responses: [
            new OA\Response(
                response: 204,
                description: 'Donation deleted successfully'
            ),
            new OA\Response(response: 404, description: 'Donation not found'),
        ]
    )]
    public function destroy($id)
    {
        $donation = Donation::findOrFail($id);
        $donation->delete();
        return response()->noContent();
    }
}
