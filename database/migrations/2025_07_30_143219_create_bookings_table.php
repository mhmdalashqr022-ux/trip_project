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
        Schema::create('bookings', function (Blueprint $table) {
           $table->id(); // PK Id

            // Foreign Keys
            $table->foreignId('traveler_id')->constrained('travelers')->onDelete('cascade');
            $table->foreignId('trip_id')->constrained('trips')->onDelete('cascade');
            $table->foreignId('vehicle_seat_id')->constrained('vehicle_seats')->onDelete('cascade');

            // Booking Details
            $table->dateTime('booking_time');


                //'pending': معلق / قيد الانتظار
                // 'confirmed': مؤكدة
                // 'cancelled': ملغاة
                // 'completed': مكتملة / منتهية
                // 'rescheduled': أعيد جدولتها / تم تغيير موعدها
            $table->enum('status', ['pending', 'confirmed', 'cancelled', 'completed', 'rescheduled'])->default('pending'); // Common booking statuses

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
