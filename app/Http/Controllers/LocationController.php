<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderTrackingLocation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

final class LocationController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'orderId' => [
                'required',
                'integer',
                Rule::exists('orders', 'id')->where(
                    fn ($query) => $query->where('user_id', $request->user()->getKey())
                ),
            ],
        ]);

        $orderId = (int) $validated['orderId'];

        return view('web.location-tracker', compact('orderId'));
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'room_id' => ['required', 'integer'],
        ]);

        $order = $this->ownedOrder($request, (int) $validated['room_id']);

        $location = OrderTrackingLocation::query()->updateOrCreate(
            ['order_id' => $order->getKey()],
            [
                'user_id' => $request->user()->getKey(),
                'latitude' => (float) $validated['latitude'],
                'longitude' => (float) $validated['longitude'],
            ],
        );

        return response()->json([
            'success' => true,
            'updated_at' => $location->updated_at?->toISOString(),
        ]);
    }

    public function poll(Request $request, int $orderId): JsonResponse
    {
        $order = $this->ownedOrder($request, $orderId);

        $location = $order->trackingLocation()
            ->where('updated_at', '>=', now()->subMinutes(5))
            ->first();

        return response()->json([
            'locations' => $location ? [[
                'user_id' => (string) $location->user_id,
                'latitude' => (float) $location->latitude,
                'longitude' => (float) $location->longitude,
                'updated_at' => $location->updated_at?->toISOString(),
            ]] : [],
        ]);
    }

    private function ownedOrder(Request $request, int $orderId): Order
    {
        return Order::query()
            ->whereKey($orderId)
            ->where('user_id', $request->user()->getKey())
            ->firstOrFail();
    }
}
