<?php

declare(strict_types=1);

namespace App\Contracts\Payments;

use App\Data\Payments\GatewayCapture;
use App\Data\Payments\GatewayOrderEvent;
use App\Data\Payments\GatewayCheckout;
use App\Models\Order;
use Illuminate\Http\Request;

/** Provider adapter contract. Business rules stay in PaymentService. */
interface PaymentGateway
{
    public function name(): string;

    public function createCheckout(
        Order $order,
        string $returnUrl,
        string $cancelUrl,
    ): GatewayCheckout;

    public function capture(string $providerOrderId): GatewayCapture;

    public function verifyWebhook(Request $request): bool;

    public function captureFromWebhook(Request $request): ?GatewayCapture;

    public function orderEventFromWebhook(Request $request): ?GatewayOrderEvent;
}
