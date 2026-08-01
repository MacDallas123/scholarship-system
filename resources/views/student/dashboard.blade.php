{{-- resources/views/student/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- ============================================= -->
    <!-- 1. WELCOME BANNER -->
    <!-- ============================================= -->
    <div class="welcome-banner" data-aos="fade-down">
        <div class="welcome-content">
            <div class="greeting-badge">
                <i class="fas fa-sparkles"></i>
                Welcome back!
            </div>
            <h1>Good {{ $greeting ?? 'Morning' }}, {{ Auth::user()->student->first_name }}! 👋</h1>
            <p class="welcome-subtitle">
                <i class="fas fa-calendar-alt"></i>
                {{ now()->format('l, F j, Y') }} &bull; 
                <span class="text-muted">Your scholarship journey continues</span>
            </p>
            <div class="quick-stats-banner">
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['total_applications'] }}</span>
                    <span class="stat-label">Total Applications</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['pending_applications'] }}</span>
                    <span class="stat-label">In Progress</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">{{ $stats['accepted_applications'] }}</span>
                    <span class="stat-label">Accepted</span>
                </div>
            </div>
        </div>
        <div class="welcome-actions">
            <a href="{{ route('student.applications.create') }}" class="btn-primary-lg">
                <i class="fas fa-plus-circle"></i>
                New Application
                <span class="btn-badge">Start Now</span>
            </a>
            <a href="#application-timeline" class="btn-outline-lg">
                <i class="fas fa-chart-line"></i>
                View Progress
            </a>
        </div>
        <div class="welcome-illustration">
            <div class="illustration-circle">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="floating-icon icon-1"><i class="fas fa-file-alt"></i></div>
            <div class="floating-icon icon-2"><i class="fas fa-check-circle"></i></div>
            <div class="floating-icon icon-3"><i class="fas fa-trophy"></i></div>
        </div>
    </div>

    <!-- ============================================= -->
    <!-- 2. STATISTICS GRID -->
    <!-- ============================================= -->
    <div class="stats-grid" data-aos="fade-up" data-aos-delay="100">
        <!-- Total Applications -->
        <div class="stat-card stat-card-primary">
            <div class="stat-card-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="stat-card-content">
                <h3>{{ $stats['total_applications'] }}</h3>
                <p>Total Applications</p>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>12% from last month</span>
                </div>
            </div>
        </div>

        <!-- Pending -->
        <div class="stat-card stat-card-warning">
            <div class="stat-card-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-card-content">
                <h3>{{ $stats['pending_applications'] }}</h3>
                <p>Pending Review</p>
                <div class="stat-trend trend-neutral">
                    <i class="fas fa-minus"></i>
                    <span>Awaiting response</span>
                </div>
            </div>
        </div>

        <!-- Accepted -->
        <div class="stat-card stat-card-success">
            <div class="stat-card-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-card-content">
                <h3>{{ $stats['accepted_applications'] }}</h3>
                <p>Accepted</p>
                <div class="stat-trend trend-up">
                    <i class="fas fa-arrow-up"></i>
                    <span>5 new this month</span>
                </div>
            </div>
        </div>

        <!-- Rejected -->
        <div class="stat-card stat-card-danger">
            <div class="stat-card-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-card-content">
                <h3>{{ $stats['rejected_applications'] }}</h3>
                <p>Rejected</p>
                <div class="stat-trend trend-neutral">
                    <i class="fas fa-minus"></i>
                    <span>Learn from feedback</span>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================= -->
    <!-- 3. MAIN CONTENT GRID -->
    <!-- ============================================= -->
    <div class="dashboard-grid">
        <!-- LEFT COLUMN -->
        <div class="dashboard-main">
            <!-- Application Timeline -->
            <div class="card timeline-card" id="application-timeline" data-aos="fade-up" data-aos-delay="200">
                <div class="card-header">
                    <div class="card-header-left">
                        <i class="fas fa-calendar-check"></i>
                        <h5>Application Timeline</h5>
                    </div>
                    <a href="{{ route('student.applications.index') }}" class="btn-view-all">
                        View All <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body">
                    @if($recentApplications->count() > 0)
                        <div class="timeline">
                            @foreach($recentApplications as $application)
                                <div class="timeline-item">
                                    <div class="timeline-dot 
                                        @if($application->status === 'accepted') dot-success
                                        @elseif($application->status === 'rejected') dot-danger
                                        @elseif($application->status === 'processing') dot-warning
                                        @else dot-info @endif">
                                    </div>
                                    <div class="timeline-content">
                                        <div class="timeline-header">
                                            <div class="timeline-title">
                                                <span class="app-reference">{{ $application->application_reference }}</span>
                                                <span class="app-status">
                                                    <span class="badge 
                                                        @if($application->status === 'accepted') badge-success
                                                        @elseif($application->status === 'rejected') badge-danger
                                                        @elseif($application->status === 'processing') badge-warning
                                                        @else badge-info @endif">
                                                        {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                                    </span>
                                                </span>
                                            </div>
                                            <span class="timeline-date">{{ $application->created_at->diffForHumans() }}</span>
                                        </div>
                                        <div class="timeline-body">
                                            <p class="university-name">
                                                <i class="fas fa-university"></i>
                                                {{ $application->university->university_name ?? 'N/A' }}
                                            </p>
                                            <div class="timeline-meta">
                                                <span><i class="fas fa-calendar"></i> {{ $application->created_at->format('M d, Y') }}</span>
                                                @if($application->payment)
                                                    <span><i class="fas fa-credit-card"></i> {{ ucfirst($application->payment->status) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="timeline-actions">
                                            <a href="{{ route('student.applications.show', $application) }}" class="btn-sm-primary">
                                                <i class="fas fa-eye"></i> View Details
                                            </a>
                                            @if($application->status === 'pending_payment')
                                                <a href="{{ route('student.applications.show', $application) }}" class="btn-sm-success">
                                                    <i class="fas fa-credit-card"></i> Complete Payment
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-icon">
                                <i class="fas fa-file-alt"></i>
                            </div>
                            <h6>No Applications Yet</h6>
                            <p>Start your scholarship journey by creating your first application.</p>
                            <a href="{{ route('student.applications.create') }}" class="btn-primary">
                                <i class="fas fa-plus-circle"></i> Create Application
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Application Chart -->
            <div class="card chart-card" data-aos="fade-up" data-aos-delay="300">
                <div class="card-header">
                    <div class="card-header-left">
                        <i class="fas fa-chart-bar"></i>
                        <h5>Application Activity</h5>
                    </div>
                    <select class="chart-filter" id="chartFilter">
                        <option value="30">Last 30 Days</option>
                        <option value="60">Last 60 Days</option>
                        <option value="90">Last 90 Days</option>
                        <option value="180">Last 6 Months</option>
                    </select>
                </div>
                <div class="card-body">
                    <canvas id="applicationChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN -->
        <div class="dashboard-sidebar">
            <!-- Quick Actions -->
            <div class="card quick-actions-card" data-aos="fade-up" data-aos-delay="400">
                <div class="card-header">
                    <div class="card-header-left">
                        <i class="fas fa-bolt"></i>
                        <h5>Quick Actions</h5>
                    </div>
                </div>
                <div class="card-body">
                    <div class="actions-grid">
                        <a href="{{ route('student.applications.create') }}" class="action-item action-primary">
                            <div class="action-icon"><i class="fas fa-plus-circle"></i></div>
                            <div class="action-content">
                                <span class="action-title">New Application</span>
                                <span class="action-desc">Start a new scholarship application</span>
                            </div>
                            <span class="action-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                        <a href="{{ route('student.applications.index') }}" class="action-item action-info">
                            <div class="action-icon"><i class="fas fa-list"></i></div>
                            <div class="action-content">
                                <span class="action-title">View Applications</span>
                                <span class="action-desc">Track all your applications</span>
                            </div>
                            <span class="action-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                        <a href="{{ route('student.documents.index') }}" class="action-item action-success">
                            <div class="action-icon"><i class="fas fa-upload"></i></div>
                            <div class="action-content">
                                <span class="action-title">Upload Documents</span>
                                <span class="action-desc">Manage your documents</span>
                            </div>
                            <span class="action-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                        <a href="{{ route('student.profile.edit') }}" class="action-item action-warning">
                            <div class="action-icon"><i class="fas fa-user-edit"></i></div>
                            <div class="action-content">
                                <span class="action-title">Edit Profile</span>
                                <span class="action-desc">Update your personal information</span>
                            </div>
                            <span class="action-arrow"><i class="fas fa-chevron-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Notifications -->
            <div class="card notifications-card" data-aos="fade-up" data-aos-delay="500">
                <div class="card-header">
                    <div class="card-header-left">
                        <i class="fas fa-bell"></i>
                        <h5>Notifications</h5>
                        @if($unreadNotifications->count() > 0)
                            <span class="badge-notification">{{ $unreadNotifications->count() }}</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    @if($unreadNotifications->count() > 0)
                        <div class="notifications-list">
                            @foreach($unreadNotifications as $notification)
                                <div class="notification-item unread" data-id="{{ $notification->id }}">
                                    <div class="notification-icon 
                                        @if($notification->type === 'application') icon-primary
                                        @elseif($notification->type === 'payment') icon-success
                                        @elseif($notification->type === 'status') icon-warning
                                        @else icon-info @endif">
                                        <i class="fas 
                                            @if($notification->type === 'application') fa-file-alt
                                            @elseif($notification->type === 'payment') fa-credit-card
                                            @elseif($notification->type === 'status') fa-sync
                                            @else fa-bell @endif"></i>
                                    </div>
                                    <div class="notification-content">
                                        <div class="notification-header">
                                            <span class="notification-title">{{ $notification->title }}</span>
                                            <span class="notification-time">{{ $notification->created_at->diffForHumans() }}</span>
                                        </div>
                                        <p class="notification-message">{{ $notification->message }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-notifications">
                            <div class="empty-state-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <h6>All caught up!</h6>
                            <p>No new notifications</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card activity-card" data-aos="fade-up" data-aos-delay="600">
                <div class="card-header">
                    <div class="card-header-left">
                        <i class="fas fa-history"></i>
                        <h5>Recent Activity</h5>
                    </div>
                </div>
                <div class="card-body">
                    @if($recentActivity->count() > 0)
                        <div class="activity-list">
                            @foreach($recentActivity as $activity)
                                <div class="activity-item">
                                    <div class="activity-dot"></div>
                                    <div class="activity-content">
                                        <p class="activity-description">{{ $activity->description }}</p>
                                        <span class="activity-time">{{ $activity->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-activity">
                            <p>No recent activity</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================= -->
<!-- STYLES -->
<!-- ============================================= -->
@push('styles')
<style>
    /* ==============================================
       DASHBOARD CONTAINER
    ============================================== */
    .dashboard-container {
        padding: 20px;
        max-width: 1440px;
        margin: 0 auto;
    }

    /* ==============================================
       WELCOME BANNER
    ============================================== */
    .welcome-banner {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 24px;
        padding: 40px 48px;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        display: flex;
        justify-content: space-between;
        align-items: center;
        min-height: 180px;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 500px;
        height: 500px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }

    .welcome-content {
        position: relative;
        z-index: 1;
        flex: 1;
    }

    .greeting-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        padding: 6px 16px;
        border-radius: 20px;
        color: rgba(255,255,255,0.9);
        font-size: 13px;
        font-weight: 500;
        margin-bottom: 12px;
    }

    .welcome-content h1 {
        color: white;
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .welcome-subtitle {
        color: rgba(255,255,255,0.85);
        font-size: 15px;
        margin-bottom: 16px;
    }

    .welcome-subtitle .text-muted {
        color: rgba(255,255,255,0.6);
    }

    .quick-stats-banner {
        display: flex;
        align-items: center;
        gap: 24px;
        background: rgba(255,255,255,0.08);
        backdrop-filter: blur(10px);
        padding: 12px 24px;
        border-radius: 12px;
        border: 1px solid rgba(255,255,255,0.1);
        width: fit-content;
    }

    .stat-item {
        display: flex;
        flex-direction: column;
    }

    .stat-item .stat-number {
        font-size: 20px;
        font-weight: 700;
        color: white;
        line-height: 1.2;
    }

    .stat-item .stat-label {
        font-size: 12px;
        color: rgba(255,255,255,0.7);
    }

    .stat-divider {
        width: 1px;
        height: 30px;
        background: rgba(255,255,255,0.15);
    }

    .welcome-actions {
        display: flex;
        gap: 12px;
        margin-top: 16px;
    }

    .btn-primary-lg {
        padding: 12px 28px;
        background: white;
        color: #667eea;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        border: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-primary-lg:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        color: #667eea;
        text-decoration: none;
    }

    .btn-primary-lg .btn-badge {
        background: rgba(102, 126, 234, 0.1);
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 500;
    }

    .btn-outline-lg {
        padding: 12px 28px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        color: white;
        border-radius: 12px;
        font-weight: 600;
        font-size: 15px;
        border: 1px solid rgba(255,255,255,0.2);
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
    }

    .btn-outline-lg:hover {
        background: rgba(255,255,255,0.2);
        color: white;
        text-decoration: none;
    }

    .welcome-illustration {
        position: relative;
        z-index: 1;
        width: 120px;
        height: 120px;
        flex-shrink: 0;
    }

    .illustration-circle {
        width: 120px;
        height: 120px;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        color: rgba(255,255,255,0.4);
        border: 2px solid rgba(255,255,255,0.1);
    }

    .floating-icon {
        position: absolute;
        background: rgba(255,255,255,0.1);
        backdrop-filter: blur(10px);
        padding: 8px 12px;
        border-radius: 8px;
        color: rgba(255,255,255,0.6);
        font-size: 16px;
        animation: float 3s ease-in-out infinite;
    }

    .floating-icon.icon-1 {
        top: -10px;
        right: -20px;
        animation-delay: 0s;
    }

    .floating-icon.icon-2 {
        bottom: -10px;
        left: -20px;
        animation-delay: 1s;
    }

    .floating-icon.icon-3 {
        top: 50%;
        right: -30px;
        animation-delay: 2s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
    }

    /* ==============================================
       STATS GRID
    ============================================== */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 32px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 24px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    }

    .stat-card-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .stat-card-primary .stat-card-icon {
        background: rgba(102, 126, 234, 0.1);
        color: #667eea;
    }
    .stat-card-warning .stat-card-icon {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }
    .stat-card-success .stat-card-icon {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    .stat-card-danger .stat-card-icon {
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
    }

    .stat-card-content h3 {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
        line-height: 1.2;
    }

    .stat-card-content p {
        color: #6b7280;
        font-size: 14px;
        margin: 2px 0 6px;
    }

    .stat-trend {
        font-size: 12px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 10px;
        border-radius: 12px;
    }

    .stat-trend.trend-up {
        color: #10b981;
        background: rgba(16, 185, 129, 0.08);
    }
    .stat-trend.trend-neutral {
        color: #6b7280;
        background: rgba(107, 114, 128, 0.08);
    }
    .stat-trend.trend-down {
        color: #ef4444;
        background: rgba(239, 68, 68, 0.08);
    }

    /* ==============================================
       DASHBOARD GRID
    ============================================== */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 24px;
    }

    /* ==============================================
       CARDS
    ============================================== */
    .card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
        margin-bottom: 24px;
    }

    .card-header {
        padding: 18px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-header-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .card-header-left i {
        color: #667eea;
        font-size: 18px;
    }

    .card-header-left h5 {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0;
    }

    .card-body {
        padding: 20px 24px;
    }

    .btn-view-all {
        color: #667eea;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-view-all:hover {
        color: #764ba2;
        text-decoration: none;
    }

    /* ==============================================
       TIMELINE
    ============================================== */
    .timeline {
        display: flex;
        flex-direction: column;
        gap: 20px;
        padding: 4px 0;
    }

    .timeline-item {
        display: flex;
        gap: 16px;
        padding: 16px 20px;
        background: #f8faff;
        border-radius: 12px;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .timeline-item:hover {
        background: white;
        border-color: rgba(102, 126, 234, 0.1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.04);
    }

    .timeline-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 4px;
    }

    .timeline-dot.dot-success { background: #10b981; }
    .timeline-dot.dot-danger { background: #ef4444; }
    .timeline-dot.dot-warning { background: #f59e0b; }
    .timeline-dot.dot-info { background: #3b82f6; }

    .timeline-content {
        flex: 1;
    }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 6px;
    }

    .timeline-title {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .app-reference {
        font-weight: 600;
        color: #1a1a2e;
        font-size: 15px;
    }

    .badge {
        padding: 4px 12px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .badge-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .badge-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .badge-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .badge-info { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }

    .timeline-date {
        font-size: 13px;
        color: #6b7280;
        white-space: nowrap;
    }

    .university-name {
        font-size: 14px;
        color: #4a5568;
        margin: 0 0 4px;
    }

    .university-name i {
        color: #667eea;
        font-size: 13px;
        margin-right: 4px;
    }

    .timeline-meta {
        display: flex;
        gap: 16px;
        font-size: 13px;
        color: #6b7280;
    }

    .timeline-meta i {
        font-size: 12px;
        margin-right: 4px;
    }

    .timeline-actions {
        display: flex;
        gap: 8px;
        margin-top: 8px;
    }

    .btn-sm-primary {
        padding: 4px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        background: rgba(102, 126, 234, 0.08);
        color: #667eea;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-sm-primary:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
    }

    .btn-sm-success {
        padding: 4px 14px;
        border-radius: 6px;
        font-size: 13px;
        font-weight: 500;
        background: rgba(16, 185, 129, 0.08);
        color: #10b981;
        border: none;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .btn-sm-success:hover {
        background: #10b981;
        color: white;
        text-decoration: none;
    }

    /* ==============================================
       EMPTY STATES
    ============================================== */
    .empty-state {
        text-align: center;
        padding: 40px 20px;
    }

    .empty-state-icon {
        font-size: 48px;
        color: #d1d5db;
        margin-bottom: 12px;
    }

    .empty-state h6 {
        font-size: 18px;
        color: #1a1a2e;
        margin-bottom: 4px;
    }

    .empty-state p {
        color: #6b7280;
        font-size: 14px;
        margin-bottom: 16px;
    }

    /* ==============================================
       QUICK ACTIONS
    ============================================== */
    .actions-grid {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .action-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 18px;
        border-radius: 10px;
        text-decoration: none;
        transition: all 0.3s ease;
        border: 1px solid transparent;
    }

    .action-item:hover {
        transform: translateX(4px);
        text-decoration: none;
        border-color: rgba(102, 126, 234, 0.1);
    }

    .action-primary { background: rgba(102, 126, 234, 0.05); }
    .action-primary:hover { background: rgba(102, 126, 234, 0.08); }
    .action-info { background: rgba(59, 130, 246, 0.05); }
    .action-info:hover { background: rgba(59, 130, 246, 0.08); }
    .action-success { background: rgba(16, 185, 129, 0.05); }
    .action-success:hover { background: rgba(16, 185, 129, 0.08); }
    .action-warning { background: rgba(245, 158, 11, 0.05); }
    .action-warning:hover { background: rgba(245, 158, 11, 0.08); }

    .action-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .action-primary .action-icon { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .action-info .action-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .action-success .action-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .action-warning .action-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

    .action-content {
        flex: 1;
    }

    .action-title {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
        display: block;
    }

    .action-desc {
        font-size: 12px;
        color: #6b7280;
    }

    .action-arrow {
        color: #d1d5db;
        font-size: 12px;
        transition: all 0.3s ease;
    }

    .action-item:hover .action-arrow {
        color: #667eea;
        transform: translateX(4px);
    }

    /* ==============================================
       NOTIFICATIONS
    ============================================== */
    .badge-notification {
        background: #ef4444;
        color: white;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 10px;
        border-radius: 12px;
        margin-left: 4px;
    }

    .notifications-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .notification-item {
        display: flex;
        gap: 14px;
        padding: 12px 16px;
        border-radius: 10px;
        background: #f8faff;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .notification-item:hover {
        background: #f1f4ff;
    }

    .notification-item.unread {
        background: rgba(102, 126, 234, 0.04);
        border-left: 3px solid #667eea;
    }

    .notification-item.unread:hover {
        background: rgba(102, 126, 234, 0.06);
    }

    .notification-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .notification-icon.icon-primary { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .notification-icon.icon-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .notification-icon.icon-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .notification-icon.icon-info { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }

    .notification-content {
        flex: 1;
    }

    .notification-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2px;
    }

    .notification-title {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }

    .notification-time {
        font-size: 12px;
        color: #6b7280;
    }

    .notification-message {
        font-size: 13px;
        color: #4a5568;
        margin: 0;
    }

    /* ==============================================
       ACTIVITY
    ============================================== */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #667eea;
        flex-shrink: 0;
        margin-top: 6px;
    }

    .activity-content {
        flex: 1;
    }

    .activity-description {
        font-size: 14px;
        color: #1a1a2e;
        margin: 0;
    }

    .activity-time {
        font-size: 12px;
        color: #6b7280;
    }

    /* ==============================================
       CHART
    ============================================== */
    .chart-filter {
        padding: 6px 12px;
        border-radius: 8px;
        border: 1px solid rgba(0,0,0,0.04);
        background: #f8faff;
        font-size: 13px;
        color: #1a1a2e;
        outline: none;
        cursor: pointer;
    }

    .chart-filter:focus {
        border-color: #667eea;
    }

    /* ==============================================
       RESPONSIVE
    ============================================== */
    @media (max-width: 1200px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 992px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .welcome-banner {
            flex-direction: column;
            text-align: center;
            padding: 32px 24px;
        }

        .quick-stats-banner {
            width: 100%;
            justify-content: center;
        }

        .welcome-actions {
            justify-content: center;
            flex-wrap: wrap;
        }

        .welcome-illustration {
            display: none;
        }
    }

    @media (max-width: 576px) {
        .stats-grid {
            grid-template-columns: 1fr;
        }

        .timeline-header {
            flex-direction: column;
        }

        .timeline-actions {
            flex-wrap: wrap;
        }

        .quick-stats-banner {
            flex-wrap: wrap;
            gap: 12px;
        }

        .stat-divider {
            display: none;
        }

        .card-body {
            padding: 16px;
        }

        .card-header {
            padding: 14px 16px;
            flex-wrap: wrap;
            gap: 8px;
        }

        .welcome-content h1 {
            font-size: 24px;
        }
    }
</style>
@endpush

<!-- ============================================= -->
<!-- SCRIPTS -->
<!-- ============================================= -->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize AOS
        if (typeof AOS !== 'undefined') {
            AOS.init({
                duration: 800,
                once: true,
                offset: 50
            });
        }

        // =============================================
        // Application Chart
        // =============================================
        const ctx = document.getElementById('applicationChart');
        if (ctx) {
            const chartData = @json($applicationTimeline ?? []);
            
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: chartData.map(item => {
                        const date = new Date(item.date);
                        return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
                    }),
                    datasets: [{
                        label: 'Applications',
                        data: chartData.map(item => item.count),
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.05)',
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#667eea',
                        pointBorderColor: 'white',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'white',
                            titleColor: '#1a1a2e',
                            bodyColor: '#4a5568',
                            borderColor: 'rgba(0,0,0,0.04)',
                            borderWidth: 1,
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    return context.parsed.y + ' application' + (context.parsed.y !== 1 ? 's' : '');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                            grid: {
                                display: true,
                                color: 'rgba(0,0,0,0.03)'
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    }
                }
            });
        }
    });
</script>
@endpush