<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New job application</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f5fb; color:#1e293b; font-family:Arial, Helvetica, sans-serif;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">A new job application is ready to review.</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f2f5fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; background-color:#ffffff; border:1px solid #e1e9f4; border-radius:16px;">
                    <tr>
                        <td style="padding:28px 32px; background-color:#315bd6; border-radius:16px 16px 0 0;">
                            <span style="color:#ffffff; font-size:22px; font-weight:700; letter-spacing:-0.5px;">sprachraum</span>
                            <span style="display:block; margin-top:6px; color:#dce7ff; font-size:12px; font-weight:600; letter-spacing:1px; text-transform:uppercase;">Hiring notification</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px 20px;">
                            <span style="display:inline-block; padding:7px 12px; border-radius:20px; background-color:#eaf1ff; color:#315bd6; font-size:12px; font-weight:700;">NEW APPLICATION</span>
                            <h1 style="margin:20px 0 12px; color:#172d50; font-size:26px; line-height:1.25;">Someone would like to join your team.</h1>
                            <p style="margin:0; color:#586b83; font-size:16px; line-height:1.6;">A new application has been submitted for the following position:</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 32px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f6f9ff; border:1px solid #e1eafa; border-radius:12px;">
                                <tr>
                                    <td style="padding:18px 20px;">
                                        <span style="display:block; margin-bottom:6px; color:#71839b; font-size:12px; font-weight:700; text-transform:uppercase;">Position</span>
                                        <strong style="color:#172d50; font-size:17px; line-height:1.4; word-break:break-word;">{{ $application->job_title }}</strong>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px 32px;">
                            <a href="{{ route('job-application.show', $application->id) }}" style="display:inline-block; padding:14px 22px; border-radius:10px; background-color:#315bd6; color:#ffffff; font-size:14px; font-weight:700; text-decoration:none;">Review application &rarr;</a>
                            <p style="margin:20px 0 0; color:#71839b; font-size:13px; line-height:1.6;">Sign in to the admin panel to view the application and download the CV.</p>
                        </td>
                    </tr>
                </table>
                <p style="margin:20px 0 0; color:#8a99ac; font-size:12px; line-height:1.5;">Sprachraum &middot; Job applications</p>
            </td>
        </tr>
    </table>
</body>
</html>
