<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name', 120);
            $table->string('email');
            $table->string('phone', 40);
            $table->string('vehicle_type', 40);
            $table->string('pickup_location', 180);
            $table->string('return_location', 180);
            $table->dateTime('pickup_at');
            $table->dateTime('return_at');
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
