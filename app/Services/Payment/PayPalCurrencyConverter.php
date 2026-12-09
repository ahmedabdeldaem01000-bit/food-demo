<?php

declare(strict_types=1);

namespace App\Services\Payment;

use Illuminate\Validation\ValidationException;

final class PayPalCurrencyConverter
{
    /** @var list<string> */
    private const ZERO_DECIMAL_CURRENCIES = ['HUF', 'JPY', 'TWD'];

    /**
     * Convert the storefront amount to the currency configured for PayPal.
     * Rates are explicitly configured, never guessed or fetched implicitly.
     *
     * @return array{amount: string, currency: string}
     */
    public function convert(float $amount, string $storeCurrency): array
    {
        $storeCurrency = strtoupper($storeCurrency);
        $gatewayCurrency = strtoupper((string) config('paypal.currency', 'USD'));

        if ($storeCurrency === $gatewayCurrency) {
            $precision = in_array($gatewayCurrency, self::ZERO_DECIMAL_CURRENCIES, true) ? 0 : 2;

            return [
                'amount' => number_format($amount, $precision, '.', ''),
                'currency' => $gatewayCurrency,
            ];
        }

        if ($storeCurrency === 'EGP' && $gatewayCurrency === 'USD') {
            $egpPerUsd = config('paypal.egp_per_usd');

            if (! is_numeric($egpPerUsd) || (float) $egpPerUsd <= 0) {
                throw ValidationException::withMessages([
                    'payment' => 'PayPal checkout requires a valid PAYPAL_EGP_PER_USD exchange rate.',
                ]);
            }

            return [
                'amount' => number_format($amount / (float) $egpPerUsd, 2, '.', ''),
                'currency' => $gatewayCurrency,
            ];
        }

        throw ValidationException::withMessages([
            'payment' => sprintf(
                'No configured conversion is available from %s to PayPal %s.',
                $storeCurrency,
                $gatewayCurrency,
            ),
        ]);
    }
}
