<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report Submitted</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #ffffff; color: #333333; line-height: 1.6;">

<table align="center" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 560px; margin: auto; background-color: #E3F2FD; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
    <tr>
        <td style="padding: 24px 16px;">
            <h2 style="text-align: center; color: #222;">Report Submitted</h2>

            <p style="font-size: 16px; font-weight: bold;">Hi Admin,</p>

            <p style="font-size: 14px;">
                A new report has been submitted by <strong>{{ $realtorName }}</strong> for the lead <strong>{{ $lead->name }}</strong>.
            </p>

            <table width="100%" cellpadding="0" cellspacing="0" style="font-size: 14px; background: #f9f9f9; padding: 16px; border-radius: 6px; border: 1px solid #e2e8f0;">
                <tr>
                    <td><strong>Lead Name:</strong></td>
                    <td>{{ $lead->name }}</td>
                </tr>
                <tr>
                    <td><strong>Lead Type:</strong></td>
                    <td>{{ $lead->lead_type }}</td>
                </tr>
                <tr>
                    <td><strong>Address:</strong></td>
                    <td>{{ $lead->address ?? 'Not Provided' }}</td>
                </tr>
                <tr>
                    <td><strong>Phone:</strong></td>
                    <td>{{ $lead->phone }}</td>
                </tr>
                <tr>
                    <td><strong>Report Type:</strong></td>
                    <td>{{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</td>
                </tr>
                <tr>
                    <td><strong>Contact Time:</strong></td>
                    <td>{{ $contactTime }}</td>
                </tr>
                {{-- <tr>
                    <td><strong>Report Content:</strong></td>
                    <td>{{ $report->report_content }}</td>
                </tr> --}}
            </table>

            <div style="text-align: center; margin: 24px 0;">
                <a href="{{ $loginUrl }}" style="display: inline-block; padding: 12px 20px; background-color: #000; color: #fff; text-decoration: none; border-radius: 5px;">
                    View Report in Dashboard
                </a>
            </div>

            <p style="font-size: 12px; color: #777; text-align: center; border-top: 1px solid #ddd; padding-top: 16px;">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
        </td>
    </tr>
</table>

</body>
</html>
