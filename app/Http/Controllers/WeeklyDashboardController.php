<?php

namespace App\Http\Controllers;

use App\Services\WeeklyDashboardService;
use Illuminate\Http\Request;

class WeeklyDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __construct(private WeeklyDashboardService $service) {}

    public function __invoke(Request $request)
    {
        $data = $this->service->getData($request->string('start')->toString());

        return response()->json($data);
    }
}
