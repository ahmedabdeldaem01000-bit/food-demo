<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Discount;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use App\Services\Payment\PaypalService;
use App\Services\Payment\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Mockery;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Tests\TestCase;

class DiscountPaypalFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'storefront.currency' => 'EGP',
            'storefront.delivery_fee' => 30.00,
            'paypal.currency' => 'USD',
            'paypal.egp_per_usd' => 50.00,
            'paypal.order_expiration_minutes' => 720,
        ]);
    }

    public function test_api_quote_uses_database_product_price_and_validates_coupon(): void
    {
        $user = User::factory()->create();
        $product = $this->product(100);
        $this->discount(['code' => 'SAVE10', 'value' => 10]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/discounts/quote', [
                'product_id' => $product->id,
                'quantity' => 2,
                'discount_code' => 'save10',
            ])
            ->assertOk()
            ->assertExactJson([
                'status' => 'success',
                'discount_code' => 'SAVE10',
                'subtotal' => 200,
                'discount_amount' => 20,
                'total' => 180,
                'delivery_fee' => 30,
                'order_total' => 210,
                'currency' => 'EGP',
            ]);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/discounts/quote', [
                'product_id' => $product->id,
                'discount_code' => 'MISSING',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('discount_code');
    }

    public function test_api_paypal_creation_ignores_client_amount_and_returns_order_identifiers(): void
    {
        $user = User::factory()->create();
        $product = $this->product(125);
        $service = Mockery::mock(PaymentService::class);
        $service->shouldReceive('createPayment')
            ->once()
            ->with(
                $user->id,
                [['product_id' => $product->id, 'quantity' => 2]],
                'SAVE10',
                route('paypal.succes'),
                route('paypal.cance')
            )
            ->andReturn([
                'approval_url' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST',
                'paypal_order_id' => 'PAYPAL-ORDER',
                'order_id' => 42,
                'amount' => 255,
                'currency' => 'EGP',
                'gateway_amount' => 5.10,
                'gateway_currency' => 'USD',
                'discount_amount' => 25,
            ]);
        $this->app->instance(PaymentService::class, $service);

        $this->actingAs($user, 'sanctum')
            ->postJson('/api/paypal/create-payment', [
                'product_id' => $product->id,
                'quantity' => 2,
                'discount_code' => 'SAVE10',
                'amount' => 0.01,
            ])
            ->assertOk()
            ->assertExactJson([
                'status' => 'success',
                'approval_url' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST',
                'paypal_order_id' => 'PAYPAL-ORDER',
                'order_id' => 42,
                'amount' => 255,
                'currency' => 'EGP',
                'gateway_amount' => 5.10,
                'gateway_currency' => 'USD',
                'discount_amount' => 25,
            ]);
    }

    public function test_paypal_total_uses_server_prices_and_browser_cancel_keeps_provider_reservation(): void
    {
        $user = User::factory()->create();
        $product = $this->product(100.25);
        $discount = $this->discount([
            'code' => 'ONEUSE',
            'usage_limit' => 1,
            'value' => 20,
        ]);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->with(Mockery::on(function (array $payload): bool {
                $this->assertSame(
                    '2.20',
                    $payload['purchase_units'][0]['amount']['value']
                );

                return true;
            }))
            ->andReturn([
                'id' => 'PAYPAL-ONE',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST']],
            ]);
        $service = new PaypalService($paypal);

        $result = $service->createPayment(
            $user->id,
            [['product_id' => $product->id, 'quantity' => 1]],
            'ONEUSE'
        );

        $this->assertSame(110.2, $result['amount']);
        $this->assertSame(2.2, $result['gateway_amount']);
        $this->assertSame('USD', $result['gateway_currency']);
        $this->assertSame(20.05, $result['discount_amount']);
        $this->assertDatabaseHas('orders', [
            'id' => $result['order_id'],
            'amount' => 110.2,
            'currency' => 'EGP',
            'gateway_order_id' => 'PAYPAL-ONE',
            'gateway_amount' => 2.2,
            'gateway_currency' => 'USD',
            'payment_provider' => 'paypal',
            'discount_id' => $discount->id,
            'discount_amount' => 20.05,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $result['order_id'],
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 100.25,
        ]);
        $this->assertSame(0, $discount->fresh()->usage_count);

        try {
            app(\App\Services\DiscountService::class)->quote(
                100.25,
                'ONEUSE',
                lockForUpdate: true
            );
            $this->fail('A pending order must reserve the final coupon use.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('discount_code', $exception->errors());
        }

        $service->abandonPayment('PAYPAL-ONE', $user->id);

        $abandonedOrder = Order::findOrFail($result['order_id']);
        $this->assertSame('pending', $abandonedOrder->status);
        $this->assertNotNull($abandonedOrder->checkout_fingerprint);
        $this->assertSame(0, $discount->fresh()->usage_count);

        try {
            app(\App\Services\DiscountService::class)->quote(100.25, 'ONEUSE');
            $this->fail('A browser cancel redirect must not release a provider order reservation.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('discount_code', $exception->errors());
        }
    }

    public function test_expired_pending_order_releases_its_coupon_reservation(): void
    {
        $user = User::factory()->create();
        $discount = $this->discount([
            'code' => 'EXPIRING',
            'usage_limit' => 1,
        ]);
        $order = Order::query()->create([
            'user_id' => $user->id,
            'amount' => 90,
            'currency' => 'USD',
            'status' => 'pending',
            'discount_id' => $discount->id,
            'discount_amount' => 10,
        ]);
        $order->forceFill(['created_at' => now()->subMinutes(721)])->save();

        $quote = app(\App\Services\DiscountService::class)->quote(
            100,
            'EXPIRING',
            lockForUpdate: true
        );

        $this->assertSame(90.0, $quote['total']);
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(0, $discount->fresh()->usage_count);
    }

    public function test_paypal_rejects_an_approval_url_outside_the_paypal_domain(): void
    {
        $user = User::factory()->create();
        $product = $this->product(100);
        $paypal = $this->paypalClient();

        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-UNTRUSTED-URL',
                'links' => [[
                    'rel' => 'approve',
                    'href' => 'https://paypal.com.attacker.example/checkout',
                ]],
            ]);

        try {
            (new PaypalService($paypal))->createPayment(
                $user->getKey(),
                [['product_id' => $product->getKey(), 'quantity' => 1]],
            );
            $this->fail('An approval URL outside PayPal must be rejected.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('PayPal did not return a valid approval URL.', $exception->getMessage());
        }

        $this->assertDatabaseMissing('orders', [
            'gateway_order_id' => 'PAYPAL-UNTRUSTED-URL',
        ]);
    }

    public function test_paypal_order_without_coupon_uses_database_subtotal(): void
    {
        $user = User::factory()->create();
        $product = $this->product(57.5);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->with(Mockery::on(function (array $payload): bool {
                $this->assertSame(
                    '1.75',
                    $payload['purchase_units'][0]['amount']['value']
                );

                return true;
            }))
            ->andReturn([
                'id' => 'PAYPAL-NO-DISCOUNT',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST']],
            ]);

        $result = (new PaypalService($paypal))->createPayment(
            $user->id,
            [['product_id' => $product->id, 'quantity' => 1]]
        );

        $this->assertSame(87.5, $result['amount']);
        $this->assertSame(1.75, $result['gateway_amount']);
        $this->assertSame(0.0, $result['discount_amount']);
        $this->assertNull(Order::findOrFail($result['order_id'])->discount_id);
    }

    public function test_capture_and_repeated_verified_webhook_record_payment_and_usage_once(): void
    {
        $user = User::factory()->create();
        $product = $this->product(100);
        $discount = $this->discount([
            'code' => 'ONCE',
            'usage_limit' => 1,
            'value' => 10,
        ]);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->twice()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-TWO',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST']],
            ]);
        $paypal->shouldReceive('capturePaymentOrder')
            ->once()
            ->with('PAYPAL-TWO')
            ->andReturn([
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'custom_id' => '1',
                    'payments' => ['captures' => [[
                        'id' => 'CAPTURE-1',
                        'status' => 'COMPLETED',
                        'amount' => ['value' => '2.40', 'currency_code' => 'USD'],
                    ]]],
                ]],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->twice()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->twice()
            ->andReturn(['verification_status' => 'SUCCESS']);
        $service = new PaypalService($paypal);
        $result = $service->createPayment(
            $user->id,
            [['product_id' => $product->id, 'quantity' => 1]],
            'ONCE'
        );

        $service->capturePayment('PAYPAL-TWO', $user->id);
        $service->capturePayment('PAYPAL-TWO', $user->id);

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAPTURE-1',
                'amount' => ['value' => '2.40', 'currency_code' => 'USD'],
                'supplementary_data' => [
                    'related_ids' => ['order_id' => 'PAYPAL-TWO'],
                ],
            ],
        ], JSON_THROW_ON_ERROR));
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $this->assertTrue($service->handleWebhook($webhook));
        $this->assertTrue($service->handleWebhook($webhook));

        $this->assertSame('completed', Order::findOrFail($result['order_id'])->status);
        $this->assertSame(1, $discount->fresh()->usage_count);
        $this->assertSame(1, Payment::query()->where('paypal_capture_id', 'CAPTURE-1')->count());
    }

    public function test_paypal_capture_reuses_the_same_idempotency_key_for_the_same_order(): void
    {
        $paypal = $this->paypalClient();
        $idempotencyKey = null;

        $paypal->shouldReceive('withIdempotencyKey')
            ->twice()
            ->with(Mockery::on(function (string $key) use (&$idempotencyKey): bool {
                $idempotencyKey ??= $key;

                return $key === $idempotencyKey
                    && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/', $key) === 1;
            }))
            ->andReturn($paypal);

        $paypal->shouldReceive('capturePaymentOrder')
            ->twice()
            ->with('PAYPAL-RETRY')
            ->andReturn([
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'custom_id' => '42',
                    'payments' => ['captures' => [[
                        'id' => 'CAPTURE-RETRY',
                        'status' => 'COMPLETED',
                        'amount' => ['value' => '2.40', 'currency_code' => 'USD'],
                    ]]],
                ]],
            ]);

        $gateway = new \App\Services\Payment\PayPalGateway($paypal);
        $gateway->capture('PAYPAL-RETRY');
        $gateway->capture('PAYPAL-RETRY');

        $this->assertNotNull($idempotencyKey);
    }

    public function test_unverified_webhook_is_rejected_without_recording_payment(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['verification_status' => 'FAILURE']);

        $request = Request::create(
            '/api/paypal/webhook',
            'POST',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{"event_type":"PAYMENT.CAPTURE.COMPLETED"}'
        );

        $this->assertFalse((new PaypalService($paypal))->handleWebhook($request));
        $this->assertSame(0, Payment::query()->count());
    }

    public function test_paypal_webhook_verification_api_error_is_retryable(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['error' => ['name' => 'SERVICE_UNAVAILABLE']]);

        $request = Request::create(
            '/api/paypal/webhook',
            'POST',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{"event_type":"PAYMENT.CAPTURE.COMPLETED"}'
        );

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('temporarily unavailable');

        (new \App\Services\Payment\PayPalGateway($paypal))->verifyWebhook($request);
    }

    public function test_webhook_route_is_public_and_rejects_unverified_requests(): void
    {
        $service = Mockery::mock(PaymentService::class);
        $service->shouldReceive('handleWebhook')
            ->once()
            ->andReturn(false);
        $this->app->instance(PaymentService::class, $service);

        $this->postJson('/api/paypal/webhook', [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
        ])
            ->assertForbidden()
            ->assertExactJson(['status' => 'invalid_signature']);
    }

    public function test_checkout_retry_reuses_paypal_idempotency_key_after_a_gateway_timeout_or_error(): void
    {
        $user = User::factory()->create();
        $product = $this->product(80);
        $paypal = $this->paypalClient();
        $idempotencyKey = null;

        $paypal->shouldReceive('withIdempotencyKey')
            ->twice()
            ->with(Mockery::on(function (string $key) use (&$idempotencyKey): bool {
                $idempotencyKey ??= $key;

                return $key === $idempotencyKey;
            }))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->twice()
            ->andReturn(
                ['error' => ['name' => 'INTERNAL_SERVER_ERROR']],
                [
                    'id' => 'PAYPAL-RETRIED-CREATE',
                    'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-retried']],
                ],
            );

        $service = new PaypalService($paypal);
        $items = [['product_id' => $product->id, 'quantity' => 1]];

        try {
            $service->createPayment($user->id, $items);
            $this->fail('The first PayPal API error should be surfaced to the caller.');
        } catch (\RuntimeException $exception) {
            $this->assertStringContainsString('checkout session', $exception->getMessage());
        }

        $retry = $service->createPayment($user->id, $items);

        $this->assertSame('PAYPAL-RETRIED-CREATE', $retry['gateway_order_id']);
        $this->assertSame(1, Order::query()->where('user_id', $user->id)->count());
        $this->assertNotNull($idempotencyKey);
    }

    public function test_customer_cannot_open_a_second_paypal_session_for_a_different_cart_while_one_is_pending(): void
    {
        $user = User::factory()->create();
        $firstProduct = $this->product(80);
        $secondProduct = $this->product(120);
        $paypal = $this->paypalClient();

        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-FIRST-SESSION',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-first-session']],
            ]);

        $service = new PaypalService($paypal);
        $service->createPayment($user->id, [
            ['product_id' => $firstProduct->id, 'quantity' => 1],
        ]);

        try {
            $service->createPayment($user->id, [
                ['product_id' => $secondProduct->id, 'quantity' => 1],
            ]);
            $this->fail('A second active PayPal checkout must not be created for the same customer.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('payment', $exception->errors());
        }

        $this->assertSame(1, Order::query()->where('user_id', $user->id)->count());
        $this->assertSame(
            'PAYPAL-FIRST-SESSION',
            Order::query()->where('user_id', $user->id)->value('gateway_order_id')
        );
    }

    public function test_repeated_checkout_reuses_the_same_pending_order_and_paypal_approval_url(): void
    {
        $user = User::factory()->create();
        $product = $this->product(125);
        $paypal = $this->paypalClient();

        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-IDEMPOTENT',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-once']],
            ]);

        $service = new PaypalService($paypal);
        $items = [['product_id' => $product->id, 'quantity' => 2]];

        $firstAttempt = $service->createPayment($user->id, $items, '');
        $retryAttempt = $service->createPayment($user->id, $items, '');

        $this->assertSame($firstAttempt['order_id'], $retryAttempt['order_id']);
        $this->assertSame($firstAttempt['approval_url'], $retryAttempt['approval_url']);
        $this->assertSame('PAYPAL-IDEMPOTENT', $retryAttempt['paypal_order_id']);
        $this->assertSame(1, Order::query()->where('user_id', $user->id)->count());
    }

    public function test_approved_paypal_webhook_captures_and_reconciles_without_browser_return(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $user = User::factory()->create();
        $product = $this->product(100);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->twice()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-APPROVED-WEBHOOK',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TESTd-webhook']],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['verification_status' => 'SUCCESS']);
        $paypal->shouldReceive('capturePaymentOrder')
            ->once()
            ->with('PAYPAL-APPROVED-WEBHOOK')
            ->andReturn([
                'status' => 'COMPLETED',
                'purchase_units' => [[
                    'payments' => ['captures' => [[
                        'id' => 'CAPTURE-APPROVED-WEBHOOK',
                        'status' => 'COMPLETED',
                        'amount' => ['value' => '4.60', 'currency_code' => 'USD'],
                    ]]],
                ]],
            ]);

        $service = new PaypalService($paypal);
        $result = $service->createPayment($user->id, [
            ['product_id' => $product->id, 'quantity' => 2],
        ]);
        $cartItem = Cart::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'CHECKOUT.ORDER.APPROVED',
            'resource' => ['id' => 'PAYPAL-APPROVED-WEBHOOK', 'status' => 'APPROVED'],
        ], JSON_THROW_ON_ERROR));

        $this->assertTrue($service->handleWebhook($webhook));
        $this->assertSame('completed', Order::findOrFail($result['order_id'])->status);
        $this->assertSame(1, Payment::query()
            ->where('gateway_transaction_id', 'CAPTURE-APPROVED-WEBHOOK')
            ->count());
        $this->assertSame(1, (int) $cartItem->fresh()->quantity);
    }

    public function test_paypal_approval_reversed_webhook_releases_pending_coupon_reservation(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $user = User::factory()->create();
        $product = $this->product(100);
        $discount = $this->discount([
            'code' => 'REVERSED',
            'usage_limit' => 1,
            'value' => 10,
        ]);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-REVERSED',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-reversed']],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['verification_status' => 'SUCCESS']);

        $service = new PaypalService($paypal);
        $result = $service->createPayment(
            $user->id,
            [['product_id' => $product->id, 'quantity' => 1]],
            'REVERSED'
        );

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'CHECKOUT.PAYMENT-APPROVAL.REVERSED',
            'resource' => ['order_id' => 'PAYPAL-REVERSED'],
        ], JSON_THROW_ON_ERROR));

        $this->assertTrue($service->handleWebhook($webhook));
        $order = Order::findOrFail($result['order_id']);
        $this->assertSame('cancelled', $order->status);
        $this->assertNull($order->checkout_fingerprint);
        $this->assertSame(0, $discount->fresh()->usage_count);
        $this->assertSame(90.0, app(\App\Services\DiscountService::class)->quote(100, 'REVERSED')['total']);
    }

    public function test_paypal_pending_capture_webhook_does_not_complete_or_release_coupon_reservation(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $user = User::factory()->create();
        $product = $this->product(100);
        $discount = $this->discount([
            'code' => 'PENDING-CAPTURE',
            'usage_limit' => 1,
            'value' => 10,
        ]);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-PENDING-CAPTURE',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-pending-capture']],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['verification_status' => 'SUCCESS']);

        $service = new PaypalService($paypal);
        $result = $service->createPayment(
            $user->id,
            [['product_id' => $product->id, 'quantity' => 1]],
            'PENDING-CAPTURE'
        );

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'PAYMENT.CAPTURE.PENDING',
            'resource' => [
                'id' => 'CAPTURE-PENDING',
                'status' => 'PENDING',
                'amount' => ['value' => '1.80', 'currency_code' => 'USD'],
                'supplementary_data' => [
                    'related_ids' => ['order_id' => 'PAYPAL-PENDING-CAPTURE'],
                ],
            ],
        ], JSON_THROW_ON_ERROR));

        $this->assertTrue($service->handleWebhook($webhook));
        $order = Order::findOrFail($result['order_id']);
        $this->assertSame('pending', $order->status);
        $this->assertNotNull($order->checkout_fingerprint);
        $this->assertSame(0, $discount->fresh()->usage_count);
        $this->assertSame(0, Payment::query()->where('order_id', $order->id)->count());
    }

    public function test_late_paypal_reversal_webhook_does_not_downgrade_a_completed_order(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $user = User::factory()->create();
        $product = $this->product(100);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-ALREADY-COMPLETED',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-already-completed']],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['verification_status' => 'SUCCESS']);

        $service = new PaypalService($paypal);
        $result = $service->createPayment($user->id, [
            ['product_id' => $product->id, 'quantity' => 1],
        ]);
        Order::query()->whereKey($result['order_id'])->update(['status' => 'completed']);

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'CHECKOUT.PAYMENT-APPROVAL.REVERSED',
            'resource' => ['order_id' => 'PAYPAL-ALREADY-COMPLETED'],
        ], JSON_THROW_ON_ERROR));

        $this->assertTrue($service->handleWebhook($webhook));
        $this->assertSame('completed', Order::findOrFail($result['order_id'])->status);
    }

    public function test_paypal_capture_denied_webhook_marks_order_failed(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $user = User::factory()->create();
        $product = $this->product(100);
        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-DENIED',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-denied']],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->once()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->once()
            ->andReturn(['verification_status' => 'SUCCESS']);

        $service = new PaypalService($paypal);
        $result = $service->createPayment($user->id, [
            ['product_id' => $product->id, 'quantity' => 1],
        ]);

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'PAYMENT.CAPTURE.DENIED',
            'resource' => [
                'supplementary_data' => [
                    'related_ids' => ['order_id' => 'PAYPAL-DENIED'],
                ],
            ],
        ], JSON_THROW_ON_ERROR));

        $this->assertTrue($service->handleWebhook($webhook));
        $order = Order::findOrFail($result['order_id']);
        $this->assertSame('failed', $order->status);
        $this->assertNull($order->checkout_fingerprint);
    }

    public function test_verified_capture_webhook_reconciles_a_browser_abandoned_order_once(): void
    {
        config(['paypal.webhook_id' => 'WEBHOOK-ID']);

        $user = User::factory()->create();
        $product = $this->product(100);
        $discount = $this->discount([
            'code' => 'LATEWEBHOOK',
            'usage_limit' => 1,
            'value' => 10,
        ]);

        $paypal = $this->paypalClient();
        $paypal->shouldReceive('withIdempotencyKey')
            ->once()
            ->with(Mockery::type('string'))
            ->andReturn($paypal);
        $paypal->shouldReceive('createOrder')
            ->once()
            ->andReturn([
                'id' => 'PAYPAL-LATE-CAPTURE',
                'links' => [['rel' => 'approve', 'href' => 'https://www.sandbox.paypal.com/checkoutnow?token=TEST-late-capture']],
            ]);
        $paypal->shouldReceive('setWebHookID')
            ->twice()
            ->with('WEBHOOK-ID')
            ->andReturn($paypal);
        $paypal->shouldReceive('verifyIPN')
            ->twice()
            ->andReturn(['verification_status' => 'SUCCESS']);

        $service = new PaypalService($paypal);
        $result = $service->createPayment(
            $user->id,
            [['product_id' => $product->id, 'quantity' => 1]],
            'LATEWEBHOOK'
        );
        Cart::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        $service->abandonPayment('PAYPAL-LATE-CAPTURE', $user->id);
        $this->assertSame('pending', Order::findOrFail($result['order_id'])->status);
        $this->assertSame(0, $discount->fresh()->usage_count);

        $webhook = Request::create('/api/paypal/webhook', 'POST', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
        ], json_encode([
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAPTURE-LATE-1',
                'status' => 'COMPLETED',
                'amount' => ['value' => '2.40', 'currency_code' => 'USD'],
                'supplementary_data' => [
                    'related_ids' => ['order_id' => 'PAYPAL-LATE-CAPTURE'],
                ],
            ],
        ], JSON_THROW_ON_ERROR));

        $this->assertTrue($service->handleWebhook($webhook));
        $this->assertTrue($service->handleWebhook($webhook));

        $this->assertSame('completed', Order::findOrFail($result['order_id'])->status);
        $this->assertSame(1, $discount->fresh()->usage_count);
        $this->assertSame(1, Payment::query()
            ->where('gateway_transaction_id', 'CAPTURE-LATE-1')
            ->count());
        $this->assertSame(2, (int) Cart::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->value('quantity'));
    }

    public function test_paypal_cancel_redirect_preserves_cart_and_handles_late_completed_payment(): void
    {
        $user = User::factory()->create();
        $product = $this->product(75);
        $order = Order::query()->create([
            'user_id' => $user->id,
            'amount' => 105,
            'currency' => 'EGP',
            'status' => 'pending',
            'payment_provider' => 'paypal',
            'gateway_order_id' => 'PAYPAL-CANCEL-RETURN',
            'gateway_amount' => 2.10,
            'gateway_currency' => 'USD',
            'paypal_order_id' => 'PAYPAL-CANCEL-RETURN',
            'discount_amount' => 0,
        ]);
        $cartItem = Cart::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $service = Mockery::mock(PaymentService::class);
        $service->shouldReceive('abandonPayment')
            ->once()
            ->with('PAYPAL-CANCEL-RETURN', $user->id);
        $this->app->instance(PaymentService::class, $service);

        $this->actingAs($user)
            ->get(route('paypal.cancel', ['token' => 'PAYPAL-CANCEL-RETURN']))
            ->assertRedirect(route('get-cart.index'))
            ->assertSessionHas('error');

        $this->assertSame('pending', $order->fresh()->status);
        $this->assertSame(2, (int) $cartItem->fresh()->quantity);

        // If the webhook already settled the payment, a later cancel redirect
        // must not show a cancellation result to the customer.
        $order->forceFill(['status' => 'completed'])->save();

        $this->actingAs($user)
            ->get(route('paypal.cancel', ['token' => 'PAYPAL-CANCEL-RETURN']))
            ->assertRedirect(route('home.index'))
            ->assertSessionHas('success');

        $this->assertSame(2, (int) $cartItem->fresh()->quantity);
    }

    public function test_paypal_success_removes_only_purchased_cart_quantities_once(): void
    {
        $user = User::factory()->create();
        $product = $this->product(100);
        $order = Order::query()->create([
            'user_id' => $user->id,
            'amount' => 230,
            'currency' => 'EGP',
            'status' => 'pending',
            'payment_provider' => 'paypal',
            'gateway_order_id' => 'PAYPAL-CART-CLEANUP',
            'gateway_amount' => 4.60,
            'gateway_currency' => 'USD',
            'paypal_order_id' => 'PAYPAL-CART-CLEANUP',
            'discount_amount' => 0,
        ]);
        OrderItem::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 2,
            'price' => 100,
        ]);
        $cartItem = Cart::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'quantity' => 5,
        ]);

        $service = Mockery::mock(PaymentService::class);
        $service->shouldReceive('capturePayment')
            ->once()
            ->with('PAYPAL-CART-CLEANUP', $user->id)
            ->andReturnUsing(function () use ($order): array {
                $order->forceFill(['status' => 'completed'])->save();

                return ['status' => 'COMPLETED'];
            });
        $this->app->instance(PaymentService::class, $service);

        $this->actingAs($user)
            ->get(route('paypal.success', ['token' => 'PAYPAL-CART-CLEANUP']))
            ->assertRedirect(route('home.index'));

        $this->assertSame(3, (int) $cartItem->fresh()->quantity);
        $this->assertNotNull($order->fresh()->cart_cleared_at);

        // A later duplicate callback must not subtract the order quantity twice.
        $cartItem->fresh()->update(['quantity' => 4]);

        $this->actingAs($user)
            ->get(route('paypal.success', ['token' => 'PAYPAL-CART-CLEANUP']))
            ->assertRedirect(route('paypal.alreadyDone'));

        $this->assertSame(4, (int) $cartItem->fresh()->quantity);
    }

    private function paypalClient(): PayPalClient
    {
        $paypal = Mockery::mock(PayPalClient::class);
        $paypal->shouldReceive('setApiCredentials')
            ->once()
            ->with(config('paypal'));
        $paypal->shouldReceive('getAccessToken')
            ->once()
            ->andReturn([
                'access_token' => 'test-access-token',
                'token_type' => 'Bearer',
            ]);

        return $paypal;
    }

    private function product(float $price): Product
    {
        $category = Category::query()->create(['name' => 'Test category']);

        return Product::query()->create([
            'name' => 'Test meal',
            'slug' => 'test-meal-' . uniqid(),
            'price' => $price,
            'category_id' => $category->id,
            'description' => 'Test description',
            'image' => 'images/test-meal.jpg',
            'review' => 0,
        ]);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function discount(array $attributes = []): Discount
    {
        static $nextCode = 1;

        return Discount::query()->create(array_merge([
            'name' => 'Test offer',
            'code' => 'TEST' . $nextCode++,
            'type' => 'percentage',
            'value' => 10,
            'minimum_order_amount' => 0,
            'is_active' => true,
            'usage_limit' => null,
            'usage_count' => 0,
        ], $attributes));
    }
}
