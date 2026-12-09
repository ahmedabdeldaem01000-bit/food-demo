<?php

declare(strict_types=1);

namespace App\Data\Payments;

final readonly class GatewayCheckout
{
    public function __construct(
        public string $providerOrderId,
        public string $approvalUrl,
        public string $amount,
        public string $currency,
    ) {}
}
