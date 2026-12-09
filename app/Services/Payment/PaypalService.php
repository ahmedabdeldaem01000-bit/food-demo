<?php

declare(strict_types=1);

namespace App\Services\Payment;

use Srmklive\PayPal\Services\PayPal as PayPalClient;

/**
 * @deprecated Use PaymentService. Kept temporarily for integrations that still resolve the old class.
 */
class PaypalService extends PaymentService
{
    public function __construct(
        ?PayPalClient $paypal = null,
        ?CheckoutPricingService $pricing = null,
    ) {
        parent::__construct(
            new PayPalGateway($paypal),
            $pricing ?? app(CheckoutPricingService::class),
        );
    }
}
