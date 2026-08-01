{{-- resources/views/student/applications/payment-success.blade.php --}}
@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="payment-success-container">
    <div class="payment-success-card">
        <div class="success-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        
        <h2>Payment Successful!</h2>
        <p>Your payment has been processed successfully.</p>
        
        <div class="payment-summary">
            <div class="summary-item">
                <span class="summary-label">Application Reference</span>
                <span class="summary-value">{{ $application->application_reference }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Transaction Reference</span>
                <span class="summary-value">{{ $transaction_reference }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Amount</span>
                <span class="summary-value amount">{{ number_format($amount, 2) }} FCFA</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">Status</span>
                <span class="summary-value status-success">Verified</span>
            </div>
        </div>
        
        <div class="next-steps">
            <h4>What happens next?</h4>
            <ul>
                <li><i class="fas fa-check-circle text-success"></i> Your application is now being processed</li>
                <li><i class="fas fa-check-circle text-success"></i> You will receive a confirmation email</li>
                <li><i class="fas fa-check-circle text-success"></i> The university will review your application</li>
                <li><i class="fas fa-check-circle text-success"></i> You will be notified of the decision</li>
            </ul>
        </div>
        
        <div class="payment-actions">
            <a href="{{ route('student.application.show', $application) }}" class="btn-primary">
                <i class="fas fa-eye"></i> View Application
            </a>
            <a href="{{ route('student.dashboard') }}" class="btn-secondary">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        </div>
    </div>
</div>

@push('styles')
<style>
    .payment-success-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f2f5;
        padding: 20px;
    }
    
    .payment-success-card {
        background: white;
        border-radius: 20px;
        padding: 48px;
        max-width: 560px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .success-icon {
        font-size: 72px;
        color: #10b981;
        margin-bottom: 16px;
    }
    
    .payment-success-card h2 {
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    
    .payment-success-card p {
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
    
    .status-success {
        color: #10b981;
    }
    
    .next-steps {
        background: #f8faff;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 24px;
        text-align: left;
    }
    
    .next-steps h4 {
        color: #1a1a2e;
        margin-bottom: 12px;
    }
    
    .next-steps ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    .next-steps ul li {
        padding: 4px 0;
        color: #4a5568;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .payment-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-primary {
        padding: 12px 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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
    
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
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
    
    @media (max-width: 480px) {
        .payment-success-card {
            padding: 24px;
        }
        
        .payment-actions {
            flex-direction: column;
        }
        
        .btn-primary, .btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
@endsection