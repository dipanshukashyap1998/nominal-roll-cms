<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nominal_roll', function (Blueprint $table) {
            $table->id();
            $table->string('name_of_satsang_place')->nullable();
            $table->string('area')->nullable();
            $table->string('jathedar_name')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('type_of_vehicle')->nullable();
            $table->string('vehicle_number')->nullable();
            $table->string('place_of_sewa')->nullable();
            $table->string('sewa_start_date')->nullable();
            $table->string('sewa_end_date')->nullable();
            $table->string('zone')->nullable();
            $table->string('others')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nominal_roll');
    }
};
