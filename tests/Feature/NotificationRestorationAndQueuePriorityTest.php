<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Jobs\DispatchDiscountActivationNotifications;
use App\Jobs\SendDiscountActivationEmail;
use App\Mail\OtpMail;
use App\Models\Notification;
use App\Models\Order;
use App\Models\User;
use App\Notifications\GlobalNotificationMail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class NotificationRestorationAndQueuePriorityTest extends TestCase
{
    use RefreshDatabase;

    public function test_otp_mail_uses_a_dedicated_high_priority_queue(): void
    {
        $mail = new OtpMail('1234');

        $this->assertSame('otp', $mail->queue);
    }

    public function test_non_otp_notification_work_uses_the_notifications_queue(): void
    {
        $mail = new GlobalNotificationMail('Test', 'A notification body.');
        $details = [
            'name' => 'Offer',
            'code' => 'SAVE10',
            'description' => null,
            'type' => 'percentage',
            'value' => 10,
            'starts_at' => null,
            'ends_at' => null,
            'url' => '/profile',
        ];

        $fanOut = new DispatchDiscountActivationNotifications(1, 'activation-token', $details);
        $email = new SendDiscountActivationEmail(1, 1, $details);

        $this->assertSame('notifications', $mail->queue);
        $this->assertSame('notifications', $fanOut->queue);
        $this->assertSame('notifications', $email->queue);
    }

    public function test_development_script_runs_otp_and_non_otp_workers_separately(): void
    {
        $composer = json_decode((string) file_get_contents(base_path('composer.json')), true, flags: JSON_THROW_ON_ERROR);
        $script = implode(' ', $composer['scripts']['dev']);

        $this->assertStringContainsString('queue:work --queue=otp ', $script);
        $this->assertStringContainsString('queue:work --queue=notifications,default ', $script);
    }

    public function test_order_creation_and_status_changes_are_stored_in_the_custom_notifications_table(): void
    {
        $user = User::factory()->create();

        $order = Order::query()->create([
            'user_id' => $user->getKey(),
            'amount' => 125,
            'currency' => 'EGP',
            'status' => 'pending',
        ]);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => (string) $user->getKey(),
            'notifiable_type' => $user->getMorphClass(),
            'type' => 'order',
            'title' => 'Order placed',
        ]);

        $order->update(['status' => 'completed']);

        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => (string) $user->getKey(),
            'notifiable_type' => $user->getMorphClass(),
            'type' => 'order_status',
            'title' => 'Order status updated',
        ]);
    }

    public function test_unread_count_and_notification_link_are_inside_the_hamburger_menu(): void
    {
        $user = User::factory()->create();
        $this->createNotification($user, 'A private update.');

        $this->actingAs($user)
            ->get(route('home.index'))
            ->assertOk()
            ->assertSee('<nav id="mobile-menu"', false)
            ->assertSee('href="' . route('notification.index') . '"', false)
            ->assertSee('aria-label="Notifications, 1 unread"', false)
            ->assertSee('1</span>', false);
    }

    public function test_web_notification_center_only_returns_the_current_users_rows(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->createNotification($owner, 'Only mine.');
        $this->createNotification($other, 'Not mine.');

        $this->actingAs($owner)
            ->get(route('notification.index'))
            ->assertOk()
            ->assertSee('Only mine.')
            ->assertDontSee('Not mine.');
    }

    public function test_api_notifications_use_the_custom_store_and_are_user_scoped(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $this->createNotification($owner, 'Visible through API.');
        $this->createNotification($other, 'Must remain private.');

        $this->actingAs($owner, 'sanctum')
            ->getJson('/api/notifications')
            ->assertOk()
            ->assertJsonPath('meta.total', 1)
            ->assertJsonFragment(['body' => 'Visible through API.'])
            ->assertJsonMissing(['body' => 'Must remain private.']);
    }

    private function createNotification(User $user, string $body): Notification
    {
        return Notification::query()->create([
            'title' => 'Account update',
            'body' => $body,
            'type' => 'general',
            'image' => '',
            'product_id' => '',
            'notifiable_id' => (string) $user->getKey(),
            'notifiable_type' => $user->getMorphClass(),
            'description' => '',
        ]);
    }
}
