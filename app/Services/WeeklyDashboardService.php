<?php

namespace App\Services;

use App\Models\Concreting;
use Carbon\Carbon;

class WeeklyDashboardService
{
    public function getData(string $start): array
    {
        $startDate = Carbon::parse($start)->startOfDay();

        $endDate = $startDate->copy()->addDays(6)->endOfDay();

        $concretings = Concreting::query()->with([
            'construction',
            'riskAssessments' => function ($query) {
                $query->latest();
            },
        ])
            ->whereBetween('date', [
                $startDate->toDateString(),
                $endDate->toDateString(),
            ])
            ->orderBy('date')
            ->get();

        return [
            'semana' => $startDate->toDateString(),

            'concretagens' => $concretings->map(
                function ($concreting) {
                    $avaliacao = $concreting->riskAssessments->first();

                    return [
                        'id' => $concreting->id,
                        'obra' => $concreting->construction->name,
                        'data' => $concreting->date->toDateString(),
                        'turno' => $concreting->shift->value,
                        'volumeM3' => (float) $concreting->volume_m3,
                        'risco' => $avaliacao?->level?->value,
                        'motivos' => $avaliacao?->reasons ?? [],
                        'sugestao' => null,
                    ];
                }
            )->values(),

            'fonte' => null,
        ];
    }
}
