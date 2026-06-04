<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmed</title>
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

                    {{-- Greeting --}}
                    <tr>
                        <td style="padding:28px 24px 0;">
                            <p style="margin:0 0 6px;color:#0f172a;font-size:18px;font-weight:700;">
                                Order Confirmed!
                            </p>
                            <p style="margin:0 0 16px;color:#334155;font-size:15px;line-height:1.7;">
                                Hi {{ $order->full_name }}, thank you for your order. We've received it and will
                                process it shortly.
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
                                        <p style="margin:0;font-size:13px;color:#64748b;">Payment Method</p>
                                        <p style="margin:4px 0 0;font-size:15px;font-weight:600;color:#1e293b;">
                                            {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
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

                    {{-- Items --}}
                    <tr>
                        <td style="padding:24px 24px 0;">
                            <p style="margin:0 0 12px;font-size:15px;font-weight:700;color:#0f172a;">Items Ordered</p>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0">
                                @foreach ((array) $order->cart_payload as $item)
                                <tr>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#334155;font-size:14px;">
                                        {{ $item['name'] ?? 'Item' }}
                                        <span style="color:#94a3b8;"> &times; {{ $item['quantity'] ?? 1 }}</span>
                                    </td>
                                    <td style="padding:8px 0;border-bottom:1px solid #f1f5f9;color:#1e293b;font-size:14px;font-weight:600;text-align:right;">
                                        ${{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}
                                    </td>
                                </tr>
                                @endforeach
                                <tr>
                                    <td style="padding:12px 0 0;font-size:15px;font-weight:700;color:#0f172a;">Total</td>
                                    <td style="padding:12px 0 0;font-size:15px;font-weight:700;color:#4f46e5;text-align:right;">
                                        ${{ number_format($order->total_amount, 2) }}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Delivery Address --}}
                    <tr>
                        <td style="padding:24px 24px 0;">
                            <p style="margin:0 0 8px;font-size:15px;font-weight:700;color:#0f172a;">Delivery Address</p>
                            <p style="margin:0;color:#334155;font-size:14px;line-height:1.8;">
                                {{ $order->address }}<br>
                                {{ $order->city }}, {{ $order->country }}
                                @if($order->postal_code) &nbsp;{{ $order->postal_code }}@endif
                            </p>
                        </td>
                    </tr>

                    {{-- Footer note --}}
                    <tr>
                        <td style="padding:24px;color:#64748b;font-size:13px;line-height:1.7;">
                            You will receive another email when your order ships. If you have any questions, reply to
                            this email.
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 24px;background:#f8fafc;color:#94a3b8;font-size:12px;">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
