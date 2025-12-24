<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to GenZ Marketing</title>

    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333333;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #321a59;
            padding: 30px;
            text-align: center;
        }
        .header-logo {
            max-width: 180px;
        }
        .hero {
            padding: 40px 30px;
            text-align: center;
            background: linear-gradient(135deg, #321a59 0%, #4b2c82 100%);
            color: #ffffff;
        }
        .hero h1 {
            margin: 0;
            font-size: 24px;
            letter-spacing: 1px;
        }
        .content {
            padding: 35px 30px;
            line-height: 1.6;
        }
        .package-badge {
            display: inline-block;
            background-color: #ff7a6a;
            color: #ffffff;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 20px;
        }
        .details-box {
            background-color: #f9f9f9;
            border-left: 4px solid #321a59;
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 8px 8px 0;
            font-size: 14px;
        }
        .profile-section {
            display: flex;
            padding: 30px;
            background-color: #f0edf5;
            gap: 20px;
        }
        .profile-card {
            flex: 1;
            text-align: center;
            font-size: 12px;
            margin: 0 auto;
        }
        .profile-card img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid #321a59;
        }
        .footer {
            background-color: #1a1a1a;
            color: #ffffff;
            padding: 30px;
            text-align: center;
            font-size: 12px;
        }
        .btn {
            background-color: #ff7a6a;
            color: #ffffff !important;
            padding: 15px 30px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
            display: inline-block;
            margin-top: 20px;
        }
    </style>
</head>

<body>
<div class="container">

    {{-- Header --}}
    <div class="header">
        <img src="https://newsite.genzmarketing.xyz/assets/images/genz_white_log.png"
             alt="GenZ Marketing"
             class="header-logo">
    </div>

    {{-- Hero --}}
    <div class="hero">
        <h1>Let’s build something great 🚀</h1>
    </div>

    {{-- Content --}}
    <div class="content">

        <div class="package-badge">
            Service Interest:
            {{ $data->item?->name ?? $data->item?->title }}
        </div>

        <p>
            Hi <strong>{{ $data->name }}</strong>,
        </p>

        <p>
            Thanks for reaching out to <strong>GenZ Marketing</strong>!
            We’ve received your project request and our team is already reviewing
            your details to see how we can best support your growth.
        </p>

        <div class="details-box">
            <strong>Project Summary</strong><br>
            <strong>Website:</strong>
            {{ $data->website ?? 'N/A' }}<br>
            <strong>Budget Range:</strong>
            {{ $data->budget ?? 'N/A' }}<br>
            <strong>Message:</strong><br>
            <em>"{{ $data->message }}"</em>
            <p>
                <small>
                    Submitted at:
                    {{ $data->created_at
                        ->setTimezone($data->timezone ?? config('app.timezone'))
                        ->format('F j, Y g:i a') }}
                </small>
            </p>
        </div>

        <p>
            <strong>What happens next?</strong><br>
            One of our growth partners will reach out to you within
            <strong>24 hours</strong> to schedule a discovery call.
        </p>

        <div style="text-align:center;">
            <a href="https://newsite.genzmarketing.xyz/contacts" class="btn">
                Book a Quick Call Now
            </a>
        </div>
    </div>

    {{-- Team --}}
    <div class="profile-section">
        <div class="profile-card">
            <img src="https://timerni.com/assets/uploads/team_member/member-1646829475.png"
                 alt="Dr Shah Siddiqui">
            <p>
                <strong>Dr. Shah Siddiqui</strong><br>
                Founder & CEO
            </p>
        </div>

        <div class="profile-card">
            <img src="https://timerni.com/assets/uploads/team_member/member-1755074258.png"
                 alt="Ross Alexander">
            <p>
                <strong>Ross Alexander</strong><br>
                Commercial Growth Partner
            </p>
        </div>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>
            Associated with <strong>Time Research & Innovation</strong>
        </p>
        <p>
            +44 (0) 755 482 3078 | partners@timerni.com
        </p>
        <img src="https://newsite.genzmarketing.xyz/assets/images/Tri_logo.png"
             alt="Tri Logo"
             class="header-logo" style="max-width: 55px">
    </div>

</div>
</body>
</html>
