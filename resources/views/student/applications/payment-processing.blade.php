{{-- resources/views/student/applications/payment-processing.blade.php --}}
@extends('layouts.app')

@section('title', 'Processing Payment')

@section('content')
<div class="payment-processing-container">
    <div class="payment-processing-card">
        <div class="payment-status">
            <div class="spinner-container">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Processing...</span>
                </div>
            </div>
            
            <h2>Redirecting to Payment</h2>
            <p>Please wait while we redirect you to the secure payment page.</p>
            
            <div class="payment-details">
                <div class="detail-item">
                    <span class="detail-label">Reference:</span>
                    <span class="detail-value">{{ $reference }}</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Amount:</span>
                    <span class="detail-value">{{ number_format($amount, 2) }} FCFA</span>
                </div>
                <div class="detail-item">
                    <span class="detail-label">Status:</span>
                    <span class="detail-value status-pending">Pending</span>
                </div>
            </div>
            
            <div class="payment-actions">
                <button id="redirectBtn" class="btn-pay">
                    <i class="fas fa-arrow-right"></i> Proceed to Payment
                </button>
                <a href="{{ route('student.application.show', $application) }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
            
            <div class="payment-info">
                <i class="fas fa-shield-alt"></i>
                <span>Secure payment powered by Notch Pay</span>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .payment-processing-container {
        min-height: 80vh;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f0f2f5;
        padding: 20px;
    }
    
    .payment-processing-card {
        background: white;
        border-radius: 20px;
        padding: 48px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        text-align: center;
    }
    
    .spinner-container {
        margin-bottom: 24px;
    }
    
    .spinner-border {
        width: 64px;
        height: 64px;
    }
    
    .payment-processing-card h2 {
        color: #1a1a2e;
        margin-bottom: 8px;
    }
    
    .payment-processing-card p {
        color: #6b7280;
        margin-bottom: 24px;
    }
    
    .payment-details {
        background: #f8faff;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 24px;
        text-align: left;
    }
    
    .detail-item {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    
    .detail-item:last-child {
        border-bottom: none;
    }
    
    .detail-label {
        color: #6b7280;
        font-weight: 500;
    }
    
    .detail-value {
        color: #1a1a2e;
        font-weight: 600;
    }
    
    .status-pending {
        color: #f59e0b;
    }
    
    .payment-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-pay {
        padding: 12px 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-pay:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }
    
    .btn-cancel {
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
    
    .btn-cancel:hover {
        background: #f1f4ff;
        border-color: #667eea;
        color: #667eea;
        text-decoration: none;
    }
    
    .payment-info {
        margin-top: 20px;
        color: #6b7280;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .payment-info i {
        color: #10b981;
    }
    
    @media (max-width: 480px) {
        .payment-processing-card {
            padding: 24px;
        }
        
        .payment-actions {
            flex-direction: column;
        }
        
        .btn-pay, .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const authUrl = @json($authorizationUrl ?? null);
        const redirectBtn = document.getElementById('redirectBtn');
        
        // Auto-redirect after 3 seconds
        setTimeout(function() {
            if (authUrl) {
                window.location.href = authUrl;
            }
        }, 3000);
        
        redirectBtn.addEventListener('click', function() {
            if (authUrl) {
                window.location.href = authUrl;
            }
        });
    });
</script>
@endpush
@endsection