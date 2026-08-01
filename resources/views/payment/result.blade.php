@extends('layouts.app')

@section('title', 'Payment Result')

@section('content')
<div class="result-container">
    <div class="result-card">
        <!-- Success State -->
        @if($status === 'success')
        <div class="result-icon success">
            <div class="icon-circle">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="success-sparkles">
                <i class="fas fa-star sparkle s1"></i>
                <i class="fas fa-star sparkle s2"></i>
                <i class="fas fa-star sparkle s3"></i>
                <i class="fas fa-star sparkle s4"></i>
            </div>
        </div>
        
        <h1 class="result-title text-success">Payment Successful! 🎉</h1>
        <p class="result-subtitle">Your scholarship application has been submitted successfully.</p>
        
        <div class="result-details">
            <div class="detail-card success-card">
                <div class="detail-item">
                    <i class="fas fa-check-circle text-success"></i>
                    <div>
                        <span class="detail-label">Payment Status</span>
                        <span class="detail-value">Verified & Completed</span>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-hashtag text-primary"></i>
                    <div>
                        <span class="detail-label">Transaction Reference</span>
                        <span class="detail-value reference-value">{{ $reference }}</span>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-file-alt text-info"></i>
                    <div>
                        <span class="detail-label">Application Status</span>
                        <span class="detail-value">Processing</span>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-envelope text-warning"></i>
                    <div>
                        <span class="detail-label">Confirmation Email</span>
                        <span class="detail-value">Sent to your registered email</span>
                    </div>
                </div>
            </div>

            <div class="info-box success-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>What happens next?</strong>
                    <ol class="next-steps">
                        <li>Your application will be reviewed by the university</li>
                        <li>You may be contacted for additional information</li>
                        <li>You'll receive a notification once a decision is made</li>
                    </ol>
                </div>
            </div>
        </div>

        @elseif($status === 'failed')
        <!-- Failed State -->
        <div class="result-icon failed">
            <div class="icon-circle">
                <i class="fas fa-times-circle"></i>
            </div>
        </div>
        
        <h1 class="result-title text-danger">Payment Failed</h1>
        <p class="result-subtitle">We couldn't process your payment. Please try again.</p>
        
        <div class="result-details">
            <div class="detail-card failed-card">
                <div class="detail-item">
                    <i class="fas fa-times-circle text-danger"></i>
                    <div>
                        <span class="detail-label">Payment Status</span>
                        <span class="detail-value">Failed / Declined</span>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-hashtag text-primary"></i>
                    <div>
                        <span class="detail-label">Reference</span>
                        <span class="detail-value">{{ $reference }}</span>
                    </div>
                </div>
                @if($error)
                <div class="detail-item">
                    <i class="fas fa-exclamation-triangle text-danger"></i>
                    <div>
                        <span class="detail-label">Reason</span>
                        <span class="detail-value">{{ $error }}</span>
                    </div>
                </div>
                @endif
            </div>

            <div class="info-box failed-info">
                <i class="fas fa-lightbulb"></i>
                <div>
                    <strong>Suggestions:</strong>
                    <ul class="suggestions">
                        <li>Check your mobile money or card balance</li>
                        <li>Try a different payment method</li>
                        <li>Ensure your phone number is correct</li>
                        <li>Contact your bank or mobile provider</li>
                    </ul>
                </div>
            </div>
        </div>

        @else
        <!-- Pending State -->
        <div class="result-icon pending">
            <div class="icon-circle">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        
        <h1 class="result-title text-warning">Payment Pending</h1>
        <p class="result-subtitle">Your payment is still being processed.</p>
        
        <div class="result-details">
            <div class="detail-card pending-card">
                <div class="detail-item">
                    <i class="fas fa-clock text-warning"></i>
                    <div>
                        <span class="detail-label">Payment Status</span>
                        <span class="detail-value">Pending Verification</span>
                    </div>
                </div>
                <div class="detail-item">
                    <i class="fas fa-hashtag text-primary"></i>
                    <div>
                        <span class="detail-label">Transaction Reference</span>
                        <span class="detail-value">{{ $reference }}</span>
                    </div>
                </div>
            </div>

            <div class="info-box pending-info">
                <i class="fas fa-info-circle"></i>
                <div>
                    <strong>Your payment is being verified.</strong>
                    <p>This usually takes a few minutes. You can check the status from your dashboard.</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="result-actions">
            @if($status !== 'success')
            <a href="{{ route('student.applications.create') }}" class="btn btn-primary">
                <i class="fas fa-redo"></i> Try Again
            </a>
            @endif
            <a href="{{ route('student.applications.index') }}" class="btn btn-secondary">
                <i class="fas fa-file-alt"></i> View My Applications
            </a>
            <a href="{{ route('student.dashboard') }}" class="btn btn-outline">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .result-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .result-card {
        background: white;
        border-radius: 24px;
        padding: 48px;
        max-width: 560px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        text-align: center;
    }

    /* Result Icon */
    .result-icon {
        margin-bottom: 24px;
        position: relative;
        display: inline-flex;
    }

    .icon-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: white;
        margin: 0 auto;
        animation: scaleIn 0.5s ease-out;
    }

    .result-icon.success .icon-circle {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        box-shadow: 0 8px 30px rgba(16, 185, 129, 0.3);
    }

    .result-icon.failed .icon-circle {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        box-shadow: 0 8px 30px rgba(239, 68, 68, 0.3);
    }

    .result-icon.pending .icon-circle {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        box-shadow: 0 8px 30px rgba(245, 158, 11, 0.3);
    }

    @keyframes scaleIn {
        from { transform: scale(0); }
        50% { transform: scale(1.1); }
        to { transform: scale(1); }
    }

    /* Sparkles for success */
    .success-sparkles {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
    }

    .sparkle {
        position: absolute;
        font-size: 16px;
        color: #f59e0b;
        animation: sparkle 1.5s ease-in-out infinite;
    }

    .sparkle.s1 { top: -10px; left: 50%; animation-delay: 0s; }
    .sparkle.s2 { top: 20%; right: -15px; animation-delay: 0.3s; }
    .sparkle.s3 { bottom: 20%; left: -15px; animation-delay: 0.6s; }
    .sparkle.s4 { bottom: -10px; left: 50%; animation-delay: 0.9s; }

    @keyframes sparkle {
        0%, 100% { transform: scale(0) rotate(0deg); opacity: 0; }
        50% { transform: scale(1) rotate(180deg); opacity: 1; }
    }

    .result-title {
        font-size: 28px;
        font-weight: 700;
        margin: 0 0 8px;
    }

    .text-success { color: #10b981; }
    .text-danger { color: #ef4444; }
    .text-warning { color: #f59e0b; }

    .result-subtitle {
        font-size: 16px;
        color: #6b7280;
        margin: 0 0 32px;
    }

    /* Details */
    .result-details {
        text-align: left;
        margin-bottom: 32px;
    }

    .detail-card {
        background: #f8faff;
        border-radius: 16px;
        padding: 20px 24px;
        margin-bottom: 16px;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .success-card { border-left: 4px solid #10b981; }
    .failed-card { border-left: 4px solid #ef4444; }
    .pending-card { border-left: 4px solid #f59e0b; }

    .detail-item {
        display: flex;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .detail-item:last-child {
        border-bottom: none;
    }

    .detail-item i {
        font-size: 20px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .detail-label {
        display: block;
        font-size: 12px;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }

    .reference-value {
        font-family: monospace;
        font-size: 13px;
        background: rgba(102, 126, 234, 0.06);
        padding: 2px 8px;
        border-radius: 4px;
        display: inline-block;
    }

    /* Info Box */
    .info-box {
        display: flex;
        gap: 12px;
        padding: 16px 20px;
        border-radius: 12px;
        align-items: flex-start;
    }

    .success-info {
        background: rgba(16, 185, 129, 0.06);
        border-left: 4px solid #10b981;
    }

    .failed-info {
        background: rgba(239, 68, 68, 0.06);
        border-left: 4px solid #ef4444;
    }

    .pending-info {
        background: rgba(245, 158, 11, 0.06);
        border-left: 4px solid #f59e0b;
    }

    .info-box i {
        font-size: 20px;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .success-info i { color: #10b981; }
    .failed-info i { color: #ef4444; }
    .pending-info i { color: #f59e0b; }

    .info-box strong {
        font-size: 14px;
        color: #1a1a2e;
    }

    .next-steps, .suggestions {
        margin: 8px 0 0;
        padding-left: 20px;
        font-size: 13px;
        color: #4a5568;
        line-height: 1.8;
    }

    .info-box p {
        font-size: 14px;
        color: #4a5568;
        margin: 4px 0 0;
    }

    /* Actions */
    .result-actions {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .result-actions .btn {
        padding: 14px 24px;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
    }

    .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
    }

    .btn-secondary {
        background: #f8faff;
        color: #667eea;
        border: 2px solid rgba(102, 126, 234, 0.15);
    }

    .btn-secondary:hover {
        background: rgba(102, 126, 234, 0.06);
        border-color: #667eea;
    }

    .btn-outline {
        background: transparent;
        color: #374151;
        border: 2px solid #e5e7eb;
    }

    .btn-outline:hover {
        border-color: #667eea;
        color: #667eea;
    }

    @media (max-width: 576px) {
        .result-card {
            padding: 32px 24px;
        }
        .result-title {
            font-size: 24px;
        }
    }
</style>
@endpush
@endsection

