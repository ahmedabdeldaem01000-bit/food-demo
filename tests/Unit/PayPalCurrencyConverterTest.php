<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\Payment\PayPalCurrencyConverter;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class PayPalCurrencyConverterTest extends TestCase
{
    public function test_egp_amount_is_converted_using_the_configured_rate(): void
    {
        config([
            'paypal.currency' => 'USD',
            'paypal.egp_per_usd' => 50,
        ]);

        $result = app(PayPalCurrencyConverter::class)->convert(120.00, 'EGP');

        $this->assertSame(['amount' => '2.40', 'currency' => 'USD'], $result);
    }

    public function test_egp_conversion_requires_an_explicit_positive_rate(): void
    {
        config([
            'paypal.currency' => 'USD',
            'paypal.egp_per_usd' => null,
        ]);

        $this->expectException(ValidationException::class);

        app(PayPalCurrencyConverter::class)->convert(120.00, 'EGP');
    }

    public function test_same_store_and_gateway_currency_does_not_need_conversion(): void
    {
        config(['paypal.currency' => 'USD', 'paypal.egp_per_usd' => null]);

        $result = app(PayPalCurrencyConverter::class)->convert(12.5, 'USD');

        $this->assertSame(['amount' => '12.50', 'currency' => 'USD'], $result);
    }

    public function test_same_zero_decimal_paypal_currency_uses_zero_fraction_digits(): void
    {
        config(['paypal.currency' => 'JPY']);

        $result = app(PayPalCurrencyConverter::class)->convert(1250.00, 'JPY');

        $this->assertSame(['amount' => '1250', 'currency' => 'JPY'], $result);
    }

    public function test_unconfigured_currency_pair_is_rejected(): void
    {
        config(['paypal.currency' => 'EUR', 'paypal.egp_per_usd' => 50]);

        $this->expectException(ValidationException::class);

        app(PayPalCurrencyConverter::class)->convert(120.00, 'EGP');
    }
}
