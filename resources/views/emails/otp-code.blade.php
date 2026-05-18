<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
</head>
<body style="font-family: Arial, sans-serif; background: #f8fafc; color: #0f172a; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border-radius: 16px; padding: 32px; border: 1px solid #e2e8f0;">
        <p style="font-size: 13px; color: #475569; margin: 0 0 8px;">SIAKAD Kampus</p>
        <h1 style="font-size: 24px; margin: 0 0 16px;">{{ $title }}</h1>
        <p style="font-size: 15px; line-height: 1.7; margin: 0 0 20px;">
            {{ $messageBody }}
        </p>
        <div style="padding: 18px; border-radius: 14px; background: #0f172a; color: #ffffff; text-align: center; font-size: 32px; font-weight: 700; letter-spacing: 8px;">
            {{ $code }}
        </div>
        <p style="font-size: 14px; color: #475569; margin: 20px 0 0;">
            Kode ini berlaku selama {{ $minutesToExpire }} menit dan hanya boleh digunakan satu kali.
        </p>
    </div>
</body>
</html>
