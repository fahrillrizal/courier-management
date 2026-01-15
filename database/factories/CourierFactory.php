<?php

namespace Database\Factories;

use App\Models\Courier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Courier>
 */
class CourierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    protected $model = Courier::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'level' => fake()->numberBetween(1, 5),
            'vehicle_type' => fake()->randomElement(['motorcycle', 'car', 'bicycle', 'truck', 'van']),
            'vehicle_plate' => strtoupper(fake()->bothify('? #### ??')),
            'is_active' => fake()->boolean(90),
            'registered_at' => fake()->dateTimeBetween('-2 years', 'now'),
        ];
    }

    public function active(): static
    {
        return $this->state(fn(array $attributes) => ['is_active' => true]);
    }

    public function inactive(): static
    {
        return $this->state(fn(array $attributes) => ['is_active' => false]);
    }

    public function level(int $level): static
    {
        return $this->state(fn(array $attributes) => ['level' => $level]);
    }
}
