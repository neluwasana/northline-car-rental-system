@extends('admin.layout')

@section('title', 'Manage vehicles')

@section('content')
    <div class="admin-title-row">
        <div>
            <p class="eyebrow">PUBLIC FLEET CONTENT</p>
            <h1>Manage vehicles</h1>
            <p class="admin-muted">Changes are published automatically on the public fleet section.</p>
        </div>
        <a class="btn btn-dark" href="{{ route('admin.vehicles.create') }}">Add a vehicle <span aria-hidden="true">+</span></a>
    </div>

    @if ($vehicles->isEmpty())
        <div class="admin-empty">No vehicles yet. Add one to show it on the website.</div>
    @else
        <div class="admin-table-wrap">
            <table class="table admin-table align-middle">
                <thead>
                    <tr><th scope="col">Vehicle</th><th scope="col">Category</th><th scope="col">Seats</th><th scope="col">Rate / day</th><th scope="col"><span class="visually-hidden">Actions</span></th></tr>
                </thead>
                <tbody>
                    @foreach ($vehicles as $vehicle)
                        <tr>
                            <td>
                                <div class="admin-vehicle">
                                    @if (!empty($vehicle->image_paths))
                                        <img src="{{ $vehicle->imageUrl($vehicle->image_paths[0]) }}" alt="" loading="lazy">
                                    @else
                                        <span class="admin-thumbnail-empty">—</span>
                                    @endif
                                    <span><strong>{{ $vehicle->name }}</strong><small>{{ collect([$vehicle->brand, $vehicle->model, $vehicle->year])->filter()->join(' · ') }}</small></span>
                                </div>
                            </td>
                            <td>{{ $vehicle->categoryRecord?->name ?? $vehicle->category }}</td>
                            <td>{{ $vehicle->seats }}</td>
                            <td>Rs. {{ number_format($vehicle->daily_rate) }}</td>
                            <td>
                                <div class="admin-row-actions">
                                    <span class="badge {{ $vehicle->is_available ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $vehicle->is_available ? 'Available' : 'Unavailable' }}</span>
                                    <a class="btn btn-outline-dark btn-sm" href="{{ route('admin.vehicles.edit', $vehicle) }}">Edit</a>
                                    <form action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" onsubmit="return confirm('Delete this vehicle and its uploaded photos?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" type="submit">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $vehicles->onEachSide(1)->links('pagination::bootstrap-5') }}
    @endif
@endsection
