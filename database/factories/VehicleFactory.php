<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vehicle>
 */
class VehicleFactory extends Factory
{
    public function definition(): array
    {
        $category = Category::query()->inRandomOrder()->first()
            ?? Category::query()->create(['name' => 'Cars']);

        return [
            'category_id' => $category->id,
            'category' => $category->name,
            'name' => fake()->company().' '.fake()->randomElement(['City', 'Cruiser', 'Tourer']),
            'brand' => fake()->company(),
            'model' => fake()->bothify('20##'),
            'year' => fake()->numberBetween(2015, (int) date('Y')),
            'description' => fake()->sentence(),
            'fuel_type' => fake()->randomElement(['Petrol', 'Diesel', 'Hybrid', 'Electric']),
            'transmission' => fake()->randomElement(['Automatic', 'Manual']),
            'seats' => fake()->numberBetween(2, 8),
            'features' => [],
            'daily_rate' => fake()->numberBetween(12000, 80000),
            'is_available' => true,
            'image_paths' => [],
        ];
    }
}
