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
        Schema::create('vehicle_seats', function (Blueprint $table) {
             $table->id(); // PK Id

            // Foreign Key
            $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade'); // Assuming a 'vehicles' table

            // Seat Details
            $table->string('seat_number');
            $table->boolean('is_selected')->default(false); // Default to false (not selected)

            $table->timestamps(); // This creates 'created_at' and 'updated_at' columns
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_seats');
    }
};
