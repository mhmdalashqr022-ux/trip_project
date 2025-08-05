<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TripController;
use App\Http\Controllers\API\BookingController;
use App\Http\Controllers\Api\TripRatingController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
// Route::get('/test', function () {

//     return  response()->json([
//         'message' => 'API is working',
//         'status' => 'success'
//     ]);
// });



Route::post('/register', [AuthController::class, 'register']); // للمسافر فقط
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);


Route::middleware('auth:sanctum')->get('/trips', [TripController::class, 'search']);
Route::middleware('auth:sanctum')->get('/trips/{trip}/seats', [TripController::class, 'availableSeats']);
Route::middleware('auth:sanctum')->post('/bookings', [BookingController::class, 'store']);
Route::get('/showbookings', [BookingController::class, 'index']);



Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/driver/trips', [TripController::class, 'driverTrips']);


    Route::post('/trips/{tripId}/status', [TripController::class, 'updateStatus']); // تحديث حالة الرحلة من قبل الموظف او السائق
});


// routes/api.php
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/trip-ratings', [TripRatingController::class, 'store']);
});


