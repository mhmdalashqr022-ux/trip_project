<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Trip;
use App\Models\Vehicle_Seat;

class BookingController extends Controller
{
    //
      public function store(Request $request)
    {
        $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'vehicle_seat_id' => 'required|exists:vehicle_seats,id',
        ]);

        $user = $request->user();

        // التحقق من أن المستخدم مسافر
        if (!$user->traveler) {
            return response()->json(['message' => 'غير مسموح إلا للمسافرين بالحجز'], 403);
        }

        // التأكد أن الرحلة موجودة وفعالة
        $trip = Trip::findOrFail($request->trip_id);
        if ($trip->status !== 'active') {
            return response()->json(['message' => 'هذه الرحلة غير متاحة للحجز'], 400);
        }

        // التحقق أن المقعد تابع لمركبة الرحلة
        $seatExists =Vehicle_Seat::where('id', $request->vehicle_seat_id)
            ->where('vehicle_id', $trip->vehicle_id)
            ->exists();

        if (! $seatExists) {
            return response()->json(['message' => 'المقعد غير موجود في مركبة هذه الرحلة'], 400);
        }

        // التحقق أن المقعد غير محجوز مسبقًا في هذه الرحلة
        $exists = Booking::where('trip_id', $request->trip_id)
            ->whereNotIn('status', ['cancelled'])  // استثناء الحجوزات الملغاة
            ->where('vehicle_seat_id', $request->vehicle_seat_id)
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'المقعد محجوز بالفعل'], 409);
        }

        // إنشاء الحجز
        $booking = Booking::create([
            'trip_id' => $request->trip_id,
            'vehicle_seat_id' => $request->vehicle_seat_id,
            'traveler_id' => $user->traveler->id,
            'status' => 'pending',
        ]);

        return response()->json([
            'message' => 'تم إنشاء الحجز بنجاح',
            'booking' => $booking
        ], 201);
    }


    public function index()
{
    $bookings = Booking::with(['trip', 'traveler', 'Seat.vehicle'])->get();

    return response()->json([
        'message' => 'قائمة الحجوزات',
        'data' => $bookings
    ]);
}
}
