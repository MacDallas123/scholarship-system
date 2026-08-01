@extends('layouts.app')

@section('title', 'Application Details - ' . $application->application_reference)

@section('content')
<div class="application-show-container">
    <!-- Header -->
    <div class="page-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="header-content">
                        <a href="{{ route('student.applications.index') }}" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Back to Applications
                        </a>
                        <div class="header-info">
                            <h1 class="header-title">{{ $application->application_reference }}</h1>
                            <p class="header-subtitle">
                                Submitted {{ $application->submitted_at ? $application->submitted_at->format('F d, Y') : 'N/A' }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <span class="status-badge-lg 
                        @if($application->status === 'accepted') status-accepted
                        @elseif($application->status === 'rejected') status-rejected
                        @elseif($application->status === 'reviewed') status-reviewed
                        @elseif($application->status === 'processing') status-processing
                        @else status-pending @endif">
                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row">
            <!-- Main Content -->
            <div class="col-lg-8">
                <!-- Application Details Card -->
                <div class="card detail-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-file-alt"></i>
                        <h5>Application Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Reference</label>
                                <span class="detail-value">{{ $application->application_reference }}</span>
                            </div>
                            <div class="detail-item">
                                <label>University</label>
                                <span class="detail-value">{{ $application->university->university_name ?? 'N/A' }}</span>
                            </div>
                            @if($application->selected_courses)
                            <div class="detail-item">
                                <label>Selected Courses</label>
                                <span class="detail-value">
                                    @foreach($application->selected_courses as $courseId)
                                        @php $course = App\Models\Course::find($courseId); @endphp
                                        @if($course)
                                            <span class="course-tag">{{ $course->name }}</span>
                                        @endif
                                    @endforeach
                                </span>
                            </div>
                            @endif
                            <div class="detail-item">
                                <label>Priority</label>
                                <span class="detail-value">
                                    @if($application->is_priority)
                                        <span class="priority-badge">Yes</span>
                                    @else
                                        No
                                    @endif
                                </span>
                            </div>
                            @if($application->additional_notes)
                            <div class="detail-item full-width">
                                <label>Additional Notes</label>
                                <p class="detail-text">{{ $application->additional_notes }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Student Information -->
                <div class="card detail-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-user"></i>
                        <h5>Student Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Full Name</label>
                                <span class="detail-value">{{ $application->student->full_name ?? 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Email</label>
                                <span class="detail-value">{{ $application->student->user->email ?? 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Phone</label>
                                <span class="detail-value">{{ $application->student->phone_number ?? 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Nationality</label>
                                <span class="detail-value">{{ $application->student->nationality ?? 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Academic Level</label>
                                <span class="detail-value">{{ $application->student->academic_level ?? 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Field of Study</label>
                                <span class="detail-value">{{ $application->student->field_of_study ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Status -->
                <div class="card detail-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-credit-card"></i>
                        <h5>Payment Status</h5>
                    </div>
                    <div class="card-body">
                        @if($application->payment_status === 'verified')
                            <div class="alert alert-success">
                                <i class="fas fa-check-circle"></i>
                                <strong>Payment Verified!</strong> Your payment has been confirmed on {{ $application->payment_confirmed_at ? $application->payment_confirmed_at->format('F d, Y H:i') : 'N/A' }}.
                            </div>
                        @elseif($application->payment_status === 'pending')
                            <div class="alert alert-warning">
                                <i class="fas fa-clock"></i>
                                <strong>Payment Pending</strong> Your payment is being verified.
                                @if($application->transaction_reference)
                                    <br><strong>Reference:</strong> {{ $application->transaction_reference }}
                                @endif
                            </div>
                            <div class="payment-details mt-3">
                                <p><strong>Amount:</strong> $50.00 USD</p>
                                <p><strong>Method:</strong> {{ ucfirst(str_replace('_', ' ', $application->payment_method ?? 'N/A')) }}</p>
                                @if($application->mobile_number)
                                    <p><strong>Mobile Number:</strong> {{ $application->mobile_number }}</p>
                                @endif
                            </div>
                        @elseif($application->payment_status === 'failed')
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle"></i>
                                <strong>Payment Failed</strong> Please contact support.
                            </div>
                        @else
                            <div class="alert alert-secondary">
                                <i class="fas fa-info-circle"></i>
                                <strong>No Payment</strong> Payment information not available.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Documents -->
                @if($application->documents && $application->documents->count() > 0)
                <div class="card detail-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-file-upload"></i>
                        <h5>Documents ({{ $application->documents->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <div class="documents-list">
                            @foreach($application->documents as $document)
                                <div class="document-item">
                                    <div class="document-icon">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>
                                    <div class="document-info">
                                        <span class="document-name">{{ $document->name }}</span>
                                        <span class="document-size">{{ number_format($document->size / 1024, 1) }} KB</span>
                                    </div>
                                    <a href="{{ route('student.applications.download', [$application, $document]) }}" 
                                       class="btn-download" target="_blank">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- University Feedback -->
                @if($application->university_feedback)
                <div class="card detail-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-comment"></i>
                        <h5>University Feedback</h5>
                    </div>
                    <div class="card-body">
                        <div class="feedback-box">
                            <p>{{ $application->university_feedback }}</p>
                            @if($application->processed_at)
                                <span class="feedback-date">Reviewed on {{ $application->processed_at->format('F d, Y') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timeline -->
                <div class="card detail-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-clock"></i>
                        <h5>Application Timeline</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $timeline = [];
                            if ($application->submitted_at) {
                                $timeline[] = ['date' => $application->submitted_at, 'title' => 'Application Submitted', 'icon' => 'fa-paper-plane', 'color' => 'primary'];
                            }
                            if ($application->payment_confirmed_at) {
                                $timeline[] = ['date' => $application->payment_confirmed_at, 'title' => 'Payment Confirmed', 'icon' => 'fa-check-circle', 'color' => 'success'];
                            }
                            if ($application->payment_verified_at) {
                                $timeline[] = ['date' => $application->payment_verified_at, 'title' => 'Payment Verified', 'icon' => 'fa-check-double', 'color' => 'success'];
                            }
                            if ($application->university_viewed_at) {
                                $timeline[] = ['date' => $application->university_viewed_at, 'title' => 'Reviewed by University', 'icon' => 'fa-eye', 'color' => 'info'];
                            }
                            if ($application->processed_at) {
                                $timeline[] = ['date' => $application->processed_at, 'title' => 'Decision: ' . ucfirst($application->status), 'icon' => $application->status === 'accepted' ? 'fa-check' : 'fa-times', 'color' => $application->status === 'accepted' ? 'success' : 'danger'];
                            }
                        @endphp
                        <div class="timeline-vertical">
                            @foreach($timeline as $item)
                                <div class="timeline-item">
                                    <div class="tl-dot tl-{{ $item['color'] }}">
                                        <i class="fas {{ $item['icon'] }}"></i>
                                    </div>
                                    <div class="tl-content">
                                        <h6>{{ $item['title'] }}</h6>
                                        <span class="tl-date">{{ $item['date']->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Actions -->
                <div class="card sidebar-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-bolt"></i>
                        <h5>Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="sidebar-actions">
                            @if(in_array($application->status, ['draft', 'pending_payment']))
                                <a href="{{ route('student.applications.edit', $application) }}" 
                                   class="action-btn action-edit">
                                    <i class="fas fa-edit"></i> Edit Application
                                </a>
                            @endif
                            @if($application->status === 'pending_payment')
                                <button class="action-btn action-pay" onclick="checkPaymentStatus()">
                                    <i class="fas fa-sync"></i> Check Payment Status
                                </button>
                            @endif
                            @if(in_array($application->status, ['draft', 'pending_payment', 'rejected']))
                                <form action="{{ route('student.applications.destroy', $application) }}" 
                                      method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this application?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn action-delete">
                                        <i class="fas fa-trash"></i> Delete Application
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="card sidebar-card mb-4">
                    <div class="card-header">
                        <i class="fas fa-info-circle"></i>
                        <h5>Quick Info</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-list">
                            <div class="info-item">
                                <span class="info-label">Status</span>
                                <span class="info-value">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Payment</span>
                                <span class="info-value">{{ ucfirst($application->payment_status ?? 'N/A') }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Documents</span>
                                <span class="info-value">{{ $application->documents ? $application->documents->count() : 0 }} files</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Submitted</span>
                                <span class="info-value">{{ $application->submitted_at ? $application->submitted_at->format('M d, Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .application-show-container {
        background: #f0f2f5;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 24px 0;
        margin-bottom: 30px;
    }

    .header-content {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .btn-back {
        color: rgba(255,255,255,0.85);
        text-decoration: none;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        width: fit-content;
    }

    .btn-back:hover {
        color: white;
    }

    .header-info {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .header-title {
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin: 0;
    }

    .header-subtitle {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
        margin: 0;
    }

    .status-badge-lg {
        display: inline-block;
        padding: 8px 20px;
        border-radius: 20px;
        font-size: 14px;
        font-weight: 600;
    }

    .status-badge-lg.status-accepted { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .status-badge-lg.status-rejected { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
    .status-badge-lg.status-reviewed { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
    .status-badge-lg.status-processing { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .status-badge-lg.status-pending { background: rgba(107, 114, 128, 0.15); color: #6b7280; }

    .card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .card-header {
        padding: 16px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header i {
        color: #667eea;
        font-size: 18px;
    }

    .card-header h5 {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0;
    }

    .card-body {
        padding: 20px 24px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-item label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 15px;
        color: #1a1a2e;
        font-weight: 500;
    }

    .detail-text {
        font-size: 14px;
        color: #4a5568;
        margin: 0;
        line-height: 1.6;
    }

    .course-tag {
        display: inline-block;
        padding: 2px 10px;
        background: rgba(102, 126, 234, 0.08);
        border-radius: 12px;
        font-size: 12px;
        color: #667eea;
        margin: 2px;
    }

    .priority-badge {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
        padding: 2px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .documents-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .document-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 12px 16px;
        background: #f8faff;
        border-radius: 10px;
        transition: all 0.3s ease;
    }

    .document-item:hover {
        background: #f1f4ff;
    }

    .document-icon {
        width: 40px;
        height: 40px;
        background: rgba(239, 68, 68, 0.1);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ef4444;
        font-size: 18px;
    }

    .document-info {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .document-name {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a2e;
    }

    .document-size {
        font-size: 12px;
        color: #6b7280;
    }

    .btn-download {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: rgba(102, 126, 234, 0.08);
        color: #667eea;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-download:hover {
        background: #667eea;
        color: white;
    }

    .feedback-box {
        background: #f8faff;
        padding: 20px;
        border-radius: 12px;
        border-left: 4px solid #667eea;
    }

    .feedback-box p {
        font-size: 14px;
        color: #1a1a2e;
        margin: 0 0 8px;
        line-height: 1.6;
    }

    .feedback-date {
        font-size: 12px;
        color: #6b7280;
    }

    .timeline-vertical {
        display: flex;
        flex-direction: column;
        gap: 0;
        position: relative;
        padding-left: 40px;
    }

    .timeline-vertical::before {
        content: '';
        position: absolute;
        left: 18px;
        top: 4px;
        bottom: 4px;
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-item {
        display: flex;
        gap: 16px;
        padding: 12px 0;
        position: relative;
    }

    .tl-dot {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        position: absolute;
        left: -40px;
        z-index: 1;
        color: white;
    }

    .tl-dot.tl-primary { background: #667eea; }
    .tl-dot.tl-success { background: #10b981; }
    .tl-dot.tl-info { background: #3b82f6; }
    .tl-dot.tl-danger { background: #ef4444; }

    .tl-content h6 {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0 0 2px;
    }

    .tl-date {
        font-size: 12px;
        color: #6b7280;
    }

    .sidebar-actions {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .action-btn {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 18px;
        border-radius: 10px;
        font-size: 14px;
        font-weight: 500;
        border: none;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.3s ease;
        width: 100%;
    }

    .action-edit {
        background: rgba(245, 158, 11, 0.08);
        color: #f59e0b;
    }

    .action-edit:hover {
        background: #f59e0b;
        color: white;
    }

    .action-pay {
        background: rgba(16, 185, 129, 0.08);
        color: #10b981;
    }

    .action-pay:hover {
        background: #10b981;
        color: white;
    }

    .action-delete {
        background: rgba(239, 68, 68, 0.08);
        color: #ef4444;
    }

    .action-delete:hover {
        background: #ef4444;
        color: white;
    }

    .sidebar-card .card-header i {
        color: #667eea;
    }

    .info-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .info-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-size: 13px;
        color: #6b7280;
    }

    .info-value {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }

    @media (max-width: 768px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .header-title {
            font-size: 20px;
        }

        .card-body {
            padding: 16px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
let paymentPollInterval = null;

function checkPaymentStatus() {
    const applicationId = {{ $application->id }};
    const statusUrl = '{{ route("student.applications.payment-status", $application) }}';
    const checkBtn = document.querySelector('.action-pay');
    
    if (checkBtn) {
        checkBtn.disabled = true;
        checkBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Checking...';
    }
    
    fetch(statusUrl)
        .then(response => response.json())
        .then(data => {
            if (data.payment_status === 'verified') {
                // Stop polling if active
                if (paymentPollInterval) {
                    clearInterval(paymentPollInterval);
                    paymentPollInterval = null;
                }
                // Show success message and reload
                showPaymentNotification('Payment verified! Reloading...', 'success');
                setTimeout(() => location.reload(), 1500);
            } else if (data.payment_status === 'pending') {
                showPaymentNotification('Payment is still pending. Waiting for confirmation...', 'info');
                // Start polling if not already started
                if (!paymentPollInterval) {
                    paymentPollInterval = setInterval(() => {
                        fetch(statusUrl)
                            .then(r => r.json())
                            .then(updated => {
                                if (updated.payment_status === 'verified') {
                                    clearInterval(paymentPollInterval);
                                    paymentPollInterval = null;
                                    showPaymentNotification('Payment verified! Reloading...', 'success');
                                    setTimeout(() => location.reload(), 1500);
                                }
                            })
                            .catch(() => {});
                    }, 5000); // Poll every 5 seconds
                }
            } else {
                showPaymentNotification('Payment status: ' + (data.message || 'Unknown'), 'warning');
            }
        })
        .catch(error => {
            showPaymentNotification('Unable to check payment status. Please try again.', 'error');
        })
        .finally(() => {
            if (checkBtn) {
                checkBtn.disabled = false;
                checkBtn.innerHTML = '<i class="fas fa-sync"></i> Check Payment Status';
            }
        });
}

// Add inline notification
function showPaymentNotification(message, type = 'info') {
    // Remove existing notification
    const existing = document.querySelector('.payment-notification');
    if (existing) existing.remove();
    
    const colors = {
        success: '#10b981',
        info: '#3b82f6',
        warning: '#f59e0b',
        error: '#ef4444'
    };
    
    const notification = document.createElement('div');
    notification.className = 'payment-notification';
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 14px 20px;
        border-radius: 12px;
        color: white;
        font-size: 14px;
        background: ${colors[type] || colors.info};
        box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        z-index: 9999;
        display: flex;
        align-items: center;
        gap: 12px;
        animation: slideInRight 0.3s ease-out;
        max-width: 400px;
    `;
    notification.innerHTML = `
        <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'}" style="font-size: 18px;"></i>
        <span>${message}</span>
        <button onclick="this.parentElement.remove()" style="background: none; border: none; color: rgba(255,255,255,0.7); cursor: pointer; font-size: 18px; margin-left: auto;">×</button>
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.animation = 'slideInRight 0.3s ease-out reverse';
            setTimeout(() => notification.remove(), 300);
        }
    }, 10000);
}

// Auto-check payment status on page load if payment is pending
document.addEventListener('DOMContentLoaded', function() {
    const paymentStatus = '{{ $application->payment_status }}';
    if (paymentStatus === 'pending' && '{{ $application->transaction_reference }}') {
        // Wait 2 seconds then check
        setTimeout(checkPaymentStatus, 2000);
    }
});
</script>
@endpush
@endsection

