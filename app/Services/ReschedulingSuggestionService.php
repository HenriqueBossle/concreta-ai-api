<?php

namespace App\Services;

use App\Models\Concreting;
use App\Models\RiskRule;
use App\Models\WeatherForecast;
use Carbon\Carbon;

class ReschedulingSuggestionService
{
    private const SHIFT_START_HOURS = [
        'DAWN' => 0,
        'MORNING' => 6,
        'AFTERNOON' => 12,
        'NIGHT' => 18,
    ];

    public function __construct(private RiskCalculatorService $calculator) {}

    public function suggest(Concreting $concreting): ?array
    {
        $concreting->loadMissing([
            'construction',
            'riskAssessments' => fn ($query) => $query->latest('id'),
            'riskAssessments.weatherForecast',
        ]);

        $assessment = $concreting->riskAssessments->first();

        if (
            $assessment === null
            || $assessment->level === null
            || $assessment->level->value === 'LOW'
            || $concreting->construction === null
            || $concreting->construction->municipality_ibge === null
        ) {
            return null;
        }

        $riskRules = RiskRule::query()
            ->where('is_active', true)
            ->get();

        if ($riskRules->isEmpty()) {
            return null;
        }

        // Horário do turno atual.
        $currentSlot = $this->currentSlot();

        // Horário da concretagem original.
        $originalSlot = $this->slotDateTime(
            $concreting->date,
            $concreting->shift->value
        );

        // Busca previsões dos próximos 7 dias.
        $endDate = $concreting->date->copy()->addDays(7);

        $forecasts = WeatherForecast::query()
            ->where(
                'municipality_ibge',
                $concreting->construction->municipality_ibge
            )
            ->whereBetween('date', [
                $concreting->date->toDateString(),
                $endDate->toDateString(),
            ])
            // Primeiro as previsões consultadas mais recentemente.
            ->orderByDesc('queried_at')
            ->orderByDesc('id')
            ->get()
            // Mantém somente uma previsão por data e turno.
            ->unique(fn ($forecast) => $this->slotKey($forecast))
            ->sortBy(fn ($forecast) => $this->slotDateTime(
                $forecast->date,
                $forecast->shift->value
            )->timestamp)
            ->values();

        foreach ($forecasts as $forecast) {
            $forecastSlot = $this->slotDateTime(
                $forecast->date,
                $forecast->shift->value
            );

            // Não sugere turnos anteriores ou iguais
            // à concretagem original.
            if (! $forecastSlot->greaterThan($originalSlot)) {
                continue;
            }

            // Não sugere turnos que já passaram.
            if (! $forecastSlot->greaterThan($currentSlot)) {
                continue;
            }

            $result = $this->calculator->calculate(
                $forecast,
                $riskRules
            );

            // Risco baixo significa que nenhuma regra ativa foi acionada.
            if ($result['score'] !== 0) {
                continue;
            }

            return [
                'date' => $forecast->date->toDateString(),
                'shift' => $forecast->shift->value,
                'score' => $result['score'],
                'reasons' => $result['reasons'],
            ];
        }

        return null;
    }

    /**
     * Gera uma identificação única para data e turno.
     */
    private function slotKey(WeatherForecast $forecast): string
    {
        return $forecast->date->toDateString()
            .'-'
            .$forecast->shift->value;
    }

    /**
     * Converte data e turno em uma data/hora comparável.
     */
    private function slotDateTime($date, string $shift): Carbon
    {
        return $date->copy()
            ->startOfDay()
            ->addHours(self::SHIFT_START_HOURS[$shift]);
    }

    /**
     * Identifica o turno atual.
     *
     * Considera a madrugada como continuação
     * do turno da noite do dia anterior.
     */
    private function currentSlot(): Carbon
    {
        $now = now();

        if ($now->hour < 6) {
            return $now->copy()
                ->subDay()
                ->startOfDay()
                ->addHours(18);
        }

        if ($now->hour < 12) {
            return $now->copy()
                ->startOfDay()
                ->addHours(6);
        }

        if ($now->hour < 18) {
            return $now->copy()
                ->startOfDay()
                ->addHours(12);
        }

        return $now->copy()
            ->startOfDay()
            ->addHours(18);
    }
}
