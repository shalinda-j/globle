<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Contact Form Submission</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <h1 style="color: #2c5282;">New Contact Form Submission</h1>

        <p>A new contact form has been submitted on your website.</p>

        <div style="background: #f7fafc; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h2 style="margin-top: 0;">Contact Details</h2>
            <p><strong>Name:</strong> {{ $submission->name }}</p>
            <p><strong>Email:</strong> {{ $submission->email }}</p>
            <p><strong>Phone:</strong> {{ $submission->phone ?? 'Not provided' }}</p>
            <p><strong>Visa Type:</strong> {{ $submission->visa_type ?? 'Not specified' }}</p>
        </div>

        <div style="background: #f7fafc; padding: 20px; border-radius: 8px; margin: 20px 0;">
            <h2 style="margin-top: 0;">Message</h2>
            <p>{{ $submission->message }}</p>
        </div>

        <p style="color: #666; font-size: 12px;">
            Submitted on: {{ $submission->created_at->format('F j, Y g:i a') }}
        </p>
    </div>
</body>
</html>