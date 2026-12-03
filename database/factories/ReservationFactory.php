<?php

namespace Database\Factories;

use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Reservation>
 */
class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $pickupAt = now()->addWeek();

        return [
            'customer_name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->e164PhoneNumber(),
            'vehicle_type' => fake()->randomElement(['Compact', 'Sedan', 'SUV', 'Luxury', 'Van']),
            'pickup_location' => fake()->city(),
            'return_location' => fake()->city(),
            'pickup_at' => $pickupAt,
            'return_at' => $pickupAt->copy()->addDay(),
            'message' => fake()->optional()->sentence(),
        ];
    }
}
