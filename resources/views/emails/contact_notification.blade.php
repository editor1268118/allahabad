<!DOCTYPE html>
<html>
<head>
    <title>New Contact Query</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 8px;">
        <h2 style="color: #2563eb; border-bottom: 2px solid #2563eb; padding-bottom: 10px;">New Contact Query Received</h2>
        <p><strong>Name:</strong> {{ $contact->name }}</p>
        <p><strong>Email:</strong> {{ $contact->email }}</p>
        <p><strong>Phone:</strong> {{ $contact->phone }}</p>
        <p><strong>Message:</strong></p>
        <div style="background: #f9fafb; padding: 15px; border-radius: 4px; border-left: 4px solid #3b82f6;">
            {{ $contact->message }}
        </div>
        <p style="margin-top: 20px; font-size: 0.9em; color: #666;">
            This query was submitted via the contact form on your website.
        </p>
    </div>
</body>
</html>
