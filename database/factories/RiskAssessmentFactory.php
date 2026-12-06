<?php

namespace Database\Factories;

use App\Models\RiskAssessment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RiskAssessment>
 */
class RiskAssessmentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'level' => $this->faker->randomElement(["Alto", "Medio", "Baixo"]),
            'score' => $this->faker->randomDigit(),
            'reasons' => $this->faker->sentences(3),
            'construction_id' => \App\Models\Construction :: factory (), 
            'weather_forecast_id' => \App\Models\WeatherForecast :: factory () 
        ];
    }
}
