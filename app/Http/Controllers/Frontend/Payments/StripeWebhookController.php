<?php

namespace App\Http\Controllers\Frontend\Payments;

use App\Http\Controllers\Controller;
use App\Services\Orders\OrderPaymentService;
use App\Services\Payments\StripeCheckoutService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session;
use Stripe\Exception\SignatureVerificationException;
use UnexpectedValueException;

class StripeWebhookController extends Controller
{
    public function handle(
        Request $request,
        StripeCheckoutService $stripeCheckoutService,
        OrderPaymentService $orderPaymentService
    ): JsonResponse {
        try {
            $event = $stripeCheckoutService->constructWebhookEvent(
                $request->getContent(),
                $request->header('Stripe-Signature')
            );
        } catch (UnexpectedValueException | SignatureVerificationException | \InvalidArgumentException $e) {
            return response()->json(['message' => 'Invalid Stripe webhook payload.'], 400);
        }

        $session = $this->checkoutSessionFromEvent($event->data->object);
        if (!$session) {
            return response()->json(['received' => true]);
        }

        switch ($event->type) {
            case 'checkout.session.completed':
            case 'checkout.session.async_payment_succeeded':
                $order = $orderPaymentService->syncStripeCheckoutSession($session);
                if (!$order) {
                    Log::warning('Stripe webhook received for unknown order.', [
                        'session_id' => $session->id,
                        'event_type' => $event->type,
                    ]);
                }
                break;

            case 'checkout.session.async_payment_failed':
                $orderPaymentService->markStripeSessionFailed($session, 'failed');
                break;

            case 'checkout.session.expired':
                $orderPaymentService->markStripeSessionFailed($session, 'expired');
                break;
        }

        return response()->json(['received' => true]);
    }

    private function checkoutSessionFromEvent(mixed $object): ?Session
    {
        if ($object instanceof Session) {
            return $object;
        }

        if (is_object($object) && method_exists($object, 'toArray')) {
            return Session::constructFrom($object->toArray());
        }

        return null;
    }
}
