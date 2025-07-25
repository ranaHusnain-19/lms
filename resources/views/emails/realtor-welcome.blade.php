<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Realtor</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #ffffff; color: #333333; line-height: 1.6;">

    <table align="center" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 560px; margin: auto; background-color: #E3F2FD; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 24px 16px;">

                <h2 style="text-align: center; color: #222;">Thank You for Trusting Us</h2>

                <p style="font-size: 16px; font-weight: bold; margin-bottom: 16px;">Hi {{ $name }},</p>

                <p style="font-size: 14px; margin-bottom: 16px;">
                    Welcome to RepBond LMS!
                </p>

                <p style="font-size: 14px; margin-bottom: 16px;">
                    Your Realtor account is now active. We're excited to have you on board.
                </p>


                <p style="font-size: 14px; margin-bottom: 16px;">
                    Here are your login details to access your dashboard and manage your leads.
                </p>

                <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px; background: #f9f9f9; padding: 16px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Password:</strong></td>
                        <td>{{ $password }}</td>
                    </tr>
                </table>

                <div style="text-align: center; margin: 24px 0;">
                    <a href="{{ $loginUrl }}" style="display: inline-block; padding: 12px 20px; background-color: #000; color: #fff; text-decoration: none; border-radius: 5px;">Login Now</a>
                </div>

                <p style="font-size: 12px; color: #777; text-align: center; border-top: 1px solid #ddd; padding-top: 16px;">
                    &copy; {{ date('Y') }} 
                    <a href="https://bestamericanhomes.com" style="color: #f59e0b; text-decoration: none;">
                        <strong>Best American Homes</strong>
                    </a> — Powered by 
                    <span style="color: #60a5fa; font-weight: bold;">
                        {{ config('app.name') }}
                    </span>. All rights reserved.
                </p>

                <p style="font-size: 10px; color: #6b7280; text-align: center; margin-top: 4px;">
                    Developed by: 
                    <a href="https://www.linkedin.com/in/muhammad-husnain-2285901a1" target="_blank" style="color: #1d4ed8; text-decoration: none;">
                        <strong>Engr. Husnain</strong>
                    </a>
                </p>
                 
            </td>
        </tr>
    </table>

</body>
</html>
