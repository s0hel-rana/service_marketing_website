<!DOCTYPE html>
<html>
<head>
    <title>New Plan Request</title>
</head>
<body>
    <h2>New Plan Request Received</h2>
    
    <p><strong>Plan:</strong> {{ $planRequest->plan->name }} ({{ $planRequest->billing_period }})</p>
    <p><strong>Price:</strong> ${{ number_format($planRequest->price, 2) }}</p>
    
    <h3>Customer Details:</h3>
    <p><strong>Name:</strong> {{ $planRequest->name }}</p>
    <p><strong>Email:</strong> {{ $planRequest->email }}</p>
    <p><strong>Phone:</strong> {{ $planRequest->phone ?? 'Not provided' }}</p>
    <p><strong>Business:</strong> {{ $planRequest->business_name ?? 'Not provided' }}</p>
    
    @if($planRequest->message)
    <h3>Message:</h3>
    <p>{{ $planRequest->message }}</p>
    @endif
    
    <p>Submitted at: {{ $planRequest->created_at->format('F j, Y g:i a') }}</p>
</body>
</html>