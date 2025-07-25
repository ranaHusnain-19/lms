<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lead Unassigned</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #ffffff; color: #333333; line-height: 1.6;">

    <table align="center" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 560px; margin: auto; background-color: #FFEAEA; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 24px 16px;">

                <h2 style="text-align: center; color: #cc0000;">Lead Unassigned</h2>

                <p style="font-size: 16px; font-weight: bold; margin-bottom: 16px;">Hi {{ $realtorName }},</p>

                <p style="font-size: 14px; margin-bottom: 16px;">
                    A lead that was previously assigned to you has now been unassigned. Below are the details for your reference.
                </p>

                <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px; background: #fefefe; padding: 16px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <tr>
                        <td><strong>Name:</strong></td>
                        <td>{{ $lead->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Type:</strong></td>
                        <td>{{ $lead->lead_type }}</td>
                    </tr>
                    <tr>
                        <td><strong>Address:</strong></td>
                        <td>{{ $lead->address ?? 'Not provided' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Phone:</strong></td>
                        <td>{{ $lead->phone }}</td>
                    </tr>
                    <tr>
                        <td><strong>Appointment:</strong></td>
                        <td>{{ $appointmentTime }}</td>
                    </tr>
                </table>

                <div style="text-align: center; margin: 24px 0;">
                    <a href="{{ $loginUrl }}" style="display: inline-block; padding: 12px 20px; background-color: #000; color: #fff; text-decoration: none; border-radius: 5px;">Login to View Your Leads</a>
                </div>

                <p style="font-size: 12px; color: #777; text-align: center; border-top: 1px solid #ddd; padding-top: 16px;">
                    &copy; {{ date('Y') }}
                    <a href="https://bestamericanhomes.com" style="color: #f59e0b; text-decoration: none;" target="_blank">
                        <strong>Best American Homes</strong>
                    </a> — Powered by 
                    <span style="color: #1d4ed8;">{{ config('app.name') }}</span>. All rights reserved.
                    <br>
                    Developed by:
                    <a href="https://www.linkedin.com/in/muhammad-husnain-2285901a1" style="color: #6b7280; text-decoration: none;" target="_blank">
                        Engr. Husnain
                    </a>
                </p>

            </td>
        </tr>
    </table>

</body>
</html>
