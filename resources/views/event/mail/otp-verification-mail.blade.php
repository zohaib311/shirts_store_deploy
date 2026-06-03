<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
</head>

<body style="margin:0;padding:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0">
        <tr>
            <td style="padding:30px 12px;">
                <table width="620" align="center" cellpadding="0" cellspacing="0" border="0"
                    style="max-width:620px;background:#ffffff;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="padding:18px 24px;background:#1e293b;">
                            <h1 style="margin:0;font-size:22px;color:#ffffff;">{{ config('app.name') }}</h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:30px 24px;">
                            <p style="margin:0 0 12px 0;color:#0f172a;font-size:18px;font-weight:700;">
                                OTP Verification
                            </p>

                            <p style="margin:0 0 10px 0;color:#334155;font-size:15px;line-height:1.7;">
                                Hi {{ $payload['name'] ?? 'User' }}, we received a request to verify your account.
                            </p>

                            <p style="margin:0 0 18px 0;color:#334155;font-size:15px;line-height:1.7;">
                                Use the following 6-digit OTP code:
                            </p>

                            <div
                                style="display:inline-block;padding:12px 20px;border-radius:10px;background:#eef2ff;border:1px solid #c7d2fe;color:#312e81;font-size:24px;font-weight:800;letter-spacing:5px;">
                                {{ $payload['otp'] ?? '------' }}
                            </div>

                            <p style="margin:18px 0 8px 0;color:#64748b;font-size:13px;">
                                This OTP expires in 5 minutes. Do not share this code with anyone.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:16px 24px;background:#f8fafc;color:#64748b;font-size:12px;">
                            If this request was not made by you, you can ignore this email.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
