{{-- resources/views/emails/application-status-update.blade.php --}}
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status Update</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: {{ $status === 'Accepted' ? '#28a745' : ($status === 'Rejected' ? '#dc3545' : '#17a2b8') }}; color: white; padding: 20px; text-align: center; border-radius: 8px 8px 0 0;">
            <h1 style="margin: 0;">Application Status Update</h1>
        </div>
        
        <div style="background: #f8f9fa; padding: 30px; border-radius: 0 0 8px 8px;">
            <p>Dear {{ $student->first_name }} {{ $student->last_name }},</p>
            
            <p>We wanted to inform you that your scholarship application <strong>{{ $application->application_reference }}</strong> has been updated.</p>
            
            <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid {{ $status === 'Accepted' ? '#28a745' : ($status === 'Rejected' ? '#dc3545' : '#17a2b8') }};">
                <h3 style="margin-top: 0;">Application Details</h3>
                <p><strong>Reference Number:</strong> {{ $application->application_reference }}</p>
                <p><strong>Status:</strong> {{ $status }}</p>
                <p><strong>University:</strong> {{ $application->university->university_name ?? 'N/A' }}</p>
                <p><strong>Updated On:</strong> {{ $application->updated_at->format('F d, Y H:i') }}</p>
            </div>
            
            @if($feedback)
                <div style="background: #fff3cd; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #ffc107;">
                    <p style="margin: 0; color: #856404;">
                        <strong>University Feedback:</strong>
                        <br>
                        {{ $feedback }}
                    </p>
                </div>
            @endif
            
            <div style="background: #d1ecf1; padding: 15px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #17a2b8;">
                <p style="margin: 0; color: #0c5460;">
                    <strong>Next Steps:</strong>
                    <br>
                    @if($status === 'Accepted')
                        • Congratulations on your acceptance!<br>
                        • Please prepare any additional documents if required<br>
                        • The university will contact you for further steps
                    @elseif($status === 'Rejected')
                        • Don't be discouraged! Explore other scholarship opportunities<br>
                        • Review the feedback provided by the university<br>
                        • Consider improving your application for future opportunities
                    @else
                        • Your application is currently under review<br>
                        • You will be notified of any updates<br>
                        • Please check your dashboard for more details
                    @endif
                </p>
            </div>
            
            <p>You can view your application details at any time by logging into your account.</p>
            
            <p style="margin-top: 30px;">
                Best regards,<br>
                <strong>Scholarship Application Team</strong>
            </p>
            
            <hr style="border: 1px solid #ddd; margin: 20px 0;">
            
            <p style="font-size: 12px; color: #666; text-align: center;">
                This is an automated message. Please do not reply to this email.
            </p>
        </div>
    </div>
</body>
</html>