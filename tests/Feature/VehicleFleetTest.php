<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VehicleFleetTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_single_page_shows_database_vehicles_in_sri_lankan_rupees_without_fake_ratings_or_driver_profiles(): void
    {
        $category = Category::query()->where('name', 'SUVs')->firstOrFail();

        $vehicle = Vehicle::factory()->create([
            'category_id' => $category->id,
            'category' => 'SUVs',
            'name' => 'Sample SUV',
            'model' => 'Tourer 2026',
            'description' => 'A comfortable vehicle for a family trip.',
            'seats' => 7,
            'daily_rate' => 32500,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Rs. 32,500')
            ->assertSee('7 seats')
            ->assertSee('SUVs')
            ->assertSee('data-category-filter="'.$category->id.'"', false)
            ->assertSee('data-category-introduction="'.$category->id.'"', false)
            ->assertSee('View details')
            ->assertSee('href="#vehicle-detail-'.$vehicle->id.'"', false)
            ->assertSee('Available')
            ->assertDontSee('MPG')
            ->assertDontSee('bags')
            ->assertDontSee('4.9/5')
            ->assertDontSee('happy drivers')
            ->assertDontSee('$5');
    }

    public function test_all_required_vehicle_categories_are_available_to_filter_and_request(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();

        foreach (Category::query()->pluck('name') as $category) {
            $response->assertSee($category);
        }
    }
}
