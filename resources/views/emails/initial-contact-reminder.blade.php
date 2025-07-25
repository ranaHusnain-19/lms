<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Initial Contact Report Reminder</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #ffffff; color: #333333; line-height: 1.6;">
    <!-- Email Container -->
    <table align="center" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 560px; margin: auto; background-color: #E3F2FD; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        <tr>
            <td style="padding: 24px 16px;">
                                
                <!-- Header -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="font-size: 22px; font-weight: 700; color: #1a202c; text-align: center; padding-bottom: 16px;">
                            Initial Contact Report Reminder
                        </td>
                    </tr>
                </table>

                <!-- Greeting -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="font-size: 16px; font-weight: bold; color: #4a5568; padding-bottom: 12px;">
                            Hi {{ $realtorName }},
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 14px; color: #4a5568; padding-bottom: 16px;">
                            You have not yet submitted the initial contact report for the following lead. Please complete and submit the report at your earliest convenience.
                        </td>
                    </tr>
                </table>

                <!-- Lead Details Card -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #fff; border-radius: 6px; padding: 16px; margin-bottom: 16px; border: 1px solid #e2e8f0;">
                    <tr>
                        <td style="font-size: 16px; font-weight: 600; color: #1a202c; text-align: center; padding-bottom: 12px;">
                            Lead Details
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="font-size: 13px; color: #4a5568;">
                                <tr>
                                    <td style="width: 35%; font-weight: 600; padding: 8px; border-bottom: 1px solid #e2e8f0;">Name</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $lead->name }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; padding: 8px; border-bottom: 1px solid #e2e8f0;">Type</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $lead->lead_type }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; padding: 8px; border-bottom: 1px solid #e2e8f0;">Address</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $lead->address ?? 'Not specified' }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; padding: 8px; border-bottom: 1px solid #e2e8f0;">Phone</td>
                                    <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $lead->phone }}</td>
                                </tr>
                                <tr>
                                    <td style="font-weight: 600; padding: 8px;">Appointment Time</td>
                                    <td style="padding: 8px;">{{ $appointmentTime }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <!-- Call to Action -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="text-align: center; padding: 16px 0;">
                            <a href="{{ $loginUrl }}" style="display: inline-block; padding: 10px 20px; background-color: #000; color: #ffffff; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: 600; transition: background-color 0.2s;">
                                Submit Your Report
                            </a>
                        </td>
                    </tr>
                </table>

                <!-- Footer -->
                <table width="100%" cellpadding="0" cellspacing="0" border="0">
                    <tr>
                        <td style="font-size: 12px; color: #6b7280; text-align: center; padding-top: 10px; border-top: 1px solid #e2e8f0;">
                            &copy; {{ date('Y') }} 
                            <a href="https://bestamericanhomes.com" style="color: #f59e0b; text-decoration: none;" target="_blank">
                                <strong>Best American Homes</strong>
                            </a> — Powered by 
                            <span style="color: #1d4ed8;">{{ config('app.name') }}</span>. All rights reserved.
                            <br>
                            <span style="display: block; margin-top: 4px;">
                                Developed by: 
                                <a href="https://www.linkedin.com/in/muhammad-husnain-2285901a1" target="_blank" style="color: #6b7280; text-decoration: none;">
                                    <strong>Engr. Husnain</strong>
                                </a>
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>