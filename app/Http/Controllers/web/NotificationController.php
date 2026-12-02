<?php

declare(strict_types=1);

namespace App\Http\Controllers\web;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\NotificationRead;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return redirect()->route('login.show');
        }

        $notifications = $this->notificationsFor($user)
            ->latest()
            ->paginate(10);

        $readIds = NotificationRead::query()
            ->where('user_id', $user->getKey())
            ->whereNotNull('read_at')
            ->pluck('notification_id')
            ->map(fn ($id): string => (string) $id)
            ->all();

        return view('web.profile.notification', compact('notifications', 'readIds'));
    }

    public function markAsRead(string $id): RedirectResponse
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return redirect()->route('login.show');
        }

        $notification = $this->notificationsFor($user)
            ->whereKey($id)
            ->firstOrFail();

        NotificationRead::query()->updateOrCreate(
            [
                'user_id' => $user->getKey(),
                'notification_id' => $notification->getKey(),
            ],
            ['read_at' => now()]
        );

        return back();
    }

    public function markAllAsRead(): RedirectResponse
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return redirect()->route('login.show');
        }

        $now = now();
        $notificationIds = $this->notificationsFor($user)->pluck('id');

        if ($notificationIds->isNotEmpty()) {
            $rows = $notificationIds->map(fn ($id): array => [
                'user_id' => $user->getKey(),
                'notification_id' => $id,
                'read_at' => $now,
            ])->all();

            NotificationRead::query()->upsert(
                $rows,
                ['user_id', 'notification_id'],
                ['read_at']
            );
        }

        return back()->with('success', 'All notifications marked as read.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return redirect()->route('login.show');
        }

        $notification = $this->notificationsFor($user)
            ->whereKey($id)
            ->firstOrFail();

        DB::transaction(function () use ($user, $notification): void {
            NotificationRead::query()
                ->where('user_id', $user->getKey())
                ->where('notification_id', $notification->getKey())
                ->delete();

            $notification->delete();
        });

        return back()->with('success', 'Notification deleted successfully.');
    }

    public function destroyAll(): RedirectResponse
    {
        $user = auth()->user();

        if (! $user instanceof User) {
            return redirect()->route('login.show');
        }

        DB::transaction(function () use ($user): void {
            $notificationIds = $this->notificationsFor($user)->pluck('id');

            if ($notificationIds->isEmpty()) {
                return;
            }

            NotificationRead::query()
                ->where('user_id', $user->getKey())
                ->whereIn('notification_id', $notificationIds)
                ->delete();

            $this->notificationsFor($user)
                ->whereIn('id', $notificationIds)
                ->delete();
        });

        return redirect()
            ->route('notification.index')
            ->with('success', 'All notifications deleted successfully.');
    }

    /**
     * @return Builder<Notification>
     */
    private function notificationsFor(User $user): Builder
    {
        return Notification::query()
            ->where('notifiable_id', (string) $user->getKey())
            ->where(function (Builder $query) use ($user): void {
                $query->where('notifiable_type', $user->getMorphClass())
                    ->orWhereNull('notifiable_type');
            });
    }
}
