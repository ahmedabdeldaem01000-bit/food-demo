<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use RuntimeException;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    public function definition(): array
    {
        $userId = User::query()->inRandomOrder()->value('id');

        if ($userId === null) {
            throw new RuntimeException(
                'Cannot create an order because no users exist. Run UsersSeeder first.'
            );
        }

        return [
            'user_id' => $userId,
            'amount' => fake()->numberBetween(1, 5),
            'currency' => 'USD',
            'status' => fake()->randomElement([
                'pending',
                'completed',
                'canceled',
            ]),
            'stripe_session_id' => fake()->uuid(),
        ];
    }
}
