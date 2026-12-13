<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConcretingRequest;
use App\Http\Requests\UpdateConcretingRequest;
use App\Http\Resources\ConcretingResource;
use App\Models\Concreting;
use App\Models\Construction;

class ConcretingController extends Controller
{
    public function index(?Construction $construction = null)
    {
        $concretings = $construction
            ? $construction->concreting()->paginate(15)
            : Concreting::paginate(15);

        return ConcretingResource::collection($concretings);
    }

    public function store(StoreConcretingRequest $request, Construction $construction)
    {
        $concreting = $construction->concreting()->create($request->validated());

        return response()->json($concreting, 201);
    }

    public function show(Concreting $concreting)
    {
        return new ConcretingResource($concreting);
    }

    public function update(UpdateConcretingRequest $request, Concreting $concreting)
    {
        $data = $request->validated();
        $concreting->update($data);
        return new ConcretingResource($concreting);
    }

    public function destroy(Concreting $concreting)
    {
        $concreting->delete();
        return response()->noContent();
    }
}
