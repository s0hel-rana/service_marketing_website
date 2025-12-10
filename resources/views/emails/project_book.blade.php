<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Project Booking Request</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6;">
    <h2>Project : {{ $data->item?->title ?? $data->item?->name ?? 'N/A' }}</h2>

    <p><strong>Section :</strong> {{ class_basename($data->item_type) ?? 'N/A' }}</p>
    <p><strong>Budget :</strong> {{ $data->budget ?? 'N/A' }}</p>

    <h3>Customer Details:</h3>
    <p><strong>Name :</strong> {{ $data['name'] }}</p>
    <p><strong>Email :</strong> {{ $data['email'] }}</p>
    <p><strong>Phone :</strong> {{ $data['phone'] }}</p>
    <p><strong>LinkedIn :</strong> {{ $data['linkedin'] ?? 'N/A' }}</p>
    <p><strong>Website :</strong> {{ $data['website'] ?? 'N/A' }}</p>

    @if(!empty($data['message']))
        <h3>Message:</h3>
        <p>{{ $data['message'] }}</p>
    @endif

    <hr>
    <p><small>Submitted at: {{ now()->format('F j, Y g:i a') }}</small></p>
</body>
</html>
