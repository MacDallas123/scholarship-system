{{-- resources/views/student/applications/payment.blade.php --}}
@extends('layouts.app')

@section('title', 'Complete Payment')

@section('content')
<div class="payment-container">
    <div class="payment-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div>
                            <h1 class="header-title">Complete Payment</h1>
                            <p class="header-subtitle">Pay your application fee securely with Notch Pay</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('student.application.show', $application) }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Application
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="payment-card">
                    <div class="payment-summary">
                        <div class="summary-item">
                            <span class="summary-label">Application</span>
                            <span class="summary-value">{{ $application->application_reference }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Amount</span>
                            <span class="summary-value amount">{{ number_format($amount, 2) }} USD</span>
                            <span class="summary-sub">≈ {{ number_format($amount * 600, 0) }} FCFA</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Status</span>
                            <span class="summary-value status-pending">Pending Payment</span>
                        </div>
                    </div>

                    <!-- Payment Methods -->
                    <div class="payment-methods-section">
                        <h6 class="payment-methods-title">Select Payment Method</h6>
                        <div class="payment-methods-grid">
                            <div class="payment-method active" data-method="cm.mobile">
                                <div class="payment-method-icon" style="color: #ff6600;">
                                    <i class="fas fa-mobile-alt"></i>
                                </div>
                                <div class="payment-method-name">Mobile Money</div>
                                <div class="payment-method-desc">MTN, Orange, Moov</div>
                            </div>
                            <div class="payment-method" data-method="cm.card">
                                <div class="payment-method-icon">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="payment-method-name">Card Payment</div>
                                <div class="payment-method-desc">Visa, Mastercard</div>
                            </div>
                            <div class="payment-method" data-method="cm.ussd">
                                <div class="payment-method-icon" style="color: #10b981;">
                                    <i class="fas fa-sms"></i>
                                </div>
                                <div class="payment-method-name">USSD Payment</div>
                                <div class="payment-method-desc">Pay without internet</div>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Money Details -->
                    <div class="payment-form" id="mobileMoneyForm">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            You will receive a payment request on your phone. Please confirm the payment to complete your application.
                        </div>
                        
                        <div class="mobile-money-details">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Mobile Money Provider</label>
                                        <select class="form-select" id="mobile_provider" name="payment_method">
                                            <option value="cm.orange">Orange Money</option>
                                            <option value="cm.mtn">MTN Mobile Money</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="mobile_number" name="mobile_number" 
                                               placeholder="+237 6XX XXX XXX" required>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="amount-display">
                                        <span class="amount-label">Amount to Pay:</span>
                                        <span class="amount-value">{{ number_format($amount * 600, 0) }} FCFA</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Payment Form -->
                    <div class="payment-form" id="cardPaymentForm" style="display: none;">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            You will be redirected to a secure card payment page.
                        </div>
                        <div class="card-preview">
                            <div class="card-type-icons">
                                <i class="fab fa-cc-visa"></i>
                                <i class="fab fa-cc-mastercard"></i>
                                <i class="fab fa-cc-amex"></i>
                            </div>
                            <p class="card-preview-text">Secure payment powered by Notch Pay</p>
                        </div>
                    </div>

                    <!-- USSD Payment Form -->
                    <div class="payment-form" id="ussdPaymentForm" style="display: none;">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            You will receive a USSD code to complete your payment.
                        </div>
                        <div class="ussd-details">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Network Provider</label>
                                        <select class="form-select" id="ussd_provider">
                                            <option value="mtn">MTN</option>
                                            <option value="orange">Orange</option>
                                            <option value="moov">Moov</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" id="ussd_number" 
                                               placeholder="+237 6XX XXX XXX" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="payment-actions">
                        <button type="button" class="btn-pay" id="payButton">
                            <i class="fas fa-lock"></i> Pay {{ number_format($amount * 600, 0) }} FCFA
                        </button>
                        <p class="payment-secure">
                            <i class="fas fa-shield-alt"></i> Secure payment by Notch Pay
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* ... same styles as before ... */
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Payment method selection
        const paymentMethods = document.querySelectorAll('.payment-method');
        const mobileForm = document.getElementById('mobileMoneyForm');
        const cardForm = document.getElementById('cardPaymentForm');
        const ussdForm = document.getElementById('ussdPaymentForm');
        const payButton = document.getElementById('payButton');
        const mobileProvider = document.getElementById('mobile_provider');
        const mobileNumber = document.getElementById('mobile_number');

        paymentMethods.forEach(method => {
            method.addEventListener('click', function() {
                paymentMethods.forEach(m => m.classList.remove('active'));
                this.classList.add('active');
                
                const methodType = this.dataset.method;
                
                mobileForm.style.display = 'none';
                cardForm.style.display = 'none';
                ussdForm.style.display = 'none';
                
                if (methodType === 'cm.mobile') {
                    mobileForm.style.display = 'block';
                    payButton.textContent = 'Pay ' + document.getElementById('mobileAmount').textContent;
                } else if (methodType === 'cm.card') {
                    cardForm.style.display = 'block';
                    payButton.textContent = 'Pay with Card';
                } else if (methodType === 'cm.ussd') {
                    ussdForm.style.display = 'block';
                    payButton.textContent = 'Pay with USSD';
                }
            });
        });

        // Pay button handler
        payButton.addEventListener('click', function() {
            const activeMethod = document.querySelector('.payment-method.active');
            if (!activeMethod) {
                showToast('Please select a payment method.', 'error');
                return;
            }

            const method = activeMethod.dataset.method;

            if (method === 'cm.mobile' || method === 'cm.ussd') {
                const number = method === 'cm.mobile' ? mobileNumber.value : document.getElementById('ussd_number').value;
                if (!number || number.trim() === '') {
                    showToast('Please enter your phone number.', 'error');
                    return;
                }
            }

            // Submit the form
            const form = document.getElementById('paymentForm');
            if (form) {
                // Add hidden fields
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = 'payment_method';
                methodInput.value = method;
                form.appendChild(methodInput);

                if (method === 'cm.mobile') {
                    const phoneInput = document.createElement('input');
                    phoneInput.type = 'hidden';
                    phoneInput.name = 'mobile_number';
                    phoneInput.value = mobileNumber.value;
                    form.appendChild(phoneInput);
                }

                form.submit();
            }
        });
    });
</script>
@endpush
@endsection