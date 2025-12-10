<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f7f7f7; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0" style="max-width:600px; margin:auto; background:white; border-radius:8px; padding:20px;">
        <tr>
            <td>
                <h2 style="color:#333;">Hello {{ $calendar->user_name }},</h2>

                <p>Thank you for your booking request!</p>

                <h3 style="margin-top:25px;">Your Details:</h3>
                <p>
                    <strong>Email:</strong> {{ $calendar->user_email }} <br>
                    <strong>Phone:</strong> {{ $calendar->user_phone ?? 'N/A' }} <br>
                    <strong>LinkedIn:</strong> {{ $calendar->user_linkedin ?? 'N/A' }} <br>
                    <strong>Website:</strong> {{ $calendar->user_website ?? 'N/A' }}
                </p>

                <h3 style="margin-top:25px;">Message:</h3>
                <p>{{ $calendar->message ?? 'No message provided.' }}</p>

                <p><strong>Date:</strong> {{ $calendar->created_at->format('F j, Y g:i a') }}</p>

                <br>

                <p>We will get back to you soon.</p>

                <p style="margin-top:20px;">Thanks,<br>
                <strong>Timerni Teams</strong></p>
            </td>
        </tr>
    </table>

</body>
</html>
