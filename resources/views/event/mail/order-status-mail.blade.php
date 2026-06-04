<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Update</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="padding:30px 12px;">
                <table width="620" align="center" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:620px;background:#ffffff;border-radius:12px;overflow:hidden;">

                    {{-- Header --}}
                    <tr>
                        <td style="padding:18px 24px;background:#1e293b;">
                            <h1 style="margin:0;font-size:22px;color:#ffffff;">{{ config('app.name') }}</h1>
                        </td>
                    </tr>

                    {{-- Status banner --}}
                    @php
                        $bannerColor = match($order->order_status) {
                            'shipped'     => '#0ea5e9',
                            'delivered'   => '#22c55e',
                            'canceled'    => '#ef4444',
                            'processing'  => '#f59e0b',
                            default       => '#6366f1',
                        };
                        $statusLabel = match($order->order_status) {
                            'shipped'     => 'Your order is on its way!',
                            'delivered'   => 'Your order has been delivered.',
                            'canceled'    => 'Your order has been canceled.',
                            'processing'  => 'Your order is being processed.',
                            default       => 'Your order status has been updated.',
                        };
                    @endphp
                    <tr>
                        <td style="padding:16px 24px;background:{{ $bannerColor }};">
                            <p style="margin:0;font-size:16px;font-weight:700;color:#ffffff;">
                                {{ $statusLabel }}
                            </p>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:28px 24px 0;">
                            <p style="margin:0 0 16px;color:#334155;font-size:15px;line-height:1.7;">
                                Hi {{ $order->full_name }}, here is an update on your order.
                            </p>

                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;padding:16px;">
                                <tr>
                                    <td style="padding:8px 16px;">
                                        <p style="margin:0;font-size:13px;color:#64748b;">Order Number</p>
                                        <p style="margin:4px 0 0;font-size:16px;font-weight:700;color:#1e293b;letter-spacing:1px;">
                                            {{ $order->order_number }}
                                        </p>
                                    </td>
                                    <td style="padding:8px 16px;">
                                        <p style="margin:0;font-size:13px;color:#64748b;">Status</p>
                                        <p style="margin:4px 0 0;font-size:15px;font-weight:700;"
                                            style="color:{{ $bannerColor }}">
                                            {{ ucfirst($order->order_status) }}
                                        </p>
                                    </td>
                                    <td style="padding:8px 16px;">
                                        <p style="margin:0;font-size:13px;color:#64748b;">Total</p>
                                        <p style="margin:4px 0 0;font-size:16px;font-weight:700;color:#4f46e5;">
                                            ${{ number_format($order->total_amount, 2) }}
                                        </p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Shipped-specific message --}}
                    @if($order->order_status === 'shipped')
                    <tr>
                        <td style="padding:20px 24px 0;color:#334155;font-size:14px;line-height:1.7;">
                            Your package is on its way. Please allow a few business days for delivery.
                            You'll receive another email once it has been delivered.
                        </td>
                    </tr>
                    @endif

                    {{-- Delivered-specific message --}}
                    @if($order->order_status === 'delivered')
                    <tr>
                        <td style="padding:20px 24px 0;color:#334155;font-size:14px;line-height:1.7;">
                            We hope you love your order! If you have any issues please reply to this email.
                        </td>
                    </tr>
                    @endif

                    {{-- Canceled-specific message --}}
                    @if($order->order_status === 'canceled')
                    <tr>
                        <td style="padding:20px 24px 0;color:#334155;font-size:14px;line-height:1.7;">
                            Your order has been canceled. If a payment was made, a refund will be processed
                            within 5–10 business days. If you have questions, reply to this email.
                        </td>
                    </tr>
                    @endif

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:28px 24px 16px;color:#94a3b8;font-size:12px;">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
