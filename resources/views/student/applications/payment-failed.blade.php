{{-- resources/views/student/applications/payment-failed.blade.php --}}
@extends('layouts.app')

@section('title', 'Payment Failed')

@section('content')
<div class="payment-failed-container">
    <div class="payment-failed-card">
        <div class="failed-icon">
            <i class="fas fa-times-circle"></i>
        </div>
        
        <h2>Payment Failed</h2>
        <p>{{ $error_message ?? 'Your payment could not be processed. Please try again.' }}</p>
        
        <div class="payment-summary">
            <div class="summary-item">
                <span class="summary-label">Application Reference</span>
                <span class="summary-value">{{ $application->application_reference }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Amount</span>
                <span class="summary-value amount">{{ number_format($amount, 2) }} FCFA</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Status</span>
                <span class="summary-value status-failed">Failed</span>
            </div>
        </div>
        
        <div class="payment-actions">
            <a href="{{ route('student.application.retry-payment', $application) }}" class="btn-retry">
                <i class="fas fa-redo"></i> Retry Payment
            </a>
            <a href="{{ route('student.application.show', $application) }}" class="btn-secondary">
                <i class="fas fa-eye"></i> View Application
            </a>
        </div>
        
        <div class="support-info">
            <i class="fas fa-headset"></i>
            <span>Need help? Contact our support team</span>
        </div>
    </div>
</div>

@push('styles')
<style>
    .payment-failed-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f2f5;
        padding: 20px;
    }
    
    .payment-failed-card {
        background: white;
        border-radius: 20px;
        padding: 48px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .failed-icon {
        font-size: 72px;
        color: #ef4444;
        margin-bottom: 16px;
    }
    
    .payment-failed-card h2 {
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    
    .payment-failed-card p {
        color: #6b7280;
        margin-bottom: 24px;
    }
    
    .payment-summary {
        background: #f8faff;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
        text-align: left;
    }
    
    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    
    .summary-item:last-child {
        border-bottom: none;
    }
    
    .summary-label {
        color: #6b7280;
    }
    
    .summary-value {
        color: #1a1a2e;
        font-weight: 600;
    }
    
    .summary-value.amount {
        color: #667eea;
        font-weight: 700;
    }
    
    .status-failed {
        color: #ef4444;
    }
    
    .payment-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-retry {
        padding: 12px 32px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-retry:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 158, 11, 0.3);
        color: white;
        text-decoration: none;
    }
    
    .btn-secondary {
        padding: 12px 32px;
        background: #f8faff;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-secondary:hover {
        background: #f1f4ff;
        border-color: #667eea;
        color: #667eea;
        text-decoration: none;
    }
    
    .support-info {
        margin-top: 20px;
        color: #6b7280;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .support-info i {
        color: #667eea;
    }
    
    @media (max-width: 480px) {
        .payment-failed-card {
            padding: 24px;
        }
        
        .payment-actions {
            flex-direction: column;
        }
        
        .btn-retry, .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
@endsection