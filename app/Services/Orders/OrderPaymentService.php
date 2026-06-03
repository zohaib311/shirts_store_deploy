<?php

namespace App\Services\Orders;

use App\Models\Order;
use Stripe\Checkout\Session;

class OrderPaymentService
{
    public function syncStripeCheckoutSession(Session $session): ?Order
    {
        $order = $this->findOrderFromStripeSession($session);
        if (!$order) {
            return null;
        }

        $order->payment_gateway = 'stripe';
        $order->payment_reference = (string) $session->id;
        $order->gateway_transaction_id = $this->extractPaymentIntentId($session);
        $order->gateway_payload = $session->toArray();

        if ($session->payment_status === 'paid') {
            $order->payment_status = 'paid';
            $order->order_status = $order->order_status === Order::STATUS_DELIVERED
                ? Order::STATUS_DELIVERED
                : Order::STATUS_PROCESSING;
            $order->paid_at ??= now();
        }

        $order->save();

        return $order->fresh();
    }

    public function markStripeSessionFailed(Session $session, string $paymentStatus = 'failed'): ?Order
    {
        $order = $this->findOrderFromStripeSession($session);
        if (!$order) {
            return null;
        }

        if ($order->payment_status === 'paid') {
            return $order;
        }

        $order->payment_gateway = 'stripe';
        $order->payment_reference = (string) $session->id;
        $order->gateway_transaction_id = $this->extractPaymentIntentId($session);
        $order->gateway_payload = $session->toArray();
        $order->payment_status = $paymentStatus;
        $order->order_status = 'canceled';
        $order->save();

        return $order->fresh();
    }

    public function cancelPendingOrder(string $orderNumber): ?Order
    {
        $order = Order::query()->where('order_number', $orderNumber)->first();
        if (!$order || $order->payment_status === 'paid') {
            return $order;
        }

        $order->payment_gateway ??= 'stripe';
        $order->payment_status = 'canceled';
        $order->order_status = 'canceled';
        $order->save();

        return $order->fresh();
    }

    private function findOrderFromStripeSession(Session $session): ?Order
    {
        $orderId = $this->metadataValue($session, 'order_id');
        if ($orderId !== null) {
            $order = Order::query()->find((int) $orderId);
            if ($order) {
                return $order;
            }
        }

        $orderNumber = $this->metadataValue($session, 'order_number') ?: (string) ($session->client_reference_id ?? '');
        if ($orderNumber !== '') {
            $order = Order::query()->where('order_number', $orderNumber)->first();
            if ($order) {
                return $order;
            }
        }

        return Order::query()
            ->where('payment_reference', (string) $session->id)
            ->first();
    }

    private function metadataValue(Session $session, string $key): ?string
    {
        $metadata = $session->metadata;

        if (is_object($metadata) && method_exists($metadata, 'toArray')) {
            $metadata = $metadata->toArray();
        }

        if (is_array($metadata) && array_key_exists($key, $metadata)) {
            return (string) $metadata[$key];
        }

        if (is_object($metadata) && isset($metadata->$key)) {
            return (string) $metadata->$key;
        }

        return null;
    }

    public function extractPaymentIntentId(Session $session): ?string
    {
        if (is_string($session->payment_intent)) {
            return $session->payment_intent;
        }

        if (is_object($session->payment_intent) && isset($session->payment_intent->id)) {
            return (string) $session->payment_intent->id;
        }

        return null;
    }
}
