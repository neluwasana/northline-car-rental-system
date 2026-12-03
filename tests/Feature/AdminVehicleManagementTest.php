<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminVehicleManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_sent_to_the_admin_login_before_accessing_fleet_management(): void
    {
        $this->get(route('admin.vehicles.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_accounts_cannot_manage_vehicles(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => false]))
            ->get(route('admin.vehicles.index'))
            ->assertForbidden();
    }

    public function test_only_an_admin_account_can_sign_in_to_the_fleet_panel(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'a-strong-password-123',
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'email' => $user->email,
            'password' => 'a-strong-password-123',
        ])->assertRedirect(route('admin.vehicles.index'));

        $this->assertAuthenticatedAs($user);

        Auth::logout();

        $regularUser = User::factory()->create([
            'email' => 'customer@example.test',
            'password' => 'a-strong-password-123',
            'is_admin' => false,
        ]);

        $this->from(route('admin.login'))->post(route('admin.login.store'), [
            'email' => $regularUser->email,
            'password' => 'a-strong-password-123',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_create_update_replace_photos_and_delete_a_vehicle(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin);
        $weddingCars = Category::query()->where('name', 'Wedding Cars')->firstOrFail();
        $luxuryCars = Category::query()->where('name', 'Luxury Cars')->firstOrFail();

        $this->post(route('admin.vehicles.store'), [
            'category_id' => $weddingCars->id,
            'name' => 'Ceremony Sedan',
            'brand' => 'Northline Motors',
            'model' => 'Classic 2026',
            'year' => 2026,
            'description' => 'A refined vehicle for a special occasion.',
            'fuel_type' => 'Petrol',
            'transmission' => 'Automatic',
            'seats' => 5,
            'features' => 'Leather seats, Air conditioning',
            'daily_rate' => 60000,
            'is_available' => '1',
            'images' => [
                UploadedFile::fake()->image('ceremony-front.jpg', 1200, 800),
                UploadedFile::fake()->image('ceremony-side.jpg', 1200, 800),
            ],
        ])->assertRedirect(route('admin.vehicles.index'));

        $vehicle = Vehicle::query()->where('name', 'Ceremony Sedan')->firstOrFail();
        $this->assertDatabaseHas('vehicles', [
            'id' => $vehicle->id,
            'daily_rate' => 60000,
            'category' => 'Wedding Cars',
            'category_id' => $weddingCars->id,
            'brand' => 'Northline Motors',
            'year' => 2026,
            'fuel_type' => 'Petrol',
            'transmission' => 'Automatic',
            'is_available' => 1,
        ]);
        $this->assertCount(2, $vehicle->image_paths);
        $this->assertTrue(Storage::disk('public')->exists($vehicle->image_paths[0]));
        $this->assertTrue(Storage::disk('public')->exists($vehicle->image_paths[1]));
        $oldPaths = $vehicle->image_paths;

        $this->put(route('admin.vehicles.update', $vehicle), [
            'category_id' => $luxuryCars->id,
            'name' => 'Ceremony Sedan',
            'brand' => 'Northline Motors',
            'model' => 'Classic 2027',
            'year' => 2027,
            'description' => 'Updated luxury vehicle details.',
            'fuel_type' => 'Hybrid',
            'transmission' => 'Automatic',
            'seats' => 5,
            'features' => 'Leather seats, Sunroof',
            'daily_rate' => 72000,
            'is_available' => '1',
            'replace_images' => '1',
            'images' => [
                UploadedFile::fake()->image('ceremony-new.jpg', 1200, 800),
            ],
        ])->assertRedirect(route('admin.vehicles.index'));

        $vehicle->refresh();
        $this->assertSame('Luxury Cars', $vehicle->category);
        $this->assertSame(72000, $vehicle->daily_rate);
        $this->assertCount(1, $vehicle->image_paths);
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Classic 2027')
            ->assertSee('Rs. 72,000');
        $this->assertFalse(Storage::disk('public')->exists($oldPaths[0]));
        $this->assertFalse(Storage::disk('public')->exists($oldPaths[1]));
        $this->assertTrue(Storage::disk('public')->exists($vehicle->image_paths[0]));

        $this->delete(route('admin.vehicles.destroy', $vehicle))
            ->assertRedirect(route('admin.vehicles.index'));

        $this->assertDatabaseMissing('vehicles', ['id' => $vehicle->id]);
        $this->assertFalse(Storage::disk('public')->exists($vehicle->image_paths[0]));
    }

    public function test_admin_cannot_upload_a_non_image_file(): void
    {
        Storage::fake('public');
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->post(route('admin.vehicles.store'), [
            'category_id' => Category::query()->where('name', 'Cars')->firstOrFail()->id,
            'name' => 'Unsafe upload',
            'model' => 'Test',
            'description' => 'This should not be stored.',
            'seats' => 4,
            'daily_rate' => 20000,
            'images' => [UploadedFile::fake()->create('payload.php', 20, 'application/x-php')],
        ])->assertSessionHasErrors('images.0');

        $this->assertDatabaseCount('vehicles', 0);
    }
}
