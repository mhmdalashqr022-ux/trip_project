<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Trip;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule as ValidationRule;

class TripController extends Controller
{

    public function updateStatus(Request $request, $tripId)  // تحديث حالة الرحلة من قبل الموظف او السائق
    
        {
            $request->validate([
                'status' => ['required', Rule::in(['not_started', 'active', 'completed', 'cancelled', 'delayed'])],
            ]);

            $user = $request->user();
            $trip = Trip::findOrFail($tripId);
            $newStatus = $request->status;

            // تحقق من صلاحيات تغيير الحالة حسب الدور
            if ($user->role === 'employee') {
                // الموظف يمكنه تغيير هذه الحالات فقط
                $allowedStatuses = ['not_started', 'active', 'cancelled'];
            } elseif ($user->role === 'driver') {
                // السائق يمكنه تغيير هذه الحالات فقط
                $allowedStatuses = ['completed', 'delayed', 'cancelled'];
            } else {
                return response()->json(['message' => 'غير مصرح لك بتحديث حالة الرحلة'], 403);
            }

            if (!in_array($newStatus, $allowedStatuses)) {
                return response()->json(['message' => 'غير مسموح لك بتعيين هذه الحالة'], 403);
            }

            // تحديث الحالة
            $trip->status = $newStatus;
            $trip->status_updated_at = now();
            $trip->save();

            return response()->json(['message' => 'تم تحديث حالة الرحلة بنجاح', 'trip' => $trip]);
        }

    public function search(Request $request)
    {
        $request->validate([
            'departure_city' => 'required|string',
            'destination_city' => 'required|string',
            'date' => 'required|date',
        ]);

        $trips = Trip::with(['driver.user', 'vehicle'])
            ->where('departure_city', $request->departure_city)
            ->where('destination_city', $request->destination_city)
            ->whereDate('departure_time', $request->date)
            ->whereIn('status', ['not_started', 'active'])
            ->get()
            ->map(function ($trip) {
                return [

                    'departure_city' => $trip->departure_city,
                    'destination_city' => $trip->destination_city,
                    'departure_time' => $trip->departure_time,
                    'price' => $trip->price,
                    'discounted_price' => $trip->discounted_price,
                    'vehicle' => [
                        'type' => $trip->vehicle->type ?? null,
                        'seat_count' => $trip->vehicle->seat_count ?? null,
                    ],
                    'driver' => [
                        'name' => optional($trip->driver->user)->first_name . ' ' . optional($trip->driver->user)->last_name,
                    ],
                    'available_seats' => $trip->availableSeats(),
                ];
            });

        return response()->json([
            'message' => $trips->isEmpty() ? 'لا توجد رحلات مطابقة' : 'رحلات متاحة',
            'data' => $trips,
        ]);
    }

    public function availableSeats($tripId)
    {
        $trip = Trip::with('vehicle.seats')->findOrFail($tripId);

        $bookedSeatIds = Booking::where('trip_id', $tripId)->pluck('vehicle_seat_id')->toArray();

        $availableSeats = $trip->vehicle->seats->filter(function ($seat) use ($bookedSeatIds) {
            return !in_array($seat->id, $bookedSeatIds);
        });

        return response()->json($availableSeats->values());
    }




    // Route: GET /api/driver/trips
     public function driverTrips(Request $request)
{
    $user = auth()->user(); // المستخدم الحالي المسجل دخوله

    // تحقق أن الدور هو سائق
    if ($user->role !== 'driver') {
        return response()->json(['message' => 'Unauthorized'], 403);
    }

    // جلب السائق المرتبط بهذا المستخدم
    $driver = \App\Models\Driver::where('user_id', $user->id)->first();

    if (!$driver) {
        return response()->json(['message' => 'Driver not found'], 404);
    }

    // جلب الرحلات المرتبطة بالسائق مع بيانات المركبة
    $trips = $driver->trips()->with('vehicle')->get();

    // تنسيق البيانات لتعرض فقط ما يهم السائق
    $formattedTrips = $trips->map(function ($trip) {
        return [
            'trip_id' => $trip->id,
            'from' => $trip->departure_city,
            'to' => $trip->destination_city,
            'stops' => $trip->stops,
            'departure_time' => $trip->departure_time,
            'status' => $trip->status,
            'vehicle' => [
                'type' => $trip->vehicle->type,
                'plate_number' => $trip->vehicle->plate_number,
                'seat_count' => $trip->vehicle->seat_count,
            ],
        ];
    });
    return response()->json([
        'message' => 'Driver trips retrieved successfully',
        'data' => $formattedTrips,
    ]);



}
}
