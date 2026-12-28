<?php

namespace Database\Factories;

use App\Models\Concreting;
use App\Models\Construction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Concreting>
 */
class ConcretingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => $this->faker->dateTimeBetween('now', '+1 year')->format('Y-m-d H:i:s'),
            'shift' => $this->faker->randomElement(['Madrugada', 'Manhã', 'Tarde', 'Noite']),
            'volume_m3' => $this->faker->randomFloat(2, 5, 100),
            'type' => $this->faker->randomElement(['Piso', 'Laje', 'Fundações', 'Pilar']),
            'status' => $this->faker->randomElement(['Agendada', 'Reagendada', 'Completa']),
            'construction_id' => Construction::factory(),
        ];
    }
}
