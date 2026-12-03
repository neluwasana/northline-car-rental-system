<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class VehicleController extends Controller
{
    private const MAX_IMAGES = 8;

    public function index(): View
    {
        return view('admin.vehicles.index', [
            'vehicles' => Vehicle::query()
                ->with('categoryRecord')
                ->orderBy('category')
                ->orderBy('name')
                ->orderBy('id')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('admin.vehicles.form', [
            'vehicle' => null,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $imagePaths = $this->storeImages($request->file('images', []));

        Vehicle::create([
            ...$this->vehicleDetails($validated),
            'category' => Category::query()->findOrFail($validated['category_id'])->name,
            'is_available' => $request->boolean('is_available'),
            'image_paths' => $imagePaths,
        ]);

        return to_route('admin.vehicles.index')->with('success', 'Vehicle added to the fleet.');
    }

    public function edit(Vehicle $vehicle): View
    {
        return view('admin.vehicles.form', [
            'vehicle' => $vehicle,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $validated = $request->validate($this->rules($vehicle));
        $oldPaths = $vehicle->image_paths ?? [];
        $removePaths = array_values(array_intersect($validated['remove_images'] ?? [], $oldPaths));
        $pathsToKeep = $request->boolean('replace_images')
            ? []
            : array_values(array_diff($oldPaths, $removePaths));
        $uploads = $request->file('images', []);

        if (count($pathsToKeep) + count($uploads) > self::MAX_IMAGES) {
            throw ValidationException::withMessages([
                'images' => 'A vehicle can have no more than '.self::MAX_IMAGES.' photos.',
            ]);
        }

        $newPaths = $this->storeImages($uploads);
        $vehicle->update([
            ...$this->vehicleDetails($validated),
            'category' => Category::query()->findOrFail($validated['category_id'])->name,
            'is_available' => $request->boolean('is_available'),
            'image_paths' => [...$pathsToKeep, ...$newPaths],
        ]);

        $this->deleteStoredImages([...$removePaths, ...($request->boolean('replace_images') ? $oldPaths : [])]);

        return to_route('admin.vehicles.index')->with('success', 'Vehicle details updated.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $imagePaths = $vehicle->image_paths ?? [];
        $vehicle->delete();
        $this->deleteStoredImages($imagePaths);

        return to_route('admin.vehicles.index')->with('success', 'Vehicle removed from the fleet.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(?Vehicle $vehicle = null): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'brand' => ['nullable', 'string', 'max:80'],
            'model' => ['required', 'string', 'max:120'],
            'year' => ['nullable', 'integer', 'min:1886', 'max:'.(date('Y') + 1)],
            'description' => ['required', 'string', 'max:2000'],
            'fuel_type' => ['nullable', 'string', 'max:60'],
            'transmission' => ['nullable', 'string', 'max:60'],
            'seats' => ['required', 'integer', 'min:1', 'max:99'],
            'features' => ['nullable', 'string', 'max:2000'],
            'daily_rate' => ['required', 'integer', 'min:0', 'max:100000000'],
            'is_available' => ['sometimes', 'boolean'],
            'images' => [$vehicle === null ? 'required' : 'nullable', 'array', 'min:'.($vehicle === null ? 1 : 0), 'max:'.self::MAX_IMAGES],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120', 'dimensions:min_width=640,min_height=400,max_width=6000,max_height=6000'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['string', Rule::in($vehicle?->image_paths ?? [])],
            'replace_images' => ['sometimes', 'boolean'],
        ];
    }

    /**
     * @param  array<int, UploadedFile>  $images
     * @return array<int, string>
     */
    private function storeImages(array $images): array
    {
        $paths = [];

        foreach ($images as $image) {
            $path = $image->store('vehicles', 'public');

            if ($path === false) {
                throw new RuntimeException('A vehicle photo could not be saved.');
            }

            $paths[] = $path;
        }

        return $paths;
    }

    /**
     * @param  array<int, string>  $paths
     */
    private function deleteStoredImages(array $paths): void
    {
        $localPaths = array_values(array_filter(
            $paths,
            fn (string $path): bool => ! Str::startsWith($path, ['http://', 'https://']),
        ));

        if ($localPaths !== [] && ! Storage::disk('public')->delete($localPaths)) {
            throw new RuntimeException('One or more vehicle photos could not be deleted.');
        }
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function vehicleDetails(array $validated): array
    {
        $details = Arr::only($validated, [
            'category_id',
            'name',
            'brand',
            'model',
            'year',
            'description',
            'fuel_type',
            'transmission',
            'seats',
            'features',
            'daily_rate',
        ]);

        $details['features'] = collect(preg_split('/[,\r\n]+/', $validated['features'] ?? ''))
            ->map(fn (string $feature) => trim($feature))
            ->filter()
            ->unique()
            ->values()
            ->all();

        return $details;
    }
}
