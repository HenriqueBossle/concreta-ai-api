<?php

namespace App\Http\Controllers;

use App\Models\Concreting;
use App\Services\ReschedulingSuggestionService;

class ReschedulingSuggestionController extends Controller
{
    public function __construct(private ReschedulingSuggestionService $service) {}

    public function __invoke(Concreting $concreting)
    {
        $suggestion = $this->service->suggest($concreting);

        return response()->json($suggestion);
    }
}
