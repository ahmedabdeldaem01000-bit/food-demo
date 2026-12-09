<?php

declare(strict_types=1);

namespace App\Data\Payments;

use InvalidArgumentException;

final readonly class GatewayOrderEvent
{
    public const APPROVED = 'approved';
    public const DENIED = 'denied';
    public const REVERSED = 'reversed';

    public function __construct(
        public string $providerOrderId,
        public string $type,
    ) {
        if (trim($providerOrderId) === '') {
            throw new InvalidArgumentException('A provider order reference is required.');
        }

        if (! in_array($type, [self::APPROVED, self::DENIED, self::REVERSED], true)) {
            throw new InvalidArgumentException('Unsupported gateway order event type.');
        }
    }
}
