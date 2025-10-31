<?php

namespace App\Http\Controllers\API\V1\DelegateAccreditation;

use App\Http\Controllers\Controller;
use App\Http\Resources\DelegateAccreditationResource;
use App\Models\DelegateAccreditation;
use App\Http\Requests\DelegateAccreditation\StoreDelegateAccreditationRequest;
use App\Http\Requests\DelegateAccreditation\UpdateDelegateAccreditationRequest;
use Illuminate\Support\Str;

class DelegateAccreditationController extends Controller
{
    public function index()
    {
        return DelegateAccreditationResource::collection(DelegateAccreditation::paginate(15));
    }

    public function show($id)
    {
        $acc = DelegateAccreditation::findOrFail($id);
        return new DelegateAccreditationResource($acc);
    }

    public function store(StoreDelegateAccreditationRequest $request)
    {
        $data = $request->validated();
        $data['acc_id'] = $data['acc_id'] ?? (string) Str::uuid();
        $acc = DelegateAccreditation::create($data);
        return (new DelegateAccreditationResource($acc))->response()->setStatusCode(201);
    }

    public function update(UpdateDelegateAccreditationRequest $request, $id)
    {
        $acc = DelegateAccreditation::findOrFail($id);
        $acc->update($request->validated());
        return new DelegateAccreditationResource($acc);
    }

    public function destroy($id)
    {
        $acc = DelegateAccreditation::findOrFail($id);
        $acc->delete();
        return response()->noContent();
    }
}
