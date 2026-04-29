<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to {{ config('app.name') }}</title>
</head>

<body
    style="margin: 0; padding: 0; background-color: #f4f7f6; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td style="padding: 40px 0;">
                <table align="center" border="0" cellpadding="0" cellspacing="0" width="600"
                    style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                    <tr>
                        <td align="center" style="padding: 10px 0 15px 0; background-color: #3f5f96;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 28px; letter-spacing: 1px;">
                                {{ strtoupper(config('app.name')) }}
                            </h1>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #1a202c; font-size: 24px; margin-top: 0;">Welcome, {{ $user['name'] }}!
                            </h2>
                            <p style="color: #4a5568; font-size: 16px; line-height: 1.6;">
                                We're thrilled to have you here. Your account has been successfully created with the
                                email <strong>{{ $user['email'] }}</strong>.
                                Get started by exploring your new dashboard and setting up your profile.
                            </p>

                            <table border="0" cellpadding="0" cellspacing="0" width="100%"
                                style="margin-top: 30px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ Route('loginPage') }}"
                                            style="background-color: #4c51bf; color: #ffffff; padding: 15px 35px; text-decoration: none; border-radius: 5px; font-weight: bold; display: inline-block; font-size: 16px;">
                                            Login Now
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p
                                style="color: #718096; font-size: 14px; margin-top: 30px; border-top: 1px solid #edf2f7; padding-top: 20px; text-align: center ">
                                If you did not create this account, you can safely ignore this email.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color: #f7fafc; padding: 20px 30px; text-align: center;">
                            <p style="color: #a0aec0; font-size: 12px; margin: 0;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
                                Lahore, Punjab, Pakistan
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>
