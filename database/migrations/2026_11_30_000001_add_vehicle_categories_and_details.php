<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
            $table->timestamps();
        });

        $timestamp = now();
        $defaultCategories = ['Cars', 'Vans', 'Motorcycles', 'SUVs', 'Buses', 'Luxury Cars', 'Wedding Cars'];

        foreach ($defaultCategories as $name) {
            DB::table('categories')->insertOrIgnore([
                'name' => $name,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }

        // Keep category labels already used by existing vehicles, including custom values.
        foreach (DB::table('vehicles')->whereNotNull('category')->distinct()->pluck('category') as $legacyName) {
            $name = trim((string) $legacyName);

            if ($name !== '') {
                DB::table('categories')->insertOrIgnore([
                    'name' => $name,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);
            }
        }

        Schema::table('vehicles', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('brand', 80)->nullable();
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('fuel_type', 60)->nullable();
            $table->string('transmission', 60)->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_available')->default(true);
        });

        foreach (DB::table('vehicles')->whereNotNull('category')->distinct()->pluck('category') as $legacyName) {
            $categoryId = DB::table('categories')->where('name', trim((string) $legacyName))->value('id');

            if ($categoryId !== null) {
                DB::table('vehicles')->where('category', $legacyName)->update(['category_id' => $categoryId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->dropColumn([
                'brand',
                'year',
                'fuel_type',
                'transmission',
                'features',
                'is_available',
            ]);
        });

        Schema::dropIfExists('categories');
    }
};
