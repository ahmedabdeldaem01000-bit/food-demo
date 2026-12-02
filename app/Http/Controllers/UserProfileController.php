<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\Orders\OrderHistoryService;
use App\Services\Profile\ProfileService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UserProfileController extends Controller
{
    public function __construct(
        private readonly ProfileService $profileService,
        private readonly OrderHistoryService $orderHistoryService,
    ) {}

    public function profilePage(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $request->user(),
        ]);
    }

    public function personalEdit(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $request->user()->getKey()],
            'phone' => ['required', 'string', 'max:30'],
            'birth_date' => ['required', 'date'],
            'address' => ['required', 'string', 'max:500'],
        ]);

        $user = $this->profileService->update($request->user(), $validated);

        return response()->json([
            'status' => 'success',
            'message' => 'User updated successfully',
            'data' => $user,
        ]);
    }

    public function userOrder(Request $request): JsonResponse
    {
        return response()->json([
            'status' => 'success',
            'data' => $this->orderHistoryService->forUser($request->user()),
        ]);
    }
}
