<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\RegisterRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Models\User;
use App\Services\AuthService;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly AuthService $authService)
    {
    }


    public function logout(Request $request): JsonResponse
    {

        $user = Auth::user();
        if ($user) {
            $user->currentAccessToken()->delete();

        } else {
            return response()->json([
                'message' => 'User not authenticated'
            ], 401);
        }

        return response()->json([
            'message' => 'Logged out successfully'
        ]);
    }

    public function verifyOtp(VerifyOtpRequest $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'array', 'size:4'],
            'code.*' => ['required', 'string', 'digits:1'],
        ]);

        $user = $this->authService->verifyOtp($validated['code'], $validated['email']);


        $token = $user->createToken('auth_token')->plainTextToken;


        return response()->json([
            'success' => true,
            'message' => 'OTP verified. User registered successfully.',
            'user' => $user,
            'token' => $token // الموبايل هيحفظ التوكن ده ويبعته مع كل طلب بعدين
        ]);
    }





    public function sendOtp(RegisterRequest $request): JsonResponse
    {
        $this->authService->sendOtp($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Please check your email for the OTP code.',
        ], 202);
    }

    public function register(RegisterRequest $request): JsonResponse
    {
        return $this->sendOtp($request);
    }


    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string']
        ]);

        $user = User::query()->where('email', $request->input('email'))->first();


        if (!$user || !Hash::check($request->input('password'), $user['password'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'success' => true,
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
            'role' => $user->getRoleNames()->first(),
        ]);
    }


}
