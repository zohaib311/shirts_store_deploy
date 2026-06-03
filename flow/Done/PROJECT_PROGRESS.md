# Shirts Store Laravel - Project Progress

## Overview

This document tracks the major work completed in the `shirts_store_laravel` project so far.
It is written as a quick project snapshot for development, review, onboarding, and future planning.

---

## Current Stage

The project currently includes:

- Customer-facing storefront pages
- Product browsing and shopping cart flow
- Checkout and order creation flow
- Stripe payment integration
- Google and Facebook social login support
- Email/password registration with OTP verification flow
- Customer dashboard with orders and account settings
- Admin dashboard with product and order management UI
- Admin-controlled order status updates

---

## Major Milestones Completed

### 1. Storefront Foundation

- Base layout, header, footer, and shared frontend structure created
- Home, shop, cart, checkout, and about pages added
- Shirt/product browsing integrated from backend controllers

### 2. Authentication System

- Standard login and registration pages designed and connected
- Social login added for:
  - Google
  - Facebook
- Logout flow added
- OTP verification page added for email-based account verification

### 3. Email Verification Flow

- User can register with `name + email + password`
- System generates a 6-digit OTP
- OTP is stored with expiry
- User is redirected to OTP verification page
- OTP verify and resend routes/controllers added
- Dedicated OTP email template and mail class added

### 4. Order and Checkout System

- Checkout validates shipping and payment data
- Orders are stored with:
  - customer details
  - payment method
  - items count
  - total amount
  - cart payload
  - payment and order status
- Stripe checkout session flow added
- Stripe return and cancel handling added
- Order payment synchronization service added

### 5. Customer Dashboard

- Customer dashboard created
- Customer can view:
  - dashboard stats
  - order list
  - order details
  - filtered orders by status
  - account settings
- Customer profile update and password update features added

### 6. Admin Panel

- Admin layout and sidebar created
- Admin dashboard page added
- Product management pages added
- Order management list page added
- Order details page added for admin

### 7. Order Status Management

- Unified order statuses introduced:
  - `pending`
  - `processing`
  - `shipped`
  - `delivered`
  - `canceled`
- Admin can update order status from:
  - admin orders listing
  - admin order details page
- Customer pages now reflect updated status consistently
- Customer order views refresh automatically to show latest status
- Legacy order status values are normalized through migration

---

## Key Technical Areas Completed

| Area | Status | Notes |
|---|---|---|
| Frontend storefront | Done | Public shopping pages are available |
| Product CRUD UI | Done | Admin product screens exist |
| Social auth | Done | Google and Facebook integrated |
| Email auth + OTP | Done | Backend flow and UI implemented |
| Checkout | Done | Order creation is working |
| Stripe integration | Done | Checkout and webhook/return support added |
| Customer dashboard | Done | Orders and profile controls present |
| Admin order status control | Done | Admin can update statuses |
| Customer order tracking | Done | User sees current order state |
| SMTP mail delivery | Needs environment setup | Logic is ready, mail provider config must be valid |

---

## Important Notes

### Mail Delivery

The OTP and welcome mail logic is implemented, but successful delivery still depends on valid SMTP credentials in `.env`.

### Order Status Standardization

Older values like `active`, `completed`, or `cancelled` are now considered legacy values.
The project has been aligned to use only:

- `pending`
- `processing`
- `shipped`
- `delivered`
- `canceled`

---

## Suggested Next Phase

Recommended next development steps:

1. Verify SMTP with a working provider such as Gmail App Password, Brevo, or Mailtrap
2. Add payment-status management in admin if needed
3. Add order timeline/history records
4. Add invoice download feature
5. Add notification system for order status changes
6. Add stronger reporting/analytics on admin dashboard

---

## Summary

The project has moved beyond a simple storefront and now includes a meaningful full-stack flow:

- authentication
- customer order lifecycle
- checkout and payment
- admin order control
- customer status visibility

At this point, the application is in a strong feature-development phase, with the next major focus being environment stabilization, notifications, and production polish.
