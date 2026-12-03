<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Vehicle;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'vehicles' => Vehicle::query()
                ->with('categoryRecord')
                ->orderBy('category')
                ->orderBy('name')
                ->orderBy('id')
                ->get(),
            'vehicleCategories' => Category::query()
                ->with(['vehicles' => fn ($query) => $query->orderBy('name')])
                ->orderBy('name')
                ->get(),
        ]);
    }
}
