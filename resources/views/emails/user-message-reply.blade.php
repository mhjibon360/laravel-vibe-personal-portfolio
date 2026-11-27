<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $replySubject }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h2 style="margin-bottom: 20px;">{{ $replySubject }}</h2>
        <div style="margin-bottom: 30px;">
            {!! nl2br(e($replyMessage)) !!}
        </div>
        <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">
        <p style="font-size: 13px; color: #777;">
            <strong>In response to your message:</strong><br>
            <em>"{{ \Illuminate\Support\Str::limit($userMessage->message, 200) }}"</em>
        </p>
    </div>
</body>
</html>
