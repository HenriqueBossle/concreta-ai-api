<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConstructionRequest;
use App\Http\Requests\UpdateConstructionRequest;
use App\Http\Resources\ConstructionResource;
use App\Models\Construction;

class ConstructionController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Construction::class);

        $constructions = Construction::paginate(15);

        return ConstructionResource::collection($constructions);
    }

    public function store(StoreConstructionRequest $request)
    {
        $this->authorize('create', Construction::class);

        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $construction = Construction::create($data);

        return response()->json(
            (new ConstructionResource($construction))->resolve($request),
            201,
        );
    }

    public function show(Construction $construction)
    {
        $this->authorize('view', $construction);

        return new ConstructionResource($construction);
    }

    public function update(UpdateConstructionRequest $request, Construction $construction)
    {
        $this->authorize('update', $construction);

        $data = $request->validated();
        $construction->update($data);

        return new ConstructionResource($construction);
    }

    public function destroy(Construction $construction)
    {
        $this->authorize('delete', $construction);

        $construction->delete();

        return response()->noContent();
    }
}
