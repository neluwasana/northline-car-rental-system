<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->text('description')->nullable();
        });

        $descriptions = [
            'Buses' => 'Spacious, comfortable transportation for group trips, tours and special events.',
            'Cars' => 'Comfortable and reliable vehicles for everyday travel and easy city journeys.',
            'Luxury Cars' => 'Premium vehicles for stylish, refined and comfortable journeys.',
            'Motorcycles' => 'Convenient and affordable rides for getting around the city.',
            'SUVs' => 'Spacious and capable vehicles for family trips and longer journeys.',
            'Vans' => 'Comfortable group transport for tours, airport trips and family outings.',
            'Wedding Cars' => 'Elegant vehicles for celebrations and memorable special occasions.',
        ];

        foreach (DB::table('categories')->get(['id', 'name']) as $category) {
            DB::table('categories')->where('id', $category->id)->update([
                'description' => $descriptions[$category->name]
                    ?? 'Explore our '.strtolower($category->name).' vehicles for a comfortable journey.',
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('description');
        });
    }
};
