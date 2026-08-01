{{-- resources/views/university/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'University Dashboard')

@section('content')
<div class="university-container">
    <!-- Header -->
    <div class="university-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <div>
                            <h1 class="header-title">{{ $university->university_name ?? 'University' }} Dashboard</h1>
                            <p class="header-subtitle">Manage applications and track progress</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <span class="header-date">
                        <i class="fas fa-calendar-alt"></i>
                        {{ now()->format('l, F j, Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['total_applications'] }}</span>
                    <span class="stat-label">Total Applications</span>
                </div>
            </div>

            <div class="stat-card stat-warning">
                <div class="stat-icon"><i class="fas fa-clock"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['pending_applications'] }}</span>
                    <span class="stat-label">Pending</span>
                </div>
            </div>

            <div class="stat-card stat-info">
                <div class="stat-icon"><i class="fas fa-spinner"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['processing_applications'] }}</span>
                    <span class="stat-label">Processing</span>
                </div>
            </div>

            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['accepted_applications'] }}</span>
                    <span class="stat-label">Accepted</span>
                </div>
            </div>

            <div class="stat-card stat-danger">
                <div class="stat-icon"><i class="fas fa-times-circle"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['rejected_applications'] }}</span>
                    <span class="stat-label">Rejected</span>
                </div>
            </div>

            <div class="stat-card stat-primary-light">
                <div class="stat-icon"><i class="fas fa-user-plus"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['new_applications_today'] }}</span>
                    <span class="stat-label">New Today</span>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="charts-row">
            <div class="chart-card">
                <div class="chart-header">
                    <h6 class="chart-title">Applications by Status</h6>
                </div>
                <div class="chart-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-header">
                    <h6 class="chart-title">Monthly Applications</h6>
                </div>
                <div class="chart-body">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Applications & Country Distribution -->
        <div class="row">
            <div class="col-lg-8">
                <div class="activity-card">
                    <div class="activity-header">
                        <h6 class="activity-title">
                            <i class="fas fa-file-alt text-primary"></i> Recent Applications
                        </h6>
                        <a href="{{ route('university.applications.index') }}" class="btn-view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="activity-body">
                        @forelse($recentApplications as $application)
                            <div class="activity-item">
                                <div class="activity-icon" style="background: 
                                    @if($application->status === 'accepted') #10b981
                                    @elseif($application->status === 'rejected') #ef4444
                                    @elseif($application->status === 'processing') #f59e0b
                                    @else #3b82f6 @endif;">
                                    <i class="fas fa-user-graduate"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title-text">
                                        <strong>{{ $application->student->first_name ?? '' }} {{ $application->student->last_name ?? '' }}</strong>
                                        <span class="badge 
                                            @if($application->status === 'accepted') badge-success
                                            @elseif($application->status === 'rejected') badge-danger
                                            @elseif($application->status === 'processing') badge-warning
                                            @else badge-info @endif">
                                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                        </span>
                                    </div>
                                    <div class="activity-details">
                                        <span><i class="fas fa-hashtag"></i> {{ $application->application_reference }}</span>
                                        <span><i class="fas fa-envelope"></i> {{ $application->student->user->email ?? 'N/A' }}</span>
                                    </div>
                                    <div class="activity-time">
                                        <i class="fas fa-clock"></i> {{ $application->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <div class="activity-actions">
                                    <a href="{{ route('university.applications.show', $application) }}" class="btn-sm-icon" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-inbox empty-icon"></i>
                                <p class="empty-text">No applications received yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="activity-card">
                    <div class="activity-header">
                        <h6 class="activity-title">
                            <i class="fas fa-globe text-info"></i> Top Countries
                        </h6>
                    </div>
                    <div class="activity-body">
                        @forelse($applicationsByCountry as $country)
                            <div class="country-item">
                                <div class="country-flag">
                                    <i class="fas fa-flag"></i>
                                </div>
                                <div class="country-info">
                                    <span class="country-name">{{ $country->nationality ?? 'Unknown' }}</span>
                                    <div class="country-bar">
                                        <div class="country-bar-fill" style="width: {{ min(100, ($country->total / max(1, $applicationsByCountry->first()->total)) * 100) }}%"></div>
                                    </div>
                                </div>
                                <span class="country-count">{{ $country->total }}</span>
                            </div>
                        @empty
                            <div class="empty-state">
                                <i class="fas fa-globe empty-icon"></i>
                                <p class="empty-text">No data available</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="activity-card mt-3">
                    <div class="activity-header">
                        <h6 class="activity-title">
                            <i class="fas fa-chart-line text-success"></i> Quick Stats
                        </h6>
                    </div>
                    <div class="activity-body">
                        <div class="quick-stat-item">
                            <span class="quick-stat-label">Review Rate</span>
                            <span class="quick-stat-value">
                                @if($stats['total_applications'] > 0)
                                    {{ round(($stats['reviewed_applications'] / $stats['total_applications']) * 100) }}%
                                @else
                                    0%
                                @endif
                            </span>
                        </div>
                        <div class="quick-stat-item">
                            <span class="quick-stat-label">Acceptance Rate</span>
                            <span class="quick-stat-value text-success">
                                @if($stats['total_applications'] > 0)
                                    {{ round(($stats['accepted_applications'] / $stats['total_applications']) * 100) }}%
                                @else
                                    0%
                                @endif
                            </span>
                        </div>
                        <div class="quick-stat-item">
                            <span class="quick-stat-label">This Week</span>
                            <span class="quick-stat-value text-info">{{ $stats['new_applications_this_week'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .university-container {
        background: #f0f2f5;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    .university-header {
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

    .header-date {
        color: rgba(255,255,255,0.8);
        font-size: 14px;
        padding: 8px 16px;
        background: rgba(255,255,255,0.1);
        border-radius: 8px;
        backdrop-filter: blur(10px);
        display: inline-block;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 16px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 16px 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 14px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }

    .stat-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }

    .stat-primary .stat-icon { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .stat-info .stat-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .stat-success .stat-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .stat-warning .stat-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .stat-danger .stat-icon { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .stat-primary-light .stat-icon { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }

    .stat-number {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
        display: block;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 13px;
        color: #6b7280;
    }

    .charts-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }

    .chart-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .chart-header {
        padding: 16px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }

    .chart-title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0;
    }

    .chart-body {
        padding: 20px;
        height: 260px;
        position: relative;
    }

    .activity-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .activity-header {
        padding: 16px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .activity-title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-view-all {
        color: #667eea;
        font-size: 14px;
        font-weight: 500;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .btn-view-all:hover {
        color: #764ba2;
        text-decoration: none;
    }

    .activity-body {
        padding: 8px 16px;
        max-height: 420px;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        padding: 12px 8px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        transition: background 0.2s ease;
        align-items: center;
    }

    .activity-item:hover {
        background: #f8faff;
    }

    .activity-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
        min-width: 0;
    }

    .activity-title-text {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .activity-title-text strong {
        font-size: 14px;
        color: #1a1a2e;
    }

    .badge {
        padding: 2px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-success { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .badge-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; }
    .badge-warning { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }
    .badge-info { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }

    .activity-details {
        display: flex;
        gap: 16px;
        font-size: 13px;
        color: #6b7280;
        margin-top: 2px;
    }

    .activity-details i {
        margin-right: 4px;
        font-size: 12px;
    }

    .activity-time {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 2px;
    }

    .activity-time i {
        margin-right: 4px;
    }

    .activity-actions {
        flex-shrink: 0;
    }

    .btn-sm-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(102, 126, 234, 0.08);
        color: #667eea;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .btn-sm-icon:hover {
        background: #667eea;
        color: white;
        text-decoration: none;
    }

    .empty-state {
        text-align: center;
        padding: 30px 20px;
    }

    .empty-icon {
        font-size: 40px;
        color: #d1d5db;
        margin-bottom: 8px;
    }

    .empty-text {
        color: #6b7280;
        font-size: 14px;
        margin: 0;
    }

    .country-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 4px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .country-item:last-child {
        border-bottom: none;
    }

    .country-flag {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .country-info {
        flex: 1;
    }

    .country-name {
        font-size: 14px;
        font-weight: 500;
        color: #1a1a2e;
        display: block;
        margin-bottom: 4px;
    }

    .country-bar {
        height: 4px;
        background: #e5e7eb;
        border-radius: 4px;
        overflow: hidden;
    }

    .country-bar-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border-radius: 4px;
        transition: width 0.5s ease;
    }

    .country-count {
        font-size: 16px;
        font-weight: 700;
        color: #1a1a2e;
    }

    .quick-stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 4px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
    }

    .quick-stat-item:last-child {
        border-bottom: none;
    }

    .quick-stat-label {
        font-size: 14px;
        color: #4a5568;
    }

    .quick-stat-value {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
    }

    .quick-stat-value.text-success { color: #10b981; }
    .quick-stat-value.text-info { color: #3b82f6; }

    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 992px) {
        .charts-row {
            grid-template-columns: 1fr;
        }
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .header-title { font-size: 22px; }
        .stats-grid { grid-template-columns: 1fr; }
        .activity-details { flex-direction: column; gap: 4px; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Status Chart
        const statusCtx = document.getElementById('statusChart');
        if (statusCtx) {
            const statusData = @json($applicationsByStatus ?? []);
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(statusData).map(key => key.replace('_', ' ').toUpperCase()),
                    datasets: [{
                        data: Object.values(statusData),
                        backgroundColor: ['#3b82f6', '#f59e0b', '#8b5cf6', '#10b981', '#ef4444'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                padding: 16,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        }
                    }
                }
            });
        }

        // Monthly Chart
        const monthlyCtx = document.getElementById('monthlyChart');
        if (monthlyCtx) {
            const monthlyData = @json($monthlyApplications ?? []);
            const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: monthlyData.map(item => monthNames[item.month - 1]),
                    datasets: [{
                        label: 'Applications',
                        data: monthlyData.map(item => item.total),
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
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 },
                            grid: { display: true, color: 'rgba(0,0,0,0.03)' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection

