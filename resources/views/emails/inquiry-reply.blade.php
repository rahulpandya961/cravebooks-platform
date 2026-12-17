<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #1e293b;">
    <h2>Hello {{ $inquiry->name }},</h2>
    <p>Thank you for contacting CraveBooks. Here is our response to your inquiry:</p>
    <blockquote style="border-left: 4px solid #4f46e5; padding-left: 12px; color: #334155;">
        {{ $replyMessage }}
    </blockquote>
    <p style="font-size: 13px; color: #64748b;">
        <strong>Your original message:</strong><br>
        {{ $inquiry->message }}
    </p>
    <p>Best regards,<br>The CraveBooks Team</p>
</body>
</html>