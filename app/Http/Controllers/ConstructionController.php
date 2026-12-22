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
        $constructions = Construction::paginate(15);

        return ConstructionResource::collection($constructions);
    }

    public function store(StoreConstructionRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $construction = Construction::create($data);

        return response()->json($construction, 201);
    }

    public function show(Construction $construction)
    {
        return new ConstructionResource($construction);
    }

    public function update(UpdateConstructionRequest $request, Construction $construction)
    {
        $data = $request->validated();
        $construction->update($data);

        return new ConstructionResource($construction);
    }

    public function destroy(Construction $construction)
    {
        $construction->delete();

        return response()->noContent();
    }
}
