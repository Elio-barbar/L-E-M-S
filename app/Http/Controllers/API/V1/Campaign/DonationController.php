<?php

namespace App\Http\Controllers\API\V1\Campaign;

use App\Http\Controllers\Controller;
use App\Http\Requests\Campaign\StoreDonationRequest;
use App\Http\Resources\DonationResource;
use App\Models\Donation;
use Illuminate\Support\Str;

class DonationController extends Controller
{
    public function index()
    {
        return DonationResource::collection(Donation::paginate(15));
    }

    public function store(StoreDonationRequest $request)
    {
        $data = $request->validated();
        $data['donation_id'] = $data['donation_id'] ?? (string) Str::uuid();

        $donation = Donation::create($data);
        return (new DonationResource($donation))->response()->setStatusCode(201);
    }

    public function show($id)
    {
        $donation = Donation::findOrFail($id);
        return new DonationResource($donation);
    }

    public function destroy($id)
    {
        $donation = Donation::findOrFail($id);
        $donation->delete();
        return response()->noContent();
    }
}
