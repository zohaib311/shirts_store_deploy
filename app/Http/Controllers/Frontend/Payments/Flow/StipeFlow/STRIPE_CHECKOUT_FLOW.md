# Stripe Checkout Flow

This document explains what has been implemented for Stripe, what is required, how the code is structured, how data moves through the system, and how the full payment flow works in this Laravel project.

## Overview

Stripe was implemented as a **hosted Checkout gateway**.

That means:

1. The customer fills billing details on your website.
2. Laravel creates a local order in the database.
3. Laravel creates a Stripe Checkout Session.
4. The customer is redirected to Stripe's secure hosted payment page.
5. Stripe sends the result back to your app through:
   - a browser redirect
   - a server-to-server webhook
6. Your app updates the order status based on the Stripe result.

This is a good first Stripe integration because it is simpler, safer, and easier to maintain than building a full custom card form.

## Main Files

### Checkout and flow control

- `app/Http/Controllers/Frontend/OrderController.php`
- `app/Http/Controllers/Frontend/CheckoutController.php`
- `routes/web.php`
- `resources/views/pages/checkout/checkout.blade.php`

### Stripe-specific logic

- `app/Services/Payments/StripeCheckoutService.php`
- `app/Http/Controllers/Payments/StripeWebhookController.php`
- `app/Services/Orders/OrderPaymentService.php`

### Order data

- `app/Models/Order.php`
- `database/migrations/2026_04_23_120000_add_payment_gateway_fields_to_orders_table.php`

### Configuration

- `config/services.php`
- `.env`
- `.env.example`
- `bootstrap/app.php`

## Requirements

To run this Stripe flow properly, the project needs:

- `stripe/stripe-php` SDK installed
- Stripe test account
- `STRIPE_SECRET_KEY`
- `STRIPE_WEBHOOK_SECRET`
- `STRIPE_CURRENCY`
- correct `APP_URL`
- local webhook forwarding through Stripe CLI during development

### Current env variables

The Stripe configuration used by this project is:

```env
STRIPE_PUBLISHABLE_KEY=
STRIPE_SECRET_KEY=
STRIPE_WEBHOOK_SECRET=
STRIPE_CURRENCY=usd
```

### Important note

`STRIPE_PUBLISHABLE_KEY` is configured, but in the current hosted Checkout implementation it is not yet used directly. It becomes useful later if the project switches to Stripe Elements or a React in-page payment form.

## What Was Implemented

### 1. Stripe SDK

Stripe's official PHP SDK was added to `composer.json`:

```json
"stripe/stripe-php": "^20.0"
```

This allows the project to use Stripe's PHP classes and Checkout Session API.

### 2. Order table support for gateways

The `orders` table was extended with these new fields:

- `payment_gateway`
- `payment_reference`
- `gateway_transaction_id`
- `gateway_payload`
- `paid_at`

These fields let your local database track external gateway state and IDs.

### 3. Checkout page update

The checkout payment method dropdown now includes `stripe`, and the page also shows `checkout_error` messages.

### 4. Stripe service class

`StripeCheckoutService` is responsible for:

- creating a Stripe Checkout Session
- retrieving a Checkout Session
- verifying webhook signatures

This keeps Stripe API logic out of the controller.

### 5. Order payment service

`OrderPaymentService` is responsible for:

- finding the correct order from Stripe metadata
- marking orders as paid
- saving Stripe session and payment data
- marking failed, expired, or canceled Stripe orders

This keeps order update logic centralized.

### 6. Webhook controller

`StripeWebhookController` verifies Stripe webhook requests and updates the order based on incoming Stripe events.

### 7. Routes

These Stripe routes were added:

- `GET shop/checkout/stripe/return`
- `GET shop/checkout/stripe/cancel`
- `POST payments/stripe/webhook`

### 8. CSRF exclusion

The Stripe webhook route is excluded from CSRF protection in `bootstrap/app.php`.

This is required because Stripe is an external server and cannot send Laravel's CSRF token.

## Database Fields and Their Purpose

### `payment_gateway`

Stores which gateway handled the payment.

Example:

```text
stripe
```

### `payment_reference`

Stores the Stripe Checkout Session ID.

Example:

```text
cs_test_...
```

### `gateway_transaction_id`

Stores the Stripe PaymentIntent ID when available.

Example:

```text
pi_...
```

### `gateway_payload`

Stores the full Stripe session payload as JSON for debugging, audit, and later extension.

### `paid_at`

Stores the timestamp when payment was confirmed successfully.

## Code Structure and Why It Was Designed This Way

The payment flow was split into separate parts.

### `OrderController`

This handles:

- validating the checkout form
- building the local order
- deciding whether to redirect to Stripe or finish as a non-gateway order
- handling Stripe return and cancel URLs

### `StripeCheckoutService`

This handles only Stripe API communication.

It:

- converts cart items into Stripe `line_items`
- creates Checkout Sessions
- retrieves Checkout Sessions
- verifies webhook signatures

### `OrderPaymentService`

This handles business-side order updates.

It:

- finds the correct local order
- updates payment status
- updates order status
- stores Stripe session/payment data

### `StripeWebhookController`

This handles only incoming Stripe webhooks.

It should stay lightweight and pass the real business logic to a service.

This separation is useful because:

- controllers stay readable
- Stripe logic stays reusable
- order update rules stay in one place
- future gateways can follow the same structure

## Full Request and Payment Flow

### Step 1. Customer fills checkout form

The user opens:

```text
/shop/checkout
```

The page is rendered by:

- `Frontend\CheckoutController@getCheckoutPage`

The form posts to:

```text
/shop/checkout
```

handled by:

- `Frontend\OrderController@store`

### Step 2. Laravel validates checkout input

`OrderController@store` validates:

- name
- email
- phone
- address
- city
- country
- postal code
- payment method
- notes
- cart payload

It also decodes `cart_payload`, checks the cart, counts items, and calculates total amount.

### Step 3. Laravel creates the local order first

Before any Stripe redirect happens, the app creates a local `orders` row with:

- generated `order_number`
- customer information
- cart payload
- total amount
- `payment_method = stripe`
- `payment_gateway = stripe`
- `payment_status = pending`
- `order_status = pending`

This is important because your app must have its own order record before leaving for Stripe.

### Step 4. Laravel creates Stripe Checkout Session

If `payment_method === stripe`, `OrderController` calls:

- `redirectToStripeCheckout()`

That method uses:

- `StripeCheckoutService::createCheckoutSession()`

Stripe Checkout Session is created with:

- `mode = payment`
- `payment_method_types = ['card']`
- `line_items`
- `customer_email`
- `success_url`
- `cancel_url`
- `metadata[order_id]`
- `metadata[order_number]`

The metadata is very important because it links Stripe back to your local order.

### Step 5. Laravel stores Stripe session info

After Stripe returns the session, Laravel stores:

- `payment_reference = session id`
- `gateway_payload = full session payload`

Then it redirects the customer to:

- `session.url`

That URL is Stripe's hosted payment page.

### Step 6. Customer pays on Stripe

The customer now enters card details on Stripe's secure page.

Your server never directly handles raw card numbers in this hosted Checkout flow.

That reduces PCI burden and keeps the integration safer.

### Step 7. Stripe returns result

After payment, Stripe sends the result in two ways:

#### Browser redirect

Stripe redirects the user to:

- `shop/checkout/stripe/return`

or if canceled:

- `shop/checkout/stripe/cancel`

#### Webhook

Stripe also sends a server-to-server request to:

- `payments/stripe/webhook`

The webhook is the real backend confirmation source.

## Why The Webhook Matters

You should never trust only the return page.

A customer can:

- pay successfully
- close the tab
- lose internet
- never reach your success page

If you rely only on the return page, you can miss real payments.

That is why Stripe recommends webhook-based fulfillment.

## What Happens On The Return Route

`OrderController@stripeReturn`:

1. reads `session_id` from the query string
2. retrieves the Stripe session from Stripe API
3. passes that session to `OrderPaymentService`
4. if payment is already marked `paid`, redirects back with success message
5. if not paid, shows an error/pending message

This is useful for the user experience, but it is still not the only source of truth.

## What Happens On Cancel

`OrderController@stripeCancel`:

1. reads the local `order_number`
2. finds the order
3. if it is still unpaid, marks it canceled
4. redirects back with a cancellation message

## What Happens In The Webhook

`StripeWebhookController@handle`:

1. receives raw webhook payload from Stripe
2. reads `Stripe-Signature` header
3. verifies the webhook using `STRIPE_WEBHOOK_SECRET`
4. identifies the event type
5. passes the Stripe session into `OrderPaymentService`

Handled Stripe events:

- `checkout.session.completed`
- `checkout.session.async_payment_succeeded`
- `checkout.session.async_payment_failed`
- `checkout.session.expired`

## How OrderPaymentService Updates Orders

`OrderPaymentService` tries to find the correct local order in this order:

1. `metadata.order_id`
2. `metadata.order_number`
3. `client_reference_id`
4. stored `payment_reference`

Once the order is found, it updates:

- `payment_gateway = stripe`
- `payment_reference = session id`
- `gateway_transaction_id = payment intent id`
- `gateway_payload = full session payload`

If Stripe says `payment_status = paid`, it also sets:

- `payment_status = paid`
- `order_status = active`
- `paid_at = now()`

If payment failed or expired, it marks the order as failed/canceled.

## Data Flow

The data moves like this:

```text
Browser checkout form
-> Laravel OrderController
-> orders table
-> Stripe Checkout Session API
-> Stripe hosted payment page
-> Stripe webhook + return redirect
-> Laravel webhook/return handlers
-> orders table updated
```

This means:

- browser starts the flow
- backend creates the order
- Stripe handles payment
- backend finalizes the payment state

## Routes Added

### Checkout submission

```text
POST /shop/checkout
```

### Stripe success return

```text
GET /shop/checkout/stripe/return
```

### Stripe cancel return

```text
GET /shop/checkout/stripe/cancel
```

### Stripe webhook

```text
POST /payments/stripe/webhook
```

## Testing Locally

### 1. Start Laravel server

Example:

```bash
php artisan serve
```

### 2. Run Stripe CLI

Forward webhook events to Laravel:

```bash
stripe listen --events checkout.session.completed,checkout.session.async_payment_succeeded,checkout.session.async_payment_failed,checkout.session.expired --forward-to http://127.0.0.1:8000/payments/stripe/webhook
```

Stripe CLI prints a secret like:

```text
whsec_...
```

Put that value into:

```env
STRIPE_WEBHOOK_SECRET=whsec_...
```

### 3. Use a valid app URL

Your `APP_URL` should match the address you actually use in the browser.

If you browse with:

```text
http://127.0.0.1:8000
```

then set:

```env
APP_URL=http://127.0.0.1:8000
```

### 4. Test card

For successful Stripe test payments:

```text
4242 4242 4242 4242
```

Use any future expiry date, any 3-digit CVC, and any valid ZIP/postal code.

## Current Important Notes

### 1. Webhook secret is still required

If `STRIPE_WEBHOOK_SECRET` is empty, Stripe webhook verification cannot work.

### 2. `APP_URL` must be correct

If it does not match the real local URL, Stripe success and cancel redirects can point to the wrong address.

### 3. Cart prices currently come from browser payload

The current flow builds Stripe line items from `cart_payload` sent from the browser.

That is acceptable for development, but in production a stronger approach is:

1. send only product IDs and quantities
2. load products from database
3. calculate prices server-side

This prevents client-side price tampering.

### 4. Legacy checkout method still exists

`CheckoutController::submitCheckout()` is still present, but the real active checkout POST flow is handled by `OrderController@store`.

That method can be cleaned up later.

## Why This Is A Professional Starting Point

This implementation follows a solid pattern:

- local order first
- external gateway session second
- webhook verification for real payment confirmation
- separated service classes
- gateway metadata saved in database
- controllers kept smaller and focused

It is a good base for adding future gateways like:

- Safepay
- Pawapay
- JazzCash
- EasyPaisa

## Possible Next Improvements

Recommended next steps:

1. Recalculate Stripe line items from database products instead of trusting local storage prices.
2. Remove or refactor the unused legacy checkout method in `CheckoutController`.
3. Add order confirmation email after successful payment.
4. Add order timeline/history for admin and customer dashboard.
5. Create a payment gateway abstraction if more gateways will be added soon.
