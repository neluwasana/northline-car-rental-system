@extends('admin.layout')

@section('title', $vehicle ? 'Edit vehicle' : 'Add vehicle')

@section('content')
    <div class="admin-title-row">
        <div>
            <p class="eyebrow">FLEET DETAILS</p>
            <h1>{{ $vehicle ? 'Edit vehicle' : 'Add a vehicle' }}</h1>
            <p class="admin-muted">Vehicle details and photos appear on the public fleet section.</p>
        </div>
        <a class="btn btn-outline-dark" href="{{ route('admin.vehicles.index') }}">Back to fleet</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="admin-form-card" action="{{ $vehicle ? route('admin.vehicles.update', $vehicle) : route('admin.vehicles.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if ($vehicle)
            @method('PUT')
        @endif

        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="category">Category</label>
                <select id="category" name="category_id" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $vehicle?->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-field">
                <label for="name">Vehicle name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $vehicle?->name) }}" required maxlength="120">
            </div>
            <div class="admin-field">
                <label for="brand">Brand</label>
                <input id="brand" name="brand" type="text" value="{{ old('brand', $vehicle?->brand) }}" maxlength="80">
            </div>
            <div class="admin-field">
                <label for="model">Model</label>
                <input id="model" name="model" type="text" value="{{ old('model', $vehicle?->model) }}" required maxlength="120">
            </div>
            <div class="admin-field">
                <label for="year">Year</label>
                <input id="year" name="year" type="number" value="{{ old('year', $vehicle?->year) }}" min="1886" max="{{ date('Y') + 1 }}">
            </div>
            <div class="admin-field">
                <label for="seats">Seats</label>
                <input id="seats" name="seats" type="number" value="{{ old('seats', $vehicle?->seats) }}" required min="1" max="99">
            </div>
            <div class="admin-field">
                <label for="fuel_type">Fuel type</label>
                <input id="fuel_type" name="fuel_type" type="text" value="{{ old('fuel_type', $vehicle?->fuel_type) }}" maxlength="60" placeholder="e.g. Petrol, diesel, hybrid">
            </div>
            <div class="admin-field">
                <label for="transmission">Transmission</label>
                <input id="transmission" name="transmission" type="text" value="{{ old('transmission', $vehicle?->transmission) }}" maxlength="60" placeholder="e.g. Automatic or manual">
            </div>
            <div class="admin-field">
                <label for="daily_rate">Daily rate (Sri Lankan Rupees)</label>
                <div class="admin-rate-input"><span>Rs.</span><input id="daily_rate" name="daily_rate" type="number" value="{{ old('daily_rate', $vehicle?->daily_rate) }}" required min="0" max="100000000" step="1"></div>
            </div>
            <div class="admin-field admin-field-wide">
                <label for="features">Features</label>
                <textarea id="features" name="features" rows="2" maxlength="2000" placeholder="Separate features with commas">{{ old('features', implode(', ', $vehicle?->features ?? [])) }}</textarea>
                <small>For example: Air conditioning, Bluetooth, child seat.</small>
            </div>
            <div class="admin-field admin-field-wide">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" required maxlength="2000">{{ old('description', $vehicle?->description) }}</textarea>
            </div>
            <div class="admin-field admin-field-wide">
                <label class="admin-checkbox" for="is_available">
                    <input id="is_available" name="is_available" type="checkbox" value="1" @checked(old('is_available', $vehicle?->is_available ?? true))>
                    Available for public rental
                </label>
            </div>
        </div>

        @if ($vehicle && count($vehicle->image_paths ?? []) > 0)
            <fieldset class="admin-image-fieldset">
                <legend>Current photos</legend>
                <p class="admin-muted">Select photos to remove, or choose “Replace current photos” below.</p>
                <div class="admin-image-list">
                    @foreach ($vehicle->image_paths as $imagePath)
                        <label class="admin-image-item">
                            <img src="{{ $vehicle->imageUrl($imagePath) }}" alt="" loading="lazy">
                            <span><input type="checkbox" name="remove_images[]" value="{{ $imagePath }}"> Remove photo</span>
                        </label>
                    @endforeach
                </div>
                <label class="admin-checkbox">
                    <input type="checkbox" name="replace_images" value="1" @checked(old('replace_images'))>
                    Replace current photos with the new uploads below
                </label>
            </fieldset>
        @endif

        <div class="admin-field admin-upload-field">
            <label for="images">{{ $vehicle ? 'Add vehicle photos' : 'Vehicle photos' }}</label>
            <input id="images" name="images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple @required(!$vehicle)>
            <small>JPG, PNG or WebP; up to 5 MB each, at least 640 × 400 px. Maximum 8 photos per vehicle.</small>
        </div>

        <div class="admin-form-actions">
            <a class="btn btn-outline-dark" href="{{ route('admin.vehicles.index') }}">Cancel</a>
            <button class="btn btn-dark" type="submit">{{ $vehicle ? 'Save changes' : 'Add vehicle' }}</button>
        </div>
    </form>
@endsection
