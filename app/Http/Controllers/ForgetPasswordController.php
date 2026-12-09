<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

final class ForgetPasswordController extends Controller
{
    public function __construct(private readonly AuthService $authService) {}

    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $this->authService->sendOtpPassword($validated);

        return response()->json([
            'message' => 'If an account exists for that email, a reset code has been sent.',
        ]);
    }

    public function verifyResetOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'code' => ['required', 'array', 'size:4'],
            'code.*' => ['required', 'string', 'digits:1'],
        ]);

        $user = $this->authService->verifyOtpPassword(
            $validated['code'],
            $validated['email'],
        );

        return response()->json([
            'message' => 'The reset code has been verified.',
            'status' => true,
            'reset_token' => $this->createResetToken((int) $user->getKey()),
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $cacheKey = 'password-reset:' . hash('sha256', $validated['token']);
        $userId = Cache::pull($cacheKey);

        if (! is_numeric($userId)) {
            return response()->json([
                'success' => false,
                'message' => 'The reset token is invalid or has expired.',
            ], 422);
        }

        $user = User::query()->findOrFail((int) $userId);
        $user->forceFill([
            'password' => $validated['password'],
            'remember_token' => Str::random(60),
        ])->save();
        $user->tokens()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully.',
        ]);
    }

    private function createResetToken(int $userId): string
    {
        $token = Str::random(64);

        Cache::put(
            'password-reset:' . hash('sha256', $token),
            $userId,
            now()->addMinutes(10),
        );

        return $token;
    }
}
