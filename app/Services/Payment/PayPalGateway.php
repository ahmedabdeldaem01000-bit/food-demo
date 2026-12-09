<?php

declare(strict_types=1);

namespace App\Services\Payment;

use App\Contracts\Payments\PaymentGateway;
use App\Data\Payments\GatewayCapture;
use App\Data\Payments\GatewayCheckout;
use App\Data\Payments\GatewayOrderEvent;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

final class PayPalGateway implements PaymentGateway
{
    private bool $accessTokenLoaded = false;

    private readonly PayPalClient $paypal;

    public function __construct(
        ?PayPalClient $paypal = null,
        private readonly ?PayPalCurrencyConverter $currencyConverter = null,
    ) {
        $this->paypal = $paypal ?? new PayPalClient();
        $this->paypal->setApiCredentials(config('paypal'));
    }

    public function name(): string
    {
        return 'paypal';
    }

    public function createCheckout(
        Order $order,
        string $returnUrl,
        string $cancelUrl,
    ): GatewayCheckout {
        // Validate the configured currency conversion before making a network call.
        $converted = ($this->currencyConverter ?? app(PayPalCurrencyConverter::class))
            ->convert((float) $order->amount, (string) $order->currency);

        $this->ensureAccessToken();

        $response = (array) $this->paypal
            ->withIdempotencyKey($this->idempotencyKey('create', (string) $order->getKey()))
            ->createOrder([
                'intent' => 'CAPTURE',
                'purchase_units' => [[
                    'amount' => [
                        'currency_code' => $converted['currency'],
                        'value' => $converted['amount'],
                    ],
                    'custom_id' => (string) $order->getKey(),
                ]],
                'application_context' => [
                    'return_url' => $returnUrl,
                    'cancel_url' => $cancelUrl,
                ],
            ]);

        if (isset($response['error'])) {
            Log::error('PayPal rejected the order creation request.', [
                'order_id' => $order->getKey(),
                'error_name' => data_get($response, 'error.name'),
                'error_message' => data_get($response, 'error.message'),
            ]);

            throw new RuntimeException('PayPal could not create the checkout session.');
        }

        $providerOrderId = $response['id'] ?? null;
        $approvalUrl = collect($response['links'] ?? [])
            ->first(fn (array $link): bool => in_array(
                $link['rel'] ?? '',
                ['approve', 'payer-action'],
                true,
            ))['href'] ?? null;

        if (! is_string($providerOrderId) || $providerOrderId === '') {
            Log::error('PayPal did not return an order identifier.', [
                'order_id' => $order->getKey(),
                'response_keys' => array_keys($response),
            ]);

            throw new RuntimeException('PayPal could not create the checkout session.');
        }

        if (! is_string($approvalUrl) || ! $this->isAllowedApprovalUrl($approvalUrl)) {
            Log::error('PayPal returned a missing or unexpected approval URL.', [
                'order_id' => $order->getKey(),
                'paypal_order_id' => $providerOrderId,
            ]);

            throw new RuntimeException('PayPal did not return a valid approval URL.');
        }

        return new GatewayCheckout(
            providerOrderId: $providerOrderId,
            approvalUrl: $approvalUrl,
            amount: $converted['amount'],
            currency: $converted['currency'],
        );
    }

    public function capture(string $providerOrderId): GatewayCapture
    {
        $this->ensureAccessToken();

        $response = (array) $this->paypal
            ->withIdempotencyKey($this->idempotencyKey('capture', $providerOrderId))
            ->capturePaymentOrder($providerOrderId);

        if (isset($response['error'])) {
            Log::error('PayPal capture request was rejected.', [
                'provider_order_id' => $providerOrderId,
                'error_name' => data_get($response, 'error.name'),
                'error_message' => data_get($response, 'error.message'),
            ]);

            throw new RuntimeException('PayPal could not complete the capture request.');
        }

        $captureId = data_get($response, 'purchase_units.0.payments.captures.0.id');
        $captureStatus = data_get($response, 'purchase_units.0.payments.captures.0.status');
        $amount = data_get($response, 'purchase_units.0.payments.captures.0.amount.value');
        $currency = data_get($response, 'purchase_units.0.payments.captures.0.amount.currency_code');
        $merchantReference = data_get($response, 'purchase_units.0.custom_id');

        if (
            ! is_string($captureId) || trim($captureId) === ''
            || ! is_numeric($amount)
            || ! is_string($currency) || trim($currency) === ''
            || strtoupper((string) $captureStatus) !== 'COMPLETED'
        ) {
            Log::error('PayPal capture response did not contain a completed capture.', [
                'provider_order_id' => $providerOrderId,
                'response_status' => $response['status'] ?? null,
                'capture_status' => $captureStatus,
                'capture_id_present' => is_string($captureId) && trim($captureId) !== '',
                'amount_present' => is_numeric($amount),
                'currency_present' => is_string($currency) && trim($currency) !== '',
            ]);

            throw new RuntimeException('PayPal did not return a completed capture.');
        }

        return new GatewayCapture(
            providerOrderId: $providerOrderId,
            transactionId: is_string($captureId) ? $captureId : '',
            status: (string) $captureStatus,
            amount: is_numeric($amount) ? number_format((float) $amount, 2, '.', '') : '',
            currency: is_string($currency) ? strtoupper($currency) : '',
            merchantReference: is_scalar($merchantReference) ? (string) $merchantReference : null,
            payload: $response,
        );
    }

    public function verifyWebhook(Request $request): bool
    {
        $webhookId = config('paypal.webhook_id');

        if (! is_string($webhookId) || $webhookId === '') {
            throw new RuntimeException('PayPal webhook ID is not configured.');
        }

        $this->ensureAccessToken();

        $verification = (array) $this->paypal
            ->setWebHookID($webhookId)
            ->verifyIPN($request);

        if (isset($verification['error'])) {
            Log::error('PayPal webhook verification API returned an error.', [
                'error_name' => data_get($verification, 'error.name'),
                'error_message' => data_get($verification, 'error.message'),
            ]);

            // A provider verification outage must return HTTP 5xx so PayPal retries.
            throw new RuntimeException('PayPal webhook verification is temporarily unavailable.');
        }

        if (($verification['verification_status'] ?? null) !== 'SUCCESS') {
            Log::warning('PayPal webhook signature verification failed.');

            return false;
        }

        return true;
    }

    public function orderEventFromWebhook(Request $request): ?GatewayOrderEvent
    {
        $eventType = strtoupper(trim((string) $request->input('event_type', '')));
        $resource = $request->input('resource');

        $event = match ($eventType) {
            'CHECKOUT.ORDER.APPROVED' => GatewayOrderEvent::APPROVED,
            'PAYMENT.CAPTURE.DENIED' => GatewayOrderEvent::DENIED,
            'CHECKOUT.PAYMENT-APPROVAL.REVERSED' => GatewayOrderEvent::REVERSED,
            default => null,
        };

        if ($event === null) {
            return null;
        }

        if (! is_array($resource)) {
            Log::error('Verified PayPal order webhook has an invalid resource payload.', [
                'event_type' => $eventType,
            ]);

            throw new RuntimeException('PayPal order webhook payload is incomplete.');
        }

        $providerOrderId = match ($event) {
            GatewayOrderEvent::APPROVED => $resource['id'] ?? null,
            GatewayOrderEvent::REVERSED => $resource['order_id']
                ?? data_get($resource, 'supplementary_data.related_ids.order_id'),
            GatewayOrderEvent::DENIED => data_get($resource, 'supplementary_data.related_ids.order_id')
                ?? ($resource['order_id'] ?? null),
        };

        if (! is_string($providerOrderId) || trim($providerOrderId) === '') {
            Log::error('Verified PayPal order webhook is missing its order reference.', [
                'event_type' => $eventType,
            ]);

            throw new RuntimeException('PayPal order webhook is missing its order reference.');
        }

        return new GatewayOrderEvent($providerOrderId, $event);
    }

    public function captureFromWebhook(Request $request): ?GatewayCapture
    {
        $payload = $request->all();
        $resource = $payload['resource'] ?? [];

        if (($payload['event_type'] ?? null) !== 'PAYMENT.CAPTURE.COMPLETED'
            || ! is_array($resource)
            || strtoupper((string) ($resource['status'] ?? '')) !== 'COMPLETED') {
            return null;
        }

        $providerOrderId = data_get($resource, 'supplementary_data.related_ids.order_id');
        $captureId = $resource['id'] ?? null;
        $amount = data_get($resource, 'amount.value');
        $currency = data_get($resource, 'amount.currency_code');

        if (! is_string($providerOrderId) || $providerOrderId === ''
            || ! is_string($captureId) || $captureId === ''
            || ! is_numeric($amount)
            || ! is_string($currency) || $currency === '') {
            Log::error('Verified PayPal capture webhook is missing payment identifiers or money data.');

            throw new RuntimeException('PayPal capture webhook is incomplete.');
        }

        return new GatewayCapture(
            providerOrderId: $providerOrderId,
            transactionId: $captureId,
            status: 'COMPLETED',
            amount: number_format((float) $amount, 2, '.', ''),
            currency: strtoupper($currency),
            merchantReference: null,
            payload: $payload,
        );
    }

    /**
     * PayPal's idempotency key is a UUID. A deterministic per-order key makes
     * a retried create/capture call reuse the same provider operation key.
     */
    private function idempotencyKey(string $operation, string $reference): string
    {
        $hex = substr(hash('sha256', 'foodify:paypal:'.$operation.':'.$reference), 0, 32);
        $hex[12] = '4';
        $hex[16] = dechex((hexdec($hex[16]) & 0x03) | 0x08);

        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12),
        );
    }


    private function isAllowedApprovalUrl(string $url): bool
    {
        $parts = parse_url($url);
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (($parts['scheme'] ?? null) !== 'https' || $host === '') {
            return false;
        }

        $allowedHosts = [
            'paypal.com',
            'www.paypal.com',
            'sandbox.paypal.com',
            'www.sandbox.paypal.com',
        ];

        return in_array($host, $allowedHosts, true);
    }

    private function ensureAccessToken(): void
    {
        if ($this->accessTokenLoaded) {
            return;
        }

        $tokenResponse = $this->paypal->getAccessToken();

        if (
            ! is_array($tokenResponse)
            || ! isset($tokenResponse['access_token'])
            || ! is_string($tokenResponse['access_token'])
            || trim($tokenResponse['access_token']) === ''
        ) {
            Log::error('PayPal access-token request did not return an access token.', [
                'error_name' => is_array($tokenResponse) ? data_get($tokenResponse, 'error') : null,
                'error_description' => is_array($tokenResponse) ? data_get($tokenResponse, 'error_description') : null,
            ]);

            throw new RuntimeException('Unable to authenticate with PayPal.');
        }

        $this->accessTokenLoaded = true;
    }
}
