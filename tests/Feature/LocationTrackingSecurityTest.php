<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderTrackingLocation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class LocationTrackingSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_cannot_save_a_location_for_another_users_order(): void
    {
        $attacker = User::factory()->create();
        $owner = User::factory()->create();
        $order = $this->createOrder($owner);

        $this->actingAs($attacker)
            ->postJson(route('location.update'), [
                'latitude' => 30.0444,
                'longitude' => 31.2357,
                'room_id' => $order->getKey(),
            ])
            ->assertNotFound();

        $this->assertDatabaseCount('order_tracking_locations', 0);
    }

    public function test_a_user_can_save_and_poll_their_latest_valid_order_location(): void
    {
        $user = User::factory()->create();
        $order = $this->createOrder($user);

        $this->actingAs($user)
            ->postJson(route('location.update'), [
                'latitude' => 30.0444,
                'longitude' => 31.2357,
                'room_id' => $order->getKey(),
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('order_tracking_locations', [
            'order_id' => $order->getKey(),
            'user_id' => $user->getKey(),
        ]);

        $savedLocation = OrderTrackingLocation::query()->where('order_id', $order->getKey())->firstOrFail();
        $this->assertEqualsWithDelta(30.0444, (float) $savedLocation->latitude, 0.000001);
        $this->assertEqualsWithDelta(31.2357, (float) $savedLocation->longitude, 0.000001);

        $this->actingAs($user)
            ->getJson(route('location.poll', ['orderId' => $order->getKey()]))
            ->assertOk()
            ->assertJsonPath('locations.0.user_id', (string) $user->getKey())
            ->assertJsonPath('locations.0.latitude', 30.0444)
            ->assertJsonPath('locations.0.longitude', 31.2357);
    }

    public function test_a_user_cannot_poll_another_users_order_location(): void
    {
        $attacker = User::factory()->create();
        $owner = User::factory()->create();
        $order = $this->createOrder($owner);

        $this->actingAs($attacker)
            ->getJson(route('location.poll', ['orderId' => $order->getKey()]))
            ->assertNotFound();
    }

    public function test_invalid_coordinates_are_rejected(): void
    {
        $user = User::factory()->create();
        $order = $this->createOrder($user);

        $this->actingAs($user)
            ->postJson(route('location.update'), [
                'latitude' => 120,
                'longitude' => 31.2357,
                'room_id' => $order->getKey(),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('latitude');
    }

    public function test_security_headers_are_added_to_http_responses(): void
    {
        $this->get(route('home'))
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    private function createOrder(User $user): Order
    {
        return Order::query()->create([
            'user_id' => $user->getKey(),
            'amount' => 100,
            'currency' => 'EGP',
            'status' => 'pending',
        ]);
    }
}
