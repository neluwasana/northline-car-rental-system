<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->string('category', 40)->index();
            $table->string('name', 120);
            $table->string('model', 120);
            $table->text('description');
            $table->unsignedTinyInteger('seats');
            $table->unsignedInteger('daily_rate');
            $table->json('image_paths');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
