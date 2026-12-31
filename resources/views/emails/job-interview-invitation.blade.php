<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Sprachraum interview</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f5fb; color:#1e293b; font-family:Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f2f5fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; background-color:#ffffff; border:1px solid #e1e9f4; border-radius:16px;">
                    <tr>
                        <td style="padding:28px 32px; background-color:#315bd6; border-radius:16px 16px 0 0;">
                            <span style="color:#ffffff; font-size:22px; font-weight:700;">sprachraum</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px 32px;">
                            <h1 style="margin:0 0 20px; color:#172d50; font-size:26px;">Interview details</h1>
                            <p style="font-size:16px; line-height:1.6;">Hello {{ $application->first_name }},</p>
                            <p style="font-size:16px; line-height:1.6;">We would like to invite you to an interview for the {{ $application->job_title }} position.</p>
                            <div style="padding:16px; margin:24px 0; background-color:#f2f6ff; border-radius:10px;">
                                <p style="margin:0 0 12px; font-size:16px; line-height:1.6;"><strong>Date and time:</strong><br>{{ $application->interview_at->setTimezone($application->interview_timezone)->format('d M Y, H:i T') }} ({{ $application->interview_timezone }})</p>
                                <p style="margin:0; font-size:16px; line-height:1.6; white-space:pre-wrap; overflow-wrap:anywhere;"><strong>Meeting details:</strong><br>{{ $application->interview_details }}</p>
                            </div>
                            <p style="font-size:16px; line-height:1.6;">Please reply to this email if you have any questions or the Interview date needs to be rescheduled.</p>
                            <p style="margin:24px 0 0; font-size:15px; line-height:1.6;">Kind regards,<br><strong>The Sprachraum team</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
