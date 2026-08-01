{{-- resources/views/student/applications/index.blade.php --}}
@extends('layouts.app')

@section('title', 'My Applications')

@section('content')
<div class="applications-container">
    <!-- Header -->
    <div class="page-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div>
                            <h1 class="header-title">My Applications</h1>
                            <p class="header-subtitle">Track and manage all your scholarship applications</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('student.applications.create') }}" class="btn-primary-action">
                        <i class="fas fa-plus"></i> New Application
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Statistics -->
        <div class="stats-row">
            <div class="stat-card stat-total">
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ array_sum($statusCounts) }}</span>
                    <span class="stat-label">Total Applications</span>
                </div>
            </div>
            <div class="stat-card stat-pending">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $statusCounts['pending_payment'] ?? 0 }}</span>
                    <span class="stat-label">Pending</span>
                </div>
            </div>
            <div class="stat-card stat-accepted">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $statusCounts['accepted'] ?? 0 }}</span>
                    <span class="stat-label">Accepted</span>
                </div>
            </div>
            <div class="stat-card stat-rejected">
                <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $statusCounts['rejected'] ?? 0 }}</span>
                    <span class="stat-label">Rejected</span>
                </div>
            </div>
        </div>

        <!-- Applications Table -->
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">
                    <i class="fas fa-list"></i> All Applications
                </div>
                <div class="table-card-actions">
                    <div class="search-box">
                        <i class="fas fa-search"></i>
                        <input type="text" placeholder="Search applications..." id="searchInput">
                    </div>
                    <select class="filter-select" id="statusFilter">
                        <option value="all">All Status</option>
                        <option value="pending_payment">Pending Payment</option>
                        <option value="processing">Processing</option>
                        <option value="reviewed">Reviewed</option>
                        <option value="accepted">Accepted</option>
                        <option value="rejected">Rejected</option>
                    </select>
                </div>
            </div>
            <div class="table-card-body">
                @if($applications->count() > 0)
                    <div class="table-responsive">
                        <table class="applications-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>University</th>
                                    <th>Courses</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Payment</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $application)
                                    <tr>
                                        <td>
                                            <div class="app-reference">
                                                <span class="ref-code">{{ $application->application_reference }}</span>
                                                @if($application->is_priority)
                                                    <span class="badge-priority">Priority</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <div class="app-university">
                                                @if($application->university)
                                                    <span class="uni-name">{{ $application->university->university_name }}</span>
                                                    <span class="uni-country">{{ $application->university->country }}</span>
                                                @else
                                                    <span class="text-muted">N/A</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            @if($application->selected_courses)
                                                @foreach(array_slice($application->selected_courses, 0, 2) as $courseId)
                                                    @php $course = App\Models\Course::find($courseId); @endphp
                                                    @if($course)
                                                        <span class="course-badge">{{ $course->name }}</span>
                                                    @endif
                                                @endforeach
                                                @if(count($application->selected_courses) > 2)
                                                    <span class="course-badge more">+{{ count($application->selected_courses) - 2 }}</span>
                                                @endif
                                            @endif
                                        </td>
                                        <td>
                                            <span class="status-badge 
                                                @if($application->status === 'accepted') status-accepted
                                                @elseif($application->status === 'rejected') status-rejected
                                                @elseif($application->status === 'reviewed') status-reviewed
                                                @elseif($application->status === 'processing') status-processing
                                                @else status-pending @endif">
                                                {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="date-text">
                                                {{ $application->submitted_at ? $application->submitted_at->format('M d, Y') : 'N/A' }}
                                            </span>
                                        </td>
                                        <td>
                                            @if($application->payment)
                                                <span class="payment-badge 
                                                    @if($application->payment->status === 'completed') payment-completed
                                                    @elseif($application->payment->status === 'failed') payment-failed
                                                    @else payment-pending @endif">
                                                    {{ ucfirst($application->payment->status) }}
                                                </span>
                                            @else
                                                <span class="payment-badge payment-none">Not paid</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('student.applications.show', $application) }}" 
                                                   class="btn-action btn-view" title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if(in_array($application->status, ['draft', 'pending_payment']))
                                                    <a href="{{ route('student.applications.edit', $application) }}" 
                                                       class="btn-action btn-edit" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                @endif
                                                @if($application->status === 'pending_payment')
                                                    <a href="{{ route('student.applications.show', $application) }}" 
                                                       class="btn-action btn-pay" title="Complete Payment">
                                                        <i class="fas fa-credit-card"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="table-footer">
                        {{ $applications->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>No Applications Yet</h5>
                        <p>Start your scholarship journey by creating your first application.</p>
                        <a href="{{ route('student.applications.create') }}" class="btn-primary-action">
                            <i class="fas fa-plus"></i> Create Application
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* ==============================================
       CONTAINER
    ============================================== */
    .applications-container {
        background: #f0f2f5;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    /* ==============================================
       HEADER
    ============================================== */
    .page-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 0;
        margin-bottom: 30px;
        box-shadow: 0 4px 20px rgba(102, 126, 234, 0.3);
    }

    .header-content {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .header-icon {
        width: 56px;
        height: 56px;
        background: rgba(255,255,255,0.15);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        backdrop-filter: blur(10px);
    }

    .header-title {
        color: white;
        font-size: 28px;
        font-weight: 700;
        margin: 0;
    }

    .header-subtitle {
        color: rgba(255,255,255,0.85);
        font-size: 15px;
        margin: 0;
    }

    .btn-primary-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background: white;
        color: #667eea;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-primary-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        color: #667eea;
        text-decoration: none;
    }

    /* ==============================================
       STATS
    ============================================== */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .stat-total .stat-icon { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .stat-pending .stat-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .stat-accepted .stat-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .stat-rejected .stat-icon { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    .stat-info {
        display: flex;
        flex-direction: column;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
    }

    /* ==============================================
       TABLE
    ============================================== */
    .table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .table-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 16px;
    }

    .table-card-title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .table-card-title i {
        color: #667eea;
    }

    .table-card-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        flex-wrap: wrap;
    }

    .search-box {
        position: relative;
        display: flex;
        align-items: center;
    }

    .search-box i {
        position: absolute;
        left: 12px;
        color: #9ca3af;
        font-size: 14px;
    }

    .search-box input {
        padding: 8px 12px 8px 36px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        width: 200px;
        transition: all 0.3s ease;
        background: #f8faff;
    }

    .search-box input:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
        background: white;
    }

    .filter-select {
        padding: 8px 12px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        background: #f8faff;
        color: #374151;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .filter-select:focus {
        outline: none;
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
    }

    .table-card-body {
        padding: 0;
        overflow-x: auto;
    }

    .applications-table {
        width: 100%;
        border-collapse: collapse;
    }

    .applications-table thead {
        background: #f8faff;
    }

    .applications-table th {
        padding: 12px 20px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #6b7280;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }

    .applications-table td {
        padding: 14px 20px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        vertical-align: middle;
    }

    .applications-table tbody tr {
        transition: all 0.2s ease;
    }

    .applications-table tbody tr:hover {
        background: #f8faff;
    }

    .applications-table tbody tr:last-child td {
        border-bottom: none;
    }

    /* ==============================================
       TABLE CONTENT
    ============================================== */
    .app-reference {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .ref-code {
        font-weight: 600;
        color: #1a1a2e;
        font-size: 14px;
    }

    .badge-priority {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .app-university {
        display: flex;
        flex-direction: column;
    }

    .uni-name {
        font-weight: 500;
        color: #1a1a2e;
        font-size: 14px;
    }

    .uni-country {
        font-size: 12px;
        color: #6b7280;
    }

    .course-badge {
        display: inline-block;
        padding: 2px 10px;
        background: rgba(102, 126, 234, 0.05);
        border-radius: 12px;
        font-size: 11px;
        color: #667eea;
        margin: 2px;
        font-weight: 500;
    }

    .course-badge.more {
        background: #e5e7eb;
        color: #6b7280;
    }

    .status-badge {
        display: inline-flex;
        padding: 4px 14px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .status-accepted { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .status-rejected { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .status-reviewed { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .status-processing { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .status-pending { background: rgba(107, 114, 128, 0.1); color: #6b7280; }

    .date-text {
        font-size: 14px;
        color: #374151;
    }

    .payment-badge {
        display: inline-flex;
        padding: 3px 12px;
        border-radius: 12px;
        font-size: 12px;
        font-weight: 500;
    }

    .payment-completed { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .payment-failed { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .payment-pending { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .payment-none { background: #e5e7eb; color: #6b7280; }

    .action-buttons {
        display: flex;
        gap: 6px;
    }

    .btn-action {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 14px;
    }

    .btn-action:hover {
        text-decoration: none;
        transform: scale(1.1);
    }

    .btn-view {
        background: rgba(59, 130, 246, 0.08);
        color: #3b82f6;
    }

    .btn-view:hover {
        background: #3b82f6;
        color: white;
    }

    .btn-edit {
        background: rgba(245, 158, 11, 0.08);
        color: #f59e0b;
    }

    .btn-edit:hover {
        background: #f59e0b;
        color: white;
    }

    .btn-pay {
        background: rgba(16, 185, 129, 0.08);
        color: #10b981;
    }

    .btn-pay:hover {
        background: #10b981;
        color: white;
    }

    .table-footer {
        padding: 16px 24px;
        border-top: 1px solid rgba(0,0,0,0.04);
        display: flex;
        justify-content: center;
    }

    /* ==============================================
       EMPTY STATE
    ============================================== */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .empty-icon {
        font-size: 64px;
        color: #d1d5db;
        margin-bottom: 16px;
    }

    .empty-state h5 {
        font-size: 20px;
        color: #1a1a2e;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #6b7280;
        font-size: 15px;
        margin-bottom: 20px;
    }

    /* ==============================================
       RESPONSIVE
    ============================================== */
    @media (max-width: 992px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }

        .page-header {
            padding: 20px 0;
        }

        .header-title {
            font-size: 22px;
        }
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .table-card-header {
            flex-direction: column;
            align-items: stretch;
        }

        .table-card-actions {
            flex-direction: column;
        }

        .search-box input {
            width: 100%;
        }

        .filter-select {
            width: 100%;
        }

        .applications-table {
            font-size: 13px;
        }

        .applications-table th,
        .applications-table td {
            padding: 10px 12px;
        }
    }

    @media (max-width: 576px) {
        .stats-row {
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .stat-card {
            padding: 14px 16px;
        }

        .stat-number {
            font-size: 22px;
        }

        .header-title {
            font-size: 18px;
        }

        .btn-primary-action {
            padding: 10px 16px;
            font-size: 13px;
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
@endsection