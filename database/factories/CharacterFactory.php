<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Universe;

class CharacterFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->firstName(), 
            'real_name' => $this->faker->name(),           
            'gender' => $this->faker->randomElement(['Male', 'Female', 'Other']),
            'id_universe' => Universe::inRandomOrder()->value('id'), 
        ];
    }
}
