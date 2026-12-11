<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreConstructionRequest;
use App\Http\Resources\ConstructionResource;
use App\Models\Construction;
use Illuminate\Http\Request;

class ConstructionController extends Controller
{
    public function index(){
        $constructions = Construction::all();
        return ConstructionResource::collection($constructions);
    }

    public function store(StoreConstructionRequest $request, Construction $construction){
        
    }
}
