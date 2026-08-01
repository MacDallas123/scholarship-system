@extends('layouts.app')

@section('title', 'Application Details - ' . $application->application_reference)

@section('content')
<div class="admin-show-container">
    <div class="page-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="header-content">
                        <a href="{{ route('admin.applications.index') }}" class="btn-back">
                            <i class="fas fa-arrow-left"></i> Back to Applications
                        </a>
                        <div class="header-info">
                            <h1 class="header-title">{{ $application->application_reference }}</h1>
                            <p class="header-subtitle">
                                Submitted {{ $application->submitted_at ? $application->submitted_at->format('F d, Y H:i') : 'N/A' }}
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
            <div class="col-lg-8">
                <!-- Application Details -->
                <div class="card mb-4">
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
                            <div class="detail-item">
                                <label>Status</label>
                                <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $application->status)) }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Priority</label>
                                <span class="detail-value">{{ $application->is_priority ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Submitted</label>
                                <span class="detail-value">{{ $application->submitted_at ? $application->submitted_at->format('M d, Y H:i') : 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Last Updated</label>
                                <span class="detail-value">{{ $application->updated_at->format('M d, Y H:i') }}</span>
                            </div>
                            @if($application->selected_courses)
                            <div class="detail-item full-width">
                                <label>Selected Courses</label>
                                <span class="detail-value">
                                    @foreach($application->selected_courses as $courseId)
                                        @php $course = \App\Models\Course::find($courseId); @endphp
                                        @if($course) <span class="course-tag">{{ $course->name }}</span> @endif
                                    @endforeach
                                </span>
                            </div>
                            @endif
                            @if($application->additional_notes)
                            <div class="detail-item full-width">
                                <label>Additional Notes</label>
                                <p class="detail-text">{{ $application->additional_notes }}</p>
                            </div>
                            @endif
                            @if($application->additional_requirements)
                            <div class="detail-item full-width">
                                <label>Special Requirements</label>
                                <p class="detail-text">{{ $application->additional_requirements }}</p>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Student Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-user"></i>
                        <h5>Student Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="detail-grid">
                            <div class="detail-item">
                                <label>Full Name</label>
                                <span class="detail-value">{{ $application->student->first_name }} {{ $application->student->last_name }}</span>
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
                            <div class="detail-item">
                                <label>GPA</label>
                                <span class="detail-value">{{ $application->student->gpa ?? 'N/A' }}</span>
                            </div>
                            <div class="detail-item">
                                <label>Institution</label>
                                <span class="detail-value">{{ $application->student->institution_name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-credit-card"></i>
                        <h5>Payment Information</h5>
                    </div>
                    <div class="card-body">
                        @if($application->payment)
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <label>Transaction ID</label>
                                    <span class="detail-value">{{ $application->payment->transaction_id }}</span>
                                </div>
                                <div class="detail-item">
                                    <label>Amount</label>
                                    <span class="detail-value">${{ number_format($application->payment->amount, 2) }}</span>
                                </div>
                                <div class="detail-item">
                                    <label>Currency</label>
                                    <span class="detail-value">{{ $application->payment->currency }}</span>
                                </div>
                                <div class="detail-item">
                                    <label>Payment Method</label>
                                    <span class="detail-value">{{ ucfirst(str_replace('_', ' ', $application->payment->payment_method)) }}</span>
                                </div>
                                <div class="detail-item">
                                    <label>Status</label>
                                    <span class="detail-value">
                                        <span class="payment-status-badge {{ $application->payment->status === 'completed' ? 'status-completed' : ($application->payment->status === 'failed' ? 'status-failed' : 'status-pending') }}">
                                            {{ ucfirst($application->payment->status) }}
                                        </span>
                                    </span>
                                </div>
                                <div class="detail-item">
                                    <label>Paid At</label>
                                    <span class="detail-value">{{ $application->payment->paid_at ? $application->payment->paid_at->format('M d, Y H:i') : 'N/A' }}</span>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> No payment record found for this application.
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Documents -->
                @if($application->documents && $application->documents->count() > 0)
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-file-upload"></i>
                        <h5>Documents ({{ $application->documents->count() }})</h5>
                    </div>
                    <div class="card-body">
                        <div class="documents-list">
                            @foreach($application->documents as $document)
                                <div class="document-item">
                                    <div class="document-icon"><i class="fas fa-file-pdf"></i></div>
                                    <div class="document-info">
                                        <span class="document-name">{{ $document->name }}</span>
                                        <span class="document-size">{{ number_format($document->size / 1024, 1) }} KB</span>
                                    </div>
                                    <a href="{{ route('admin.applications.download', [$application, $document]) }}" class="btn-download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                <!-- Timeline -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-clock"></i>
                        <h5>Application Timeline</h5>
                    </div>
                    <div class="card-body">
                        <div class="timeline-vertical">
                            @forelse($timeline as $event)
                                <div class="timeline-item">
                                    <div class="tl-dot tl-{{ $event['color'] }}">
                                        <i class="fas {{ $event['icon'] }}"></i>
                                    </div>
                                    <div class="tl-content">
                                        <h6>{{ $event['title'] }}</h6>
                                        <p>{{ $event['description'] }}</p>
                                        <span class="tl-date">{{ $event['date']->format('M d, Y H:i') }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-muted">No timeline events available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Actions -->
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-bolt"></i>
                        <h5>Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="sidebar-actions">
                            @if($application->payment_status === 'pending')
                                <a href="{{ route('admin.applications.verify-payment', $application) }}" class="action-btn action-verify">
                                    <i class="fas fa-check-circle"></i> Verify Payment
                                </a>
                            @endif
                            @if(in_array($application->status, ['pending_payment', 'processing', 'reviewed']))
                                <button class="action-btn action-update" onclick="showStatusModal()">
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
                            @endif
                            @if($application->admin_notes)
                                <div class="admin-notes mt-3">
                                    <strong>Admin Notes:</strong>
                                    <p>{{ $application->admin_notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Info -->
                <div class="card mb-4">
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
                                <span class="info-label">Priority</span>
                                <span class="info-value">{{ $application->is_priority ? 'Yes' : 'No' }}</span>
                            </div>
                            <div class="info-item">
                                <span class="info-label">Anonymous</span>
                                <span class="info-value">{{ $application->is_anonymous ? 'Yes' : 'No' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.applications.update-status', $application) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Update Application Status</h5>
                    <button type="button" class="btn-close" onclick="hideStatusModal()"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">New Status</label>
                        <select class="form-select" name="status" required>
                            <option value="processing" {{ $application->status === 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="reviewed" {{ $application->status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="accepted" {{ $application->status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ $application->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="form-group mb-3">
                        <label class="form-label">Admin Notes</label>
                        <textarea class="form-control" name="admin_notes" rows="3" placeholder="Add notes about this decision...">{{ $application->admin_notes }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="hideStatusModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Status</button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('styles')
<style>
    .admin-show-container { background: #f0f2f5; min-height: 100vh; padding-bottom: 40px; }
    .page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 24px 0; margin-bottom: 30px; }
    .header-content { display: flex; flex-direction: column; gap: 12px; }
    .btn-back { color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px; display: inline-flex; align-items: center; gap: 6px; width: fit-content; }
    .btn-back:hover { color: white; }
    .header-title { color: white; font-size: 24px; font-weight: 700; margin: 0; }
    .header-subtitle { color: rgba(255,255,255,0.8); font-size: 14px; margin: 0; }
    .status-badge-lg { display: inline-block; padding: 8px 20px; border-radius: 20px; font-size: 14px; font-weight: 600; }
    .status-badge-lg.status-accepted { background: rgba(16, 185, 129, 0.15); color: #10b981; }
    .status-badge-lg.status-rejected { background: rgba(239, 68, 68, 0.15); color: #ef4444; }
    .status-badge-lg.status-reviewed { background: rgba(59, 130, 246, 0.15); color: #3b82f6; }
    .status-badge-lg.status-processing { background: rgba(245, 158, 11, 0.15); color: #f59e0b; }
    .status-badge-lg.status-pending { background: rgba(107, 114, 128, 0.15); color: #6b7280; }
    .card { background: white; border-radius: 16px; box-shadow: 0 2px 10px rgba(0,0,0,0.04); border: 1px solid rgba(0,0,0,0.04); overflow: hidden; }
    .card-header { padding: 16px 24px; border-bottom: 1px solid rgba(0,0,0,0.04); display: flex; align-items: center; gap: 10px; background: #f8faff; }
    .card-header i { color: #667eea; font-size: 18px; }
    .card-header h5 { font-size: 16px; font-weight: 600; color: #1a1a2e; margin: 0; }
    .card-body { padding: 20px 24px; }
    .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .detail-item { display: flex; flex-direction: column; gap: 4px; }
    .detail-item.full-width { grid-column: 1 / -1; }
    .detail-item label { font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; }
    .detail-value { font-size: 15px; color: #1a1a2e; font-weight: 500; }
    .detail-text { font-size: 14px; color: #4a5568; margin: 0; line-height: 1.6; }
    .course-tag { display: inline-block; padding: 2px 10px; background: rgba(102, 126, 234, 0.08); border-radius: 12px; font-size: 12px; color: #667eea; margin: 2px; }
    .payment-status-badge { padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; }
    .status-completed { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .status-failed { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .status-pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .documents-list { display: flex; flex-direction: column; gap: 8px; }
    .document-item { display: flex; align-items: center; gap: 14px; padding: 12px 16px; background: #f8faff; border-radius: 10px; }
    .document-icon { width: 40px; height: 40px; background: rgba(239, 68, 68, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #ef4444; }
    .document-info { flex: 1; }
    .document-name { font-size: 14px; font-weight: 500; color: #1a1a2e; display: block; }
    .document-size { font-size: 12px; color: #6b7280; }
    .btn-download { width: 36px; height: 36px; border-radius: 8px; background: rgba(102, 126, 234, 0.08); color: #667eea; display: flex; align-items: center; justify-content: center; text-decoration: none; }
    .btn-download:hover { background: #667eea; color: white; }
    .timeline-vertical { display: flex; flex-direction: column; gap: 0; position: relative; padding-left: 40px; }
    .timeline-vertical::before { content: ''; position: absolute; left: 18px; top: 4px; bottom: 4px; width: 2px; background: #e5e7eb; }
    .timeline-item { display: flex; gap: 16px; padding: 12px 0; position: relative; }
    .tl-dot { width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 14px; position: absolute; left: -40px; z-index: 1; color: white; }
    .tl-dot.tl-primary { background: #667eea; }
    .tl-dot.tl-success { background: #10b981; }
    .tl-dot.tl-info { background: #3b82f6; }
    .tl-dot.tl-danger { background: #ef4444; }
    .tl-content h6 { font-size: 14px; font-weight: 600; color: #1a1a2e; margin: 0 0 4px; }
    .tl-content p { font-size: 13px; color: #4a5568; margin: 0 0 2px; }
    .tl-date { font-size: 12px; color: #6b7280; }
    .sidebar-actions { display: flex; flex-direction: column; gap: 10px; }
    .action-btn { display: flex; align-items: center; gap: 10px; padding: 12px 18px; border-radius: 10px; font-size: 14px; font-weight: 500; border: none; cursor: pointer; text-decoration: none; transition: all 0.3s ease; width: 100%; }
    .action-verify { background: rgba(16, 185, 129, 0.08); color: #10b981; }
    .action-verify:hover { background: #10b981; color: white; }
    .action-update { background: rgba(59, 130, 246, 0.08); color: #3b82f6; }
    .action-update:hover { background: #3b82f6; color: white; }
    .admin-notes { background: #f8faff; padding: 12px; border-radius: 8px; border-left: 3px solid #667eea; }
    .admin-notes p { font-size: 14px; color: #4a5568; margin: 4px 0 0; }
    .info-list { display: flex; flex-direction: column; gap: 12px; }
    .info-item { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid rgba(0,0,0,0.03); }
    .info-label { font-size: 13px; color: #6b7280; }
    .info-value { font-size: 14px; font-weight: 600; color: #1a1a2e; }
    .modal-content { border-radius: 16px; border: none; }
    .modal-header { padding: 20px 24px; border-bottom: 1px solid rgba(0,0,0,0.04); }
    .modal-body { padding: 24px; }
    .modal-footer { padding: 16px 24px; border-top: 1px solid rgba(0,0,0,0.04); }
    .form-label { font-weight: 500; color: #374151; font-size: 14px; margin-bottom: 6px; display: block; }
    .form-control, .form-select { border: 2px solid #e5e7eb; border-radius: 10px; padding: 10px 14px; font-size: 14px; }
    .btn-close { background: none; border: none; font-size: 20px; cursor: pointer; color: #6b7280; }
    .btn-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 10px; padding: 10px 24px; font-weight: 600; }
    .btn-secondary { background: #f8faff; color: #374151; border: 2px solid #e5e7eb; border-radius: 10px; padding: 10px 24px; font-weight: 600; }
</style>
@endpush

@push('scripts')
<script>
    function showStatusModal() {
        document.getElementById('statusModal').style.display = 'block';
        document.getElementById('statusModal').classList.add('show');
        document.body.style.overflow = 'hidden';
    }
    function hideStatusModal() {
        document.getElementById('statusModal').style.display = 'none';
        document.getElementById('statusModal').classList.remove('show');
        document.body.style.overflow = '';
    }
    // Close modal on backdrop click
    document.getElementById('statusModal')?.addEventListener('click', function(e) {
        if (e.target === this) hideStatusModal();
    });
</script>
@endpush
@endsection
