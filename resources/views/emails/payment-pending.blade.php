{{-- resources/views/emails/payment-pending.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Pending</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;">
    <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 8px 8px 0 0;">
        <h1 style="margin: 0;">Payment Pending</h1>
    </div>
    
    <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px;">
        <p>Dear {{ $student->first_name }} {{ $student->last_name }},</p>
        
        <p>Thank you for submitting your scholarship application <strong>{{ $reference }}</strong>.</p>
        
        <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;">
            <p style="margin: 0; color: #856404;">
                <strong>⚠️ Payment Pending</strong>
                <br>
                Your application has been received but payment is still pending verification.
            </p>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border: 1px solid #e5e7eb;">
            <h3 style="margin-top: 0;">Payment Details</h3>
            <p><strong>Reference:</strong> {{ $reference }}</p>
            <p><strong>Amount:</strong> $50.00 USD (≈ 30,000 FCFA)</p>
            <p><strong>Method:</strong> {{ ucfirst(str_replace('_', ' ', $payment_method)) }}</p>
            @if($transaction_reference)
                <p><strong>Transaction Reference:</strong> {{ $transaction_reference }}</p>
            @endif
        </div>
        
        <div style="background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #17a2b8;">
            <p style="margin: 0; color: #0c5460;">
                <strong>Next Steps:</strong>
                <br>
                1. Your payment is being verified<br>
                2. You will receive a confirmation email once payment is confirmed<br>
                3. Processing will begin after payment verification
            </p>
        </div>
        
        <p>If you have any questions, please contact our support team.</p>
        
        <p style="margin-top: 30px;">
            Best regards,<br>
            <strong>Scholarship Application Team</strong>
        </p>
    </div>
</body>
</html>