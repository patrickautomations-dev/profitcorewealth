<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Investment</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            background: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #123754, #1c4b73);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .content {
            padding: 30px;
        }
        .user-info,
        .investment-info {
            background: #f0f6fb;
            border-left: 4px solid #123754;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .footer {
            background: #f9fafb;
            padding: 20px;
            text-align: center;
            color: #6b7280;
            font-size: 12px;
        }
        .button {
            background: #123754;
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            display: inline-block;
            margin: 20px 0;
            border-radius: 5px;
        }
        .amount {
            font-size: 24px;
            font-weight: bold;
            color: #123754;
        }
        .alert-box {
            background: #ecfdf5;
            border-left: 4px solid #10b981;
            padding: 12px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        @include('emails.partials.logo')
        <div class="header">
            <h1>New Investment Received</h1>
            <p>A user has just invested on {{ config('app.name') }}</p>
        </div>

        <div class="content">
            <div class="alert-box">
                A new investment has taken place and the position is now active.
            </div>

            <div class="user-info">
                <strong>Investor Details:</strong><br><br>
                <strong>Name:</strong> {{ $user->name }}<br>
                <strong>Email Address:</strong> {{ $user->email }}<br>
                <strong>User ID:</strong> #{{ $user->id }}<br>
                <strong>Phone:</strong> {{ $user->phone ?? 'Not provided' }}<br>
                <strong>Country:</strong> {{ $user->country ?? 'Not provided' }}
            </div>

            <div class="investment-info">
                <strong>Investment Details:</strong><br><br>
                <strong>Plan:</strong> {{ $investment->plan_name }}<br>
                <strong>Amount Invested:</strong> <span class="amount">${{ number_format($investment->amount, 2) }}</span><br>
                <strong>ROI:</strong> {{ $investment->roi }}%<br>
                <strong>Expected Return:</strong> ${{ number_format($investment->expected_return, 2) }}<br>
                <strong>Duration:</strong> {{ $investment->duration }}<br>
                <strong>Start Date:</strong> {{ \Carbon\Carbon::parse($investment->start_date)->format('F j, Y g:i A') }}<br>
                <strong>End Date:</strong> {{ \Carbon\Carbon::parse($investment->end_date)->format('F j, Y') }}<br>
                <strong>Status:</strong> <span style="color: #10b981;">Active</span>
            </div>

            <div style="text-align: center;">
                <a href="{{ url('/admin/investments') }}" class="button">View All Investments</a>
            </div>

            <p style="color: #6b7280; font-size: 12px; margin-top: 20px;">
                This is an automated notification from {{ config('app.name') }}.
            </p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. Admin Notification</p>
            <p>New Investment Activity</p>
        </div>
    </div>
</body>
</html>
