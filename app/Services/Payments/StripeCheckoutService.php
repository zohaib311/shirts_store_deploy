<?php

namespace App\Services\Payments;

use App\Models\Order;
use InvalidArgumentException;
use RuntimeException;
use Stripe\Checkout\Session;
use Stripe\Event;
use Stripe\StripeClient;
use Stripe\Webhook;

class StripeCheckoutService
{
    private ?StripeClient $client = null;

    public function createCheckoutSession(Order $order, array $cart): Session
    {
        $session = $this->stripe()->checkout->sessions->create([
            'mode' => 'payment',
            'payment_method_types' => ['card'],
            'line_items' => $this->buildLineItems($cart),
            'client_reference_id' => $order->order_number,
            'customer_email' => $order->email,
            'billing_address_collection' => 'auto',
            'success_url' => route('stripe.return') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('stripe.cancel', ['order' => $order->order_number]),
            'metadata' => [
                'order_id' => (string) $order->id,
                'order_number' => $order->order_number,
            ],
            'expand' => ['payment_intent'],
        ]);

        if (!$session->url) {
            throw new RuntimeException('Stripe did not return a checkout URL.');
        }

        return $session;
    }

    public function retrieveCheckoutSession(string $sessionId): Session
    {
        return $this->stripe()->checkout->sessions->retrieve($sessionId, [
            'expand' => ['payment_intent'],
        ]);
    }

    public function constructWebhookEvent(string $payload, ?string $signatureHeader): Event
    {
        $webhookSecret = trim((string) config('services.stripe.webhook_secret'));
        if ($webhookSecret === '') {
            throw new RuntimeException('Stripe webhook secret is not configured.');
        }

        if (!$signatureHeader) {
            throw new InvalidArgumentException('Missing Stripe signature header.');
        }

        return Webhook::constructEvent($payload, $signatureHeader, $webhookSecret);
    }

    /**
     * Stripe Checkout expects amounts in the smallest currency unit.
     */
    private function buildLineItems(array $cart): array
    {
        $currency = strtolower((string) config('services.stripe.currency', 'usd'));
        $lineItems = [];

        foreach ($cart as $item) {
            $name = trim((string) ($item['name'] ?? 'Product'));
            $quantity = max(1, (int) ($item['quantity'] ?? 1));
            $unitAmount = (int) round(((float) ($item['price'] ?? 0)) * 100);

            if ($unitAmount <= 0) {
                continue;
            }

            $lineItems[] = [
                'price_data' => [
                    'currency' => $currency,
                    'product_data' => [
                        'name' => $name,
                        'description' => (string) ($item['category'] ?? 'Store item'),
                    ],
                    'unit_amount' => $unitAmount,
                ],
                'quantity' => $quantity,
            ];
        }

        if ($lineItems === []) {
            throw new RuntimeException('Cart items are invalid for Stripe checkout.');
        }

        return $lineItems;
    }

    private function stripe(): StripeClient
    {
        if ($this->client instanceof StripeClient) {
            return $this->client;
        }

        $secretKey = trim((string) config('services.stripe.secret_key'));
        if ($secretKey === '') {
            throw new RuntimeException('Stripe secret key is not configured.');
        }

        $this->client = new StripeClient($secretKey);

        return $this->client;
    }
}
