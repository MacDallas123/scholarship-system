@extends('layouts.app')

@section('title', 'Processing Payment')

@section('content')
<div class="processing-container">
    <div class="processing-card">
        <div class="processing-animation">
            <div class="spinner-container">
                <div class="payment-spinner">
                    <div class="spinner-ring"></div>
                    <div class="spinner-ring ring-2"></div>
                    <div class="spinner-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                </div>
            </div>
            
            <h2 class="processing-title">Processing Your Payment</h2>
            <p class="processing-subtitle">Please wait while we verify your payment with Notch Pay...</p>
            
            <!-- Progress Timer -->
            <div class="progress-timer">
                <div class="timer-circle">
                    <svg viewBox="0 0 100 100" class="timer-svg">
                        <circle class="timer-bg" cx="50" cy="50" r="45"/>
                        <circle class="timer-progress" id="timerProgress" cx="50" cy="50" r="45"/>
                    </svg>
                    <div class="timer-text">
                        <span id="minutesDisplay">05</span>
                        <span class="timer-colon">:</span>
                        <span id="secondsDisplay">00</span>
                    </div>
                </div>
                <p class="timer-label">Estimated time remaining</p>
            </div>

            <!-- Status Messages -->
            <div class="status-messages" id="statusMessages">
                <div class="status-item active" id="status1">
                    <div class="status-indicator">
                        <i class="fas fa-spinner fa-spin"></i>
                    </div>
                    <span>Initializing payment verification...</span>
                </div>
                <div class="status-item" id="status2">
                    <div class="status-indicator">
                        <i class="fas fa-circle"></i>
                    </div>
                    <span>Contacting Notch Pay servers...</span>
                </div>
                <div class="status-item" id="status3">
                    <div class="status-indicator">
                        <i class="fas fa-circle"></i>
                    </div>
                    <span>Verifying transaction status...</span>
                </div>
                <div class="status-item" id="status4">
                    <div class="status-indicator">
                        <i class="fas fa-circle"></i>
                    </div>
                    <span>Updating your application...</span>
                </div>
                <div class="status-item" id="status5">
                    <div class="status-indicator">
                        <i class="fas fa-circle"></i>
                    </div>
                    <span>Finalizing...</span>
                </div>
            </div>

            <!-- Payment Info -->
            <div class="payment-info-box">
                <div class="info-row">
                    <span class="info-label">Reference</span>
                    <span class="info-value" id="referenceDisplay">{{ $reference ?? 'N/A' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Amount</span>
                    <span class="info-value">{{ number_format($amount ?? 50, 2) }} USD</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value status-processing">Verifying...</span>
                </div>
            </div>

            <!-- Error Message (hidden by default) -->
            <div class="error-box" id="errorBox" style="display: none;">
                <i class="fas fa-exclamation-circle"></i>
                <div>
                    <strong>Verification taking longer than expected</strong>
                    <p id="errorMessage">Don't worry! Your payment is safe. We're still checking the status.</p>
                </div>
            </div>

            <!-- Actions -->
            <div class="processing-actions">
                <a href="{{ route('student.applications.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Applications
                </a>
                <button class="btn btn-primary" id="manualCheckBtn" onclick="manualCheck()">
                    <i class="fas fa-sync"></i> Check Status
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .processing-container {
        min-height: 100vh;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .processing-card {
        background: white;
        border-radius: 24px;
        padding: 48px;
        max-width: 540px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        text-align: center;
    }

    .processing-animation {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 24px;
    }

    /* Spinner */
    .spinner-container {
        position: relative;
        width: 120px;
        height: 120px;
    }

    .payment-spinner {
        position: relative;
        width: 100%;
        height: 100%;
    }

    .spinner-ring {
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 50%;
        border: 4px solid transparent;
        border-top-color: #667eea;
        border-right-color: #764ba2;
        animation: spin 1.5s linear infinite;
    }

    .spinner-ring.ring-2 {
        width: 80%;
        height: 80%;
        top: 10%;
        left: 10%;
        border-top-color: #10b981;
        border-right-color: #3b82f6;
        animation-duration: 2s;
        animation-direction: reverse;
    }

    .spinner-icon {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 32px;
        color: #667eea;
        z-index: 2;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .processing-title {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
    }

    .processing-subtitle {
        font-size: 15px;
        color: #6b7280;
        margin: 0;
    }

    /* Timer Circle */
    .progress-timer {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
    }

    .timer-circle {
        position: relative;
        width: 120px;
        height: 120px;
    }

    .timer-svg {
        width: 100%;
        height: 100%;
        transform: rotate(-90deg);
    }

    .timer-bg {
        fill: none;
        stroke: #e5e7eb;
        stroke-width: 6;
    }

    .timer-progress {
        fill: none;
        stroke: url(#timerGradient);
        stroke-width: 6;
        stroke-linecap: round;
        stroke-dasharray: 282.7;
        stroke-dashoffset: 0;
        transition: stroke-dashoffset 1s linear;
    }

    .timer-text {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        font-size: 32px;
        font-weight: 700;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 2px;
    }

    .timer-colon {
        color: #d1d5db;
        font-size: 24px;
    }

    .timer-label {
        font-size: 13px;
        color: #9ca3af;
        margin: 0;
    }

    /* Status Messages */
    .status-messages {
        width: 100%;
        display: flex;
        flex-direction: column;
        gap: 12px;
        text-align: left;
    }

    .status-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 16px;
        background: #f8faff;
        border-radius: 10px;
        font-size: 14px;
        color: #9ca3af;
        transition: all 0.3s ease;
    }

    .status-item.active {
        background: rgba(102, 126, 234, 0.06);
        color: #667eea;
        font-weight: 500;
    }

    .status-item.completed {
        background: rgba(16, 185, 129, 0.06);
        color: #10b981;
    }

    .status-item.failed {
        background: rgba(239, 68, 68, 0.06);
        color: #ef4444;
    }

    .status-indicator {
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .status-item.completed .status-indicator i {
        color: #10b981;
    }

    /* Payment Info */
    .payment-info-box {
        width: 100%;
        background: #f8faff;
        border-radius: 12px;
        padding: 16px 20px;
        border: 1px solid rgba(102, 126, 234, 0.08);
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 6px 0;
    }

    .info-label {
        font-size: 14px;
        color: #6b7280;
    }

    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }

    .info-value.status-processing {
        color: #f59e0b;
    }

    /* Error Box */
    .error-box {
        width: 100%;
        display: flex;
        gap: 12px;
        padding: 14px 18px;
        background: rgba(245, 158, 11, 0.08);
        border-radius: 12px;
        border-left: 4px solid #f59e0b;
        text-align: left;
    }

    .error-box i {
        font-size: 20px;
        color: #f59e0b;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .error-box strong {
        font-size: 14px;
        color: #92400e;
    }

    .error-box p {
        font-size: 13px;
        color: #b45309;
        margin: 4px 0 0;
    }

    /* Actions */
    .processing-actions {
        display: flex;
        gap: 12px;
        width: 100%;
    }

    .processing-actions .btn {
        flex: 1;
        padding: 12px 20px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
        transition: all 0.3s ease;
        cursor: pointer;
        border: none;
    }

    .btn-outline-secondary {
        background: #f8faff;
        color: #374151;
        border: 2px solid #e5e7eb;
    }

    .btn-outline-secondary:hover {
        background: #f1f4ff;
        border-color: #667eea;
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

    @media (max-width: 576px) {
        .processing-card {
            padding: 32px 24px;
        }
        .processing-title {
            font-size: 20px;
        }
        .processing-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    // =============================================
    // PAYMENT PROCESSING PAGE
    // 5-minute countdown with auto-verification
    // =============================================

    const TOTAL_SECONDS = 300; // 5 minutes
    const CIRCUMFERENCE = 2 * Math.PI * 45; // Circle circumference for SVG
    const REFERENCE = '{{ $reference ?? '' }}';
    const CHECK_INTERVAL = 5000; // Check every 5 seconds
    const STATUS_URL = '{{ $statusCheckUrl ?? '' }}';

    let remaining = TOTAL_SECONDS;
    let timerInterval = null;
    let statusCheckInterval = null;
    let currentStatus = 0;
    let isVerified = false;

    // Initialize SVG gradient
    function initTimerGradient() {
        const svg = document.querySelector('.timer-svg');
        if (svg) {
            const defs = document.createElementNS('http://www.w3.org/2000/svg', 'defs');
            const gradient = document.createElementNS('http://www.w3.org/2000/svg', 'linearGradient');
            gradient.id = 'timerGradient';
            gradient.setAttribute('x1', '0%');
            gradient.setAttribute('y1', '0%');
            gradient.setAttribute('x2', '100%');
            gradient.setAttribute('y2', '100%');
            
            const stop1 = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
            stop1.setAttribute('offset', '0%');
            stop1.setAttribute('stop-color', '#667eea');
            
            const stop2 = document.createElementNS('http://www.w3.org/2000/svg', 'stop');
            stop2.setAttribute('offset', '100%');
            stop2.setAttribute('stop-color', '#764ba2');
            
            gradient.appendChild(stop1);
            gradient.appendChild(stop2);
            defs.appendChild(gradient);
            svg.prepend(defs);
        }
    }

    // Update timer display
    function updateTimer() {
        const minutes = Math.floor(remaining / 60);
        const seconds = remaining % 60;
        
        document.getElementById('minutesDisplay').textContent = String(minutes).padStart(2, '0');
        document.getElementById('secondsDisplay').textContent = String(seconds).padStart(2, '0');
        
        // Update progress circle
        const progress = (remaining / TOTAL_SECONDS) * CIRCUMFERENCE;
        const timerProgress = document.getElementById('timerProgress');
        if (timerProgress) {
            timerProgress.style.strokeDashoffset = CIRCUMFERENCE - progress;
        }
        
        if (remaining > 0) {
            remaining--;
        } else {
            // Time's up - show timeout message
            document.getElementById('errorBox').style.display = 'flex';
            document.getElementById('errorMessage').textContent = 'The verification is taking longer than expected. Your payment is safe - click "Check Status" to manually verify or return to your applications.';
        }
    }

    // Update status messages
    function updateStatus(step, type = 'active') {
        const statusItems = document.querySelectorAll('.status-item');
        if (step < statusItems.length) {
            // Mark previous as completed
            for (let i = 0; i < step; i++) {
                statusItems[i].classList.remove('active');
                statusItems[i].classList.add('completed');
                statusItems[i].querySelector('.status-indicator').innerHTML = '<i class="fas fa-check-circle"></i>';
            }
            
            // Mark current
            statusItems[step].classList.remove('completed', 'failed');
            statusItems[step].classList.add(type);
            
            if (type === 'active') {
                statusItems[step].querySelector('.status-indicator').innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
            } else if (type === 'completed') {
                statusItems[step].querySelector('.status-indicator').innerHTML = '<i class="fas fa-check-circle"></i>';
            } else if (type === 'failed') {
                statusItems[step].querySelector('.status-indicator').innerHTML = '<i class="fas fa-times-circle"></i>';
            }
        }
    }

    // Check payment status via AJAX
    function checkPaymentStatus() {
        if (!REFERENCE) return;
        
        const checkBtn = document.getElementById('manualCheckBtn');
        if (checkBtn) {
            checkBtn.disabled = true;
            checkBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
        }
        
        // Update status indicators
        updateStatus(1, 'active');
        
        fetch(STATUS_URL)
            .then(response => response.json())
            .then(data => {
                updateStatus(2, 'completed');
                updateStatus(3, 'active');
                
                if (data.payment_status === 'verified' || data.status === 'processing') {
                    // Payment verified! Redirect to success page
                    isVerified = true;
                    updateStatus(3, 'completed');
                    updateStatus(4, 'completed');
                    updateStatus(5, 'completed');
                    
                    if (checkBtn) {
                        checkBtn.innerHTML = '<i class="fas fa-check"></i> Verified!';
                    }
                    
                    // Redirect to result page
                    setTimeout(() => {
                        window.location.href = '{{ route("payment.result", ["status" => "success", "reference" => $reference ?? ""]) }}';
                    }, 1500);
                    
                } else if (data.payment_status === 'failed') {
                    // Payment failed
                    updateStatus(3, 'failed');
                    document.querySelector('.info-value.status-processing').textContent = 'Failed';
                    document.querySelector('.info-value.status-processing').className = 'info-value status-failed';
                    
                    setTimeout(() => {
                        window.location.href = '{{ route("payment.result", ["status" => "failed", "reference" => $reference ?? ""]) }}';
                    }, 2000);
                    
                } else {
                    // Still pending - continue waiting
                    updateStatus(3, 'active');
                    currentStatus = (currentStatus + 1) % 3;
                    // Reset status 4 and 5
                    const statusItems = document.querySelectorAll('.status-item');
                    for (let i = 3; i < statusItems.length; i++) {
                        statusItems[i].classList.remove('completed', 'active', 'failed');
                        statusItems[i].querySelector('.status-indicator').innerHTML = '<i class="fas fa-circle"></i>';
                    }
                }
            })
            .catch(error => {
                updateStatus(3, 'active');
                console.error('Status check failed:', error);
            })
            .finally(() => {
                if (checkBtn) {
                    checkBtn.disabled = false;
                    checkBtn.innerHTML = '<i class="fas fa-sync"></i> Check Status';
                }
            });
    }

    // Manual check button
    function manualCheck() {
        checkPaymentStatus();
    }

    // Redirect to result when payment is already known
    function redirectToResult(status) {
        setTimeout(() => {
            window.location.href = '{{ route("payment.result", ["status" => "__STATUS__", "reference" => $reference ?? ""]) }}'.replace('__STATUS__', status);
        }, 1000);
    }

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        initTimerGradient();
        
        // Start timer
        timerInterval = setInterval(updateTimer, 1000);
        
        // Check if we need to redirect to Notch Pay
        const authUrl = '{{ session("authorization_url") }}';
        const isNewPayment = window.location.search.includes('new=true') || '{{ $isNewPayment ?? 'false' }}' === 'true';
        
        if (authUrl && isNewPayment) {
            // Show initializing status
            updateStatus(0, 'active');
            
            // Brief delay then redirect to Notch Pay
            setTimeout(() => {
                updateStatus(0, 'completed');
                updateStatus(1, 'active');
                updateStatus(2, 'active');
                window.location.href = authUrl;
            }, 2000);
        } else {
            // User is returning from Notch Pay - start checking
            // Start status checking
            statusCheckInterval = setInterval(checkPaymentStatus, CHECK_INTERVAL);
            
            // Initial status check after 3 seconds
            setTimeout(checkPaymentStatus, 3000);
            
            // Update status progression over time
            setTimeout(() => updateStatus(1, 'active'), 2000);
            setTimeout(() => {
                updateStatus(1, 'completed');
                updateStatus(2, 'active');
            }, 8000);
            setTimeout(() => {
                updateStatus(2, 'completed');
            }, 15000);
        }
        
        // Check if already verified on page load
        const initialStatus = '{{ $initialStatus ?? '' }}';
        if (initialStatus === 'verified') {
            redirectToResult('success');
        } else if (initialStatus === 'failed') {
            redirectToResult('failed');
        }
    });

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
        if (timerInterval) clearInterval(timerInterval);
        if (statusCheckInterval) clearInterval(statusCheckInterval);
    });
</script>
@endpush
@endsection

