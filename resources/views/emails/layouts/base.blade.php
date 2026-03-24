<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f7fafc; margin: 0; padding: 20px; line-height: 1.6; color: #4a5568; }
        .wrapper { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .header { background-color: #1e3a5f; padding: 30px; text-align: center; }
        .header h1 { color: #ffffff; margin: 0; font-size: 24px; letter-spacing: 1px; }
        .content { padding: 40px; }
        .footer { padding: 20px; text-align: center; font-size: 12px; color: #a0aec0; background-color: #f8fafc; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; border-bottom: 2px solid #edf2f7; padding: 12px; color: #2d3748; font-size: 14px; }
        td { border-bottom: 1px solid #edf2f7; padding: 12px; color: #4a5568; font-size: 14px; }
        .btn { display: inline-block; padding: 12px 24px; background-color: #1e3a5f; color: #ffffff !important; text-decoration: none; border-radius: 6px; margin-top: 20px; font-weight: bold; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 99px; font-size: 12px; font-weight: 600; text-transform: uppercase; }
        .badge-pending { background-color: #edf2f7; color: #4a5568; }
        .badge-confirmed { background-color: #ebf8ff; color: #2b6cb0; }
        .badge-dispatched { background-color: #fffaf0; color: #9c4221; }
        .badge-delivered { background-color: #f0fff4; color: #276749; }
        .badge-cancelled { background-color: #fff5f5; color: #9b2c2c; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <h1>ISDN Distribution</h1>
        </div>
        <div class="content">
            @yield('content')
        </div>
        <div class="footer">
            <p>&copy; {{ date('Y') }} ISDN Distribution Network. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
