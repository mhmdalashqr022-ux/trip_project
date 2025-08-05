<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feed_back;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripRatingController extends Controller
{
    // app/Http/Controllers/Api/TripRatingController.php

    public function store(Request $request)
    {
        $request->validate([
            'trip_id'     => 'required|exists:trips,id',
            'rating'      => 'required|integer|min:1|max:5',
            'comment'     => 'nullable|string',
        ]);

        // بافتراض إنك مأمن API عن طريق توكن
        $travelerId = auth()->user()->id;

    // ممكن تمنع التقييم إلا إذا الرحلة منتهية:
        $trip = Trip::find($request->trip_id);

        if (!$trip || $trip->status !== 'completed') {
            return response()->json([
                'message' => 'لا يمكن تقييم الرحلة إلا بعد انتهائها'
            ], 422);
        }

        $rating = Feed_back::create([
            'traveler_id' => $travelerId,
            'trip_id'     => $request->trip_id,
            'rating'      => $request->rating,
            'comment'     => $request->comment,
        ]);

        return response()->json([
            'message' => 'تم إرسال التقييم بنجاح',
            'data'    => $rating
        ], 201);
    }
}


