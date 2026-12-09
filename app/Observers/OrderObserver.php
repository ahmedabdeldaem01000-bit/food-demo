<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Notification as UserNotification;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Kreait\Laravel\Firebase\Facades\Firebase;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification as FirebaseNotification;
use Throwable;

final class OrderObserver
{
    public function created(Order $order): void
    {
        $user = $order->user;
        if (! $user instanceof User) {
            return;
        }

        UserNotification::query()->create([
            'title' => 'Order placed',
            'body' => 'Your order #' . $order->getKey() . ' has been placed.',
            'type' => 'order',
            'image' => '',
            'product_id' => '',
            'notifiable_id' => (string) $user->getKey(),
            'notifiable_type' => $user->getMorphClass(),
            'description' => '',
        ]);

        $this->sendFirebaseNotification($user->fcm_token, 'Order Created', 'Your order has been placed!');
    }

    public function updated(Order $order): void
    {
        if (! $order->wasChanged('status')) {
            return;
        }

        $user = $order->user;
        if (! $user instanceof User) {
            return;
        }

        UserNotification::query()->create([
            'title' => 'Order status updated',
            'body' => 'The status of order #' . $order->getKey() . ' is now ' . str_replace(['_', '-'], ' ', $order->status) . '.',
            'type' => 'order_status',
            'image' => '',
            'product_id' => '',
            'notifiable_id' => (string) $user->getKey(),
            'notifiable_type' => $user->getMorphClass(),
            'description' => '',
        ]);

        if ($order->status === 'delivered') {
            $this->sendFirebaseNotification($user->fcm_token, 'Order Delivered', 'Your order has been delivered!');
        }
    }

    private function sendFirebaseNotification(?string $token, string $title, string $body): void
    {
        if (! $token) {
            return;
        }

        try {
            $message = CloudMessage::withTarget('token', $token)
                ->withNotification(FirebaseNotification::create($title, $body));
            Firebase::messaging()->send($message);
        } catch (Throwable $exception) {
            Log::warning('Firebase order notification could not be sent.', [
                'exception' => $exception::class,
            ]);
        }
    }
}
