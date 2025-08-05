<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Traveler;
use App\Models\Driver;
use App\Models\Employee;

class AuthController extends Controller
{

    /**
     * تسجيل الدخول (مشترك للمسافر والسائق)
     */


    public function login(Request $request)
    {
        // تحقق من صحة البيانات
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // جلب المستخدم
        $user = User::where('email', $request->email)->first();

        // تحقق من وجود المستخدم وصحة كلمة المرور
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'بيانات الدخول غير صحيحة'
            ], 401);
        }

        // إنشاء توكن جديد
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'first_name' => $user->first_name,
                'email' => $user->email,
                'role' => $user->role,
            ],
        ]);
    }


    /**
     * تسجيل مستخدم جديد (المسافر فقط)
     */
    public function register(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|string|min:6|confirmed',
            'gender'     => 'required|in:male,female',
        ]);

        $user = User::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password),
            'role'       => 'traveler', // يتم تعيينه تلقائياً
        ]);

        Traveler::create([
            'user_id' => $user->id,
            'gender'  => $request->gender,
        ]);

        $token = $user->createToken('flutter-app')->plainTextToken;

        return response()->json([
            'user'  => $user,
            'token' => $token,
            'type'  => 'traveler'
        ], 201);
    }

    /**
     * تسجيل الخروج
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'تم تسجيل الخروج بنجاح']);
    }


    // تسجيل الخروج

}

