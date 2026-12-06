<?php

namespace Database\Factories;

use App\Models\Construction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Construction>
 */
class ConstructionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => $this->faker->randomElement(['Residencial', 'Edifício', 'Condomínio', 'Casa', 'Pavilhão']) . ' ' . $this->faker->customer(),
            "customer" => $this->faker->randomElement([$this->faker->name, $this->faker->company]),
            "municipality_ibge" => (string) $this->faker->numberBetween(4300000, 4399999),
            "tecnical_lead" => $this->faker->name
        ];
    }
}
