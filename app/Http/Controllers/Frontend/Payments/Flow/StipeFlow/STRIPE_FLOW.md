# Stripe Payment Gateway Implementation Documentation

## Overview

This document describes the Stripe hosted Checkout gateway implementation in your Laravel application. The system collects order details locally, redirects customers to Stripe's secure payment page, and processes payment confirmations via webhooks.

## Files Modified/Added

- `OrderController.php`
- `StripeCheckoutService.php`
- `OrderPaymentService.php`
- `StripeWebhookController.php`
- `web.php`
- `checkout.blade.php`
- `Order.php`
- Migration: `2026_04_23_120000_add_payment_gateway_fields_to_orders_table.php`

## Dependencies Installed

- Stripe official PHP SDK (via composer.json)
- Stripe configuration in `services.php`
- Environment placeholders in `.env.example`
- Webhook route excluded from CSRF protection in `app.php`

## Environment Requirements

Required `.env` variables:

| Variable                | Purpose                                                                           |
| ----------------------- | --------------------------------------------------------------------------------- |
| `STRIPE_SECRET_KEY`     | Server-side Stripe API calls                                                      |
| `STRIPE_WEBHOOK_SECRET` | Webhook signature verification                                                    |
| `STRIPE_CURRENCY`       | Currency code (currently `usd`)                                                   |
| `APP_URL`               | Must match your browser URL (e.g., `http://localhost` or `http://127.0.0.1:8000`) |

> **Note:** `STRIPE_PUBLISHABLE_KEY` is configured but not used in hosted Checkout. It becomes useful if you switch to Stripe Elements.

## Database Schema

The `orders` table was extended with the following fields:

| Field                    | Description                                   |
| ------------------------ | --------------------------------------------- |
| `payment_gateway`        | Gateway identifier (e.g., `stripe`)           |
| `payment_reference`      | Stripe Checkout Session ID                    |
| `gateway_transaction_id` | Stripe PaymentIntent ID                       |
| `gateway_payload`        | Full Stripe session payload (debugging/audit) |
| `paid_at`                | Timestamp when payment succeeded              |

## Code Architecture

The implementation follows separation of concerns:

This structure ensures:

- Readable controller code
- Reusable payment logic
- Easy addition of new payment gateways

## Payment Flow

### Step-by-Step Process

1. **User opens checkout page** (`checkout.blade.php`)
    - Selects Stripe as payment method

2. **Form submission**
    - POST request to `shop/checkout`

3. **OrderController@store**
    - Validates input
    - Decodes cart payload
    - Calculates total and items
    - Creates local order with:
        - `payment_status = pending`
        - `order_status = pending`
        - `payment_gateway = stripe`

4. **Redirect to Stripe**
    - `redirectToStripeCheckout()` calls `StripeCheckoutService::createCheckoutSession()`
    - Service converts cart to Stripe line_items with:
        - `mode = payment`
        - `payment_method_types = ['card']`
        - Customer email
        - Success/cancel URLs
        - Metadata (order_id, order_number)
    - Stripe returns Session ID and hosted payment URL
    - Session ID saved to `payment_reference`

5. **Customer pays on Stripe**
    - Redirected to Stripe's hosted payment page
    - Enters card details (test card: `4242 4242 4242 4242`)

6. **Post-payment confirmation (two paths)**

    **Path A: Webhook (primary)**
    - Stripe sends server-to-server webhook to `payments/stripe/webhook`
    - `StripeWebhookController` verifies signature using `STRIPE_WEBHOOK_SECRET`
    - Updates order via `OrderPaymentService`:
        - On success: `payment_status = paid`, `order_status = active`, `paid_at = now()`
        - On failure/cancel: appropriate status updates

    **Path B: Return URL (backup)**
    - Browser redirected to `stripe.return` route
    - `OrderController@stripeReturn` retrieves session and syncs status
    - Flashes `order_placed = true` for frontend to clear cart

### Data Flow Diagram

## Routes Added

| Method | URI                            | Purpose                  |
| ------ | ------------------------------ | ------------------------ |
| POST   | `/shop/checkout`               | Process checkout form    |
| GET    | `/shop/checkout/stripe/return` | Post-payment return URL  |
| GET    | `/shop/checkout/stripe/cancel` | Payment cancellation URL |
| POST   | `/payments/stripe/webhook`     | Stripe webhook endpoint  |

> Webhook route is excluded from CSRF protection (via `app.php`) because Stripe cannot send CSRF tokens.

## Why Webhooks Are Critical

**Never rely solely on redirect success pages.** Customers may:

- Close their browser
- Lose internet connection
- Never return to your site

Despite these interruptions, Stripe may have successfully charged the customer. Webhooks provide the reliable, server-to-server confirmation channel.

## Local Testing Setup

### Prerequisites

1. Install Stripe CLI locally
2. Configure environment variables

### Testing Steps

```bash
# 1. Start Laravel
php artisan serve

# 2. Start Stripe webhook forwarding
stripe listen \
  --events checkout.session.completed,checkout.session.async_payment_succeeded,checkout.session.async_payment_failed,checkout.session.expired \
  --forward-to http://127.0.0.1:8000/payments/stripe/webhook

# 3. Copy the printed webhook secret (whsec_...)
# 4. Add to .env: STRIPE_WEBHOOK_SECRET=whsec_...

# 5. Set APP_URL to match your browser URL
APP_URL=http://127.0.0.1:8000

# 6. Use test card: 4242 4242 4242 4242
```
