<?php

namespace Database\Factories;

use App\Enums\ServiceTypeEnum;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->unique()->words(3, true),
            'duration' => $this->faker->numberBetween(15, 120),
            'description' => $this->faker->sentence(8),
        ];
    }
}
