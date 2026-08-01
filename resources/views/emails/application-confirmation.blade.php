{{-- resources/views/emails/application-confirmation.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Confirmed</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="margin: 0;">✅ Application Confirmed</h1>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px;">
        <p>Dear {{ $student->first_name }} {{ $student->last_name }},</p>
        
        <div style="background: #d4edda; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #28a745;">
            <p style="margin: 0; color: #155724;">
                <strong>🎉 Payment Verified!</strong>
                <br>
                Your payment has been confirmed and your application is now being processed.
            </p>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #e5e7eb;">
            <h3 style="margin-top: 0;">Application Details</h3>
            <p><strong>Reference:</strong> {{ $reference }}</p>
            <p><strong>Status:</strong> Processing</p>
            <p><strong>Payment Verified:</strong> {{ $payment_verified_at ? $payment_verified_at->format('F d, Y H:i') : 'Just now' }}</p>
        </div>
        
        <div style="background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #17a2b8;">
            <p style="margin: 0; color: #0c5460;">
                <strong>What Happens Next:</strong>
                <br>
                1. Your application will be reviewed by the university<br>
                2. You may be contacted for additional information<br>
                3. You will receive a decision notification
            </p>
        </div>
        
        <p>You can track your application status at any time by logging into your account.</p>
        
        <p style="margin-top: 30px;">
            Best regards,<br>
            <strong>Scholarship Application Team</strong>
        </p>
    </div>
</body>
</html>