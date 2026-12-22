<?php

namespace App\Http\Controllers;

use App\Http\Requests\WeeklyDashboardRequest;
use App\Services\WeeklyDashboardService;

class WeeklyDashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __construct(private WeeklyDashboardService $service) {}

    public function __invoke(WeeklyDashboardRequest $request)
    {
        $data = $this->service->getData($request->validated('start'));

        return response()->json($data);
    }
}
