<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
        .header { background: #4f46e5; color: #fff; padding: 24px 32px; }
        .header h1 { margin: 0; font-size: 20px; }
        .body { padding: 32px; }
        .label { font-size: 12px; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px; }
        .value { font-size: 15px; color: #111827; margin-bottom: 16px; }
        .badge { display: inline-block; background: #ede9fe; color: #4f46e5; padding: 3px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; }
        .footer { background: #f9fafb; padding: 16px 32px; font-size: 12px; color: #9ca3af; border-top: 1px solid #e5e7eb; }
        .btn { display: inline-block; margin-top: 8px; padding: 10px 24px; background: #4f46e5; color: #fff; text-decoration: none; border-radius: 6px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🎓 New Student Registration</h1>
        </div>
        <div class="body">
            <p style="color:#374151; margin-top:0;">A new student has registered on the IELTS Learning Platform.</p>

            <div class="label">Name</div>
            <div class="value">{{ $user->name }}</div>

            <div class="label">Email</div>
            <div class="value">{{ $user->email }}</div>

            <div class="label">Mobile</div>
            <div class="value">{{ $user->country_code ?? '' }} {{ $user->mobile ?? 'N/A' }}</div>

            <div class="label">Registered At</div>
            <div class="value">{{ $user->created_at->format('d M Y, h:i A') }}</div>

            <div class="label">Role</div>
            <div class="value"><span class="badge">{{ ucfirst($user->role) }}</span></div>

            <a href="{{ config('app.url') }}/admin/students" class="btn">View in Admin Panel</a>
        </div>
        <div class="footer">
            This is an automated notification from {{ config('app.name') }}.
        </div>
    </div>
</body>
</html>
