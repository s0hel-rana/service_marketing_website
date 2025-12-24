<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>New Project Lead</title>
</head>

<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; border: 1px solid #ddd; padding: 20px; border-radius: 8px;">

        <h2 style="color: #321a59; border-bottom: 2px solid #ff7a6a; padding-bottom: 10px;">
            🔥 New Project Lead:
            {{ $data->item?->name ?? ($data->item?->title ?? 'N/A') }}
        </h2>

        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px;">
            <tr style="background-color: #f2f2f2;">
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Full Name</td>
                <td style="padding: 10px; border: 1px solid #ddd;">{{ $data->name }}</td>
            </tr>

            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Email</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    <a href="mailto:{{ $data->email }}">{{ $data->email }}</a>
                </td>
            </tr>

            <tr style="background-color: #f2f2f2;">
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Phone / WhatsApp</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    {{ $data->phone ?? 'N/A' }}
                </td>
            </tr>

            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">LinkedIn</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    @if ($data->linkedin)
                        <a href="{{ $data->linkedin }}" target="_blank">View Profile</a>
                    @else
                        N/A
                    @endif
                </td>
            </tr>

            <tr style="background-color: #f2f2f2;">
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Website</td>
                <td style="padding: 10px; border: 1px solid #ddd;">
                    @if ($data->website)
                        <a href="{{ $data->website }}" target="_blank">{{ $data->website }}</a>
                    @else
                        N/A
                    @endif
                </td>
            </tr>

            <tr>
                <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold;">Budget</td>
                <td style="padding: 10px; border: 1px solid #ddd; color: #d32f2f; font-weight: bold;">
                    {{ $data->budget ?? 'N/A' }}
                </td>
            </tr>
        </table>

        <h3 style="margin-top: 25px; color: #321a59;">Project Details</h3>

        <p style="background: #fff8f7; padding: 15px; border-radius: 5px; border: 1px dashed #ff7a6a;">
            {{ $data->message ?? 'No message provided.' }}
        </p>

        <p style="font-size: 11px; color: #777; margin-top: 30px;">
            Submitted at:
            {{ $data->created_at->setTimezone($data->timezone ?? config('app.timezone'))->format('F j, Y g:i a') }}
        </p>

    </div>
</body>

</html>
