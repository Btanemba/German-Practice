<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('messages.jobs_confirmation_subject') }}</title>
</head>
<body style="margin:0; padding:0; background-color:#f2f5fb; color:#1e293b; font-family:Arial, Helvetica, sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f2f5fb;">
        <tr>
            <td align="center" style="padding:32px 16px;">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:600px; background-color:#ffffff; border:1px solid #e1e9f4; border-radius:16px;">
                    <tr>
                        <td style="padding:28px 32px; background-color:#315bd6; border-radius:16px 16px 0 0;">
                            <span style="color:#ffffff; font-size:22px; font-weight:700; letter-spacing:-0.5px;">sprachraum</span>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:36px 32px 32px;">
                            <h1 style="margin:0 0 20px; color:#172d50; font-size:26px; line-height:1.25;">{{ __('messages.jobs_confirmation_heading') }}</h1>
                            <p style="margin:0 0 14px; font-size:16px; line-height:1.6; word-break:break-word;">{{ __('messages.jobs_confirmation_greeting', ['name' => $application->first_name]) }}</p>
                            <p style="margin:0 0 14px; color:#586b83; font-size:16px; line-height:1.6; word-break:break-word;">{{ __('messages.jobs_confirmation_body', ['job' => $application->job_title]) }}</p>
                            <p style="margin:0 0 24px; color:#586b83; font-size:16px; line-height:1.6;">{{ __('messages.jobs_confirmation_next') }}</p>
                            <p style="margin:0; font-size:15px; line-height:1.6;">{{ __('messages.jobs_confirmation_closing') }}<br><strong>{{ __('messages.jobs_confirmation_signature') }}</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
