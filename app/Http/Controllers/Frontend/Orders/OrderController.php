<?php

namespace App\Http\Controllers\Frontend\Orders;

use App\Http\Controllers\Controller;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Shirt;
use App\Services\Orders\OrderPaymentService;
use App\Services\Payments\StripeCheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        private readonly StripeCheckoutService $stripeCheckoutService,
        private readonly OrderPaymentService $orderPaymentService,
    ) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:120',
            'country' => 'required|string|max:120',
            'postal_code' => 'nullable|string|max:20',
            'payment_method' => 'required|in:cash_on_delivery,stripe,bank_transfer,jazzcash,easypaisa',
            'notes' => 'nullable|string|max:1000',
            'cart_payload' => 'required|string',
        ]);

        $cart = json_decode($validated['cart_payload'], true);
        if (!is_array($cart) || count($cart) === 0) {
            return redirect()
                ->route('shopPage')
                ->with('checkout_status', 'Your cart is empty. Please add items before checkout.');
        }

        $itemsCount = 0;
        $totalAmount = 0;
        $validatedCart = [];
        foreach ($cart as $item) {
            $id = (int) ($item['id'] ?? 0);
            $qty = max(1, (int) ($item['quantity'] ?? 1));

            $shirt = Shirt::find($id);
            if (!$shirt) {
                return redirect()
                    ->route('cartPage')
                    ->with('checkout_error', 'One or more items in your cart no longer exist. Please review your cart.');
            }

            if (!$shirt->in_stock) {
                return redirect()
                    ->route('cartPage')
                    ->with('checkout_error', "'{$shirt->name}' is currently out of stock. Please remove it from your cart.");
            }

            $effectivePrice = (float) ($shirt->discount_price ?? $shirt->price);
            $itemsCount += $qty;
            $totalAmount += $effectivePrice * $qty;

            $validatedCart[] = [
                'id'       => $shirt->id,
                'name'     => $shirt->name,
                'price'    => $effectivePrice,
                'quantity' => $qty,
                'image'    => $shirt->image,
            ];
        }

        $order = Order::create([
            'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(5)),
            'user_id' => Auth::id(),
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'country' => $validated['country'],
            'postal_code' => $validated['postal_code'] ?? null,
            'payment_method' => $validated['payment_method'],
            'payment_gateway' => $validated['payment_method'] === 'stripe' ? 'stripe' : null,
            'payment_status' => 'pending',
            'order_status' => 'pending',
            'items_count' => $itemsCount,
            'total_amount' => $totalAmount,
            'cart_payload' => $validatedCart,
            'notes' => $validated['notes'] ?? null,
        ]);

        if ($validated['payment_method'] === 'stripe') {
            return $this->redirectToStripeCheckout($order, $validatedCart);
        }

        Mail::to($order->email)->send(new OrderConfirmationMail($order));

        return redirect()
            ->route('checkoutPage')
            ->with('order_placed', true)
            ->with('checkout_status', 'Order placed successfully. Your order number is ' . $order->order_number . '.');
    }

    public function stripeReturn(Request $request)
    {
        $sessionId = trim((string) $request->query('session_id'));
        if ($sessionId === '') {
            return redirect()
                ->route('checkoutPage')
                ->with('checkout_error', 'Stripe did not return a checkout session.');
        }

        try {
            $session = $this->stripeCheckoutService->retrieveCheckoutSession($sessionId);
            $order = $this->orderPaymentService->syncStripeCheckoutSession($session);
        } catch (Throwable $e) {
            Log::error('Unable to verify Stripe checkout return.', [
                'session_id' => $sessionId,
                'error' => $e->getMessage(),
            ]);

            return redirect()
                ->route('checkoutPage')
                ->with('checkout_error', $this->debugMessage(
                    'Unable to verify Stripe payment right now.',
                    $e
                ));
        }

        if (!$order) {
            return redirect()
                ->route('checkoutPage')
                ->with('checkout_error', 'Stripe payment was received, but the order could not be found.');
        }

        if ($order->payment_status === 'paid') {
            Mail::to($order->email)->send(new OrderConfirmationMail($order));

            return redirect()
                ->route('checkoutPage')
                ->with('order_placed', true)
                ->with('checkout_status', 'Payment successful. Your order number is ' . $order->order_number . '.');
        }

        return redirect()
            ->route('checkoutPage')
            ->with('checkout_error', 'Stripe payment is not complete yet. Please try again or choose another payment method.');
    }

    public function stripeCancel(Request $request)
    {
        $orderNumber = trim((string) $request->query('order'));
        if ($orderNumber !== '') {
            $this->orderPaymentService->cancelPendingOrder($orderNumber);
        }

        return redirect()
            ->route('checkoutPage')
            ->with('checkout_error', 'Stripe checkout was canceled. No payment was taken.');
    }

    private function redirectToStripeCheckout(Order $order, array $cart)
    {
        try {
            $session = $this->stripeCheckoutService->createCheckoutSession($order, $cart);

            $order->update([
                'payment_reference' => $session->id,
                'gateway_transaction_id' => $this->orderPaymentService->extractPaymentIntentId($session),
                'gateway_payload' => $session->toArray(),
            ]);

            return redirect()->away($session->url);
        } catch (Throwable $e) {
            Log::error('Unable to initialize Stripe checkout.', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'error' => $e->getMessage(),
            ]);

            $order->update([
                'payment_gateway' => 'stripe',
                'payment_status' => 'failed',
                'order_status' => 'canceled',
            ]);

            return redirect()
                ->route('checkoutPage')
                ->withInput()
                ->with('checkout_error', $this->debugMessage(
                    'Unable to start Stripe checkout right now.',
                    $e
                ));
        }
    }

    private function debugMessage(string $message, Throwable $e): string
    {
        if (config('app.debug')) {
            return $message . ' ' . $e->getMessage();
        }

        return $message;
    }
}
