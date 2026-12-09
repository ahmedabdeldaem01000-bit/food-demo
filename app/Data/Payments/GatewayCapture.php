<?php

declare(strict_types=1);

namespace App\Data\Payments;

/** A verified capture normalized from a gateway-specific response. */
final readonly class GatewayCapture
{
    /**
     * @param array<string, mixed> $payload Original provider response or webhook data.
     */
    public function __construct(
        public string $providerOrderId,
        public string $transactionId,
        public string $status,
        public string $amount,
        public string $currency,
        public ?string $merchantReference,
        public array $payload = [],
    ) {}
}
