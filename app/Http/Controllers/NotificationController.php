<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Notification as UserNotification;
use App\Models\NotificationRead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user, 401);

        $notifications = UserNotification::query()
            ->forUser($user)
            ->active()
            ->latest()
            ->paginate(20);

        $readIds = NotificationRead::query()
            ->where('user_id', $user->getKey())
            ->whereIn('notification_id', $notifications->getCollection()->modelKeys())
            ->whereNotNull('read_at')
            ->pluck('notification_id')
            ->map(fn ($id): int => (int) $id)
            ->all();

        $data = $notifications->getCollection()->map(fn (UserNotification $notification): array => [
            ...$notification->toArray(),
            'is_read' => in_array((int) $notification->getKey(), $readIds, true),
        ]);

        return response()->json([
            'status' => 'success',
            'data' => $data,
            'meta' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ],
        ]);
    }
}
