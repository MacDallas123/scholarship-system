{{-- resources/views/admin/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="admin-container">
    <!-- Header -->
    <div class="admin-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <div>
                            <h1 class="header-title">Admin Dashboard</h1>
                            <p class="header-subtitle">Overview of all activities, applications, and payments</p>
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
            <!-- Total Users -->
            <div class="stat-card stat-primary">
                <div class="stat-icon"><i class="fas fa-users"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['total_users'] }}</span>
                    <span class="stat-label">Total Users</span>
                    <div class="stat-details">
                        <span>{{ $stats['total_students'] }} Students</span>
                        <span>{{ $stats['total_universities'] }} Universities</span>
                    </div>
                </div>
            </div>

            <!-- Total Applications -->
            <div class="stat-card stat-info">
                <div class="stat-icon"><i class="fas fa-file-alt"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['total_applications'] }}</span>
                    <span class="stat-label">Total Applications</span>
                    <div class="stat-details">
                        <span class="text-warning">{{ $stats['pending_applications'] }} Pending</span>
                        <span class="text-success">{{ $stats['accepted_applications'] }} Accepted</span>
                    </div>
                </div>
            </div>

            <!-- Revenue -->
            <div class="stat-card stat-success">
                <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-info">
                    <span class="stat-number">${{ number_format($stats['total_revenue'], 2) }}</span>
                    <span class="stat-label">Total Revenue</span>
                    <div class="stat-details">
                        <span>{{ $stats['total_payments'] }} Payments</span>
                        <span class="text-danger">{{ $stats['failed_payments'] }} Failed</span>
                    </div>
                </div>
            </div>

            <!-- New Today -->
            <div class="stat-card stat-warning">
                <div class="stat-icon"><i class="fas fa-user-plus"></i></div>
                <div class="stat-info">
                    <span class="stat-number">{{ $stats['new_users_today'] }}</span>
                    <span class="stat-label">New Today</span>
                    <div class="stat-details">
                        <span>{{ $stats['new_applications_today'] }} Applications</span>
                        <span>${{ number_format($stats['revenue_today'], 2) }} Revenue</span>
                    </div>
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

        <!-- Recent Activity -->
        <div class="row">
            <div class="col-lg-6">
                <div class="activity-card">
                    <div class="activity-header">
                        <h6 class="activity-title">
                            <i class="fas fa-file-alt text-primary"></i> Recent Applications
                        </h6>
                        <a href="{{ route('admin.applications.index') }}" class="btn-view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="activity-body">
                        @foreach($stats['recent_applications'] as $application)
                            <div class="activity-item">
                                <div class="activity-icon" style="background: 
                                    @if($application->status === 'accepted') #10b981
                                    @elseif($application->status === 'rejected') #ef4444
                                    @elseif($application->status === 'processing') #f59e0b
                                    @else #3b82f6 @endif;">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title-text">
                                        <strong>{{ $application->application_reference }}</strong>
                                        <span class="badge 
                                            @if($application->status === 'accepted') badge-success
                                            @elseif($application->status === 'rejected') badge-danger
                                            @elseif($application->status === 'processing') badge-warning
                                            @else badge-info @endif">
                                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                        </span>
                                    </div>
                                    <div class="activity-details">
                                        <span>{{ $application->student->first_name }} {{ $application->student->last_name }}</span>
                                        <span>{{ $application->university->university_name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="activity-time">
                                        <i class="fas fa-clock"></i> {{ $application->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <!-- Recent Payments -->
                <div class="activity-card">
                    <div class="activity-header">
                        <h6 class="activity-title">
                            <i class="fas fa-credit-card text-success"></i> Recent Payments
                        </h6>
                        <a href="{{ route('admin.payments.index') }}" class="btn-view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="activity-body">
                        @foreach($stats['recent_payments'] as $payment)
                            <div class="activity-item">
                                <div class="activity-icon" style="background: 
                                    @if($payment->status === 'completed') #10b981
                                    @elseif($payment->status === 'failed') #ef4444
                                    @else #f59e0b @endif;">
                                    <i class="fas fa-credit-card"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title-text">
                                        <strong>{{ $payment->transaction_id }}</strong>
                                        <span class="badge 
                                            @if($payment->status === 'completed') badge-success
                                            @elseif($payment->status === 'failed') badge-danger
                                            @else badge-warning @endif">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </div>
                                    <div class="activity-details">
                                        <span>${{ number_format($payment->amount, 2) }}</span>
                                        <span>{{ $payment->application->student->full_name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="activity-time">
                                        <i class="fas fa-clock"></i> {{ $payment->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Recent Registrations -->
                <div class="activity-card mt-3">
                    <div class="activity-header">
                        <h6 class="activity-title">
                            <i class="fas fa-user-plus text-info"></i> Recent Registrations
                        </h6>
                        <a href="{{ route('admin.students.index') }}" class="btn-view-all">
                            View All <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                    <div class="activity-body">
                        @foreach($stats['recent_registrations'] as $user)
                            <div class="activity-item">
                                <div class="activity-icon" style="background: #3b82f6;">
                                    <i class="fas fa-user"></i>
                                </div>
                                <div class="activity-content">
                                    <div class="activity-title-text">
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                    <div class="activity-details">
                                        <span>{{ $user->email }}</span>
                                        <span>{{ $user->student->nationality ?? 'N/A' }}</span>
                                    </div>
                                    <div class="activity-time">
                                        <i class="fas fa-clock"></i> {{ $user->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .admin-container {
        background: #f0f2f5;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    .admin-header {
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

    /* Stats Grid */
    .stats-grid {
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
        border: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 16px;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.08);
    }

    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        flex-shrink: 0;
    }

    .stat-primary .stat-icon { background: rgba(102, 126, 234, 0.1); color: #667eea; }
    .stat-info .stat-icon { background: rgba(59, 130, 246, 0.1); color: #3b82f6; }
    .stat-success .stat-icon { background: rgba(16, 185, 129, 0.1); color: #10b981; }
    .stat-warning .stat-icon { background: rgba(245, 158, 11, 0.1); color: #f59e0b; }

    .stat-info {
        flex: 1;
    }

    .stat-number {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        display: block;
        line-height: 1.2;
    }

    .stat-label {
        font-size: 14px;
        color: #6b7280;
    }

    .stat-details {
        display: flex;
        gap: 12px;
        font-size: 12px;
        margin-top: 4px;
        color: #6b7280;
    }

    .stat-details span {
        background: #f8faff;
        padding: 2px 10px;
        border-radius: 12px;
    }

    .stat-details .text-warning { color: #f59e0b; }
    .stat-details .text-success { color: #10b981; }
    .stat-details .text-danger { color: #ef4444; }

    /* Charts */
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
        height: 280px;
        position: relative;
    }

    /* Activity Cards */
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
        max-height: 400px;
        overflow-y: auto;
    }

    .activity-item {
        display: flex;
        gap: 12px;
        padding: 12px 8px;
        border-bottom: 1px solid rgba(0,0,0,0.03);
        transition: background 0.2s ease;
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

    .activity-time {
        font-size: 12px;
        color: #9ca3af;
        margin-top: 2px;
    }

    .activity-time i {
        margin-right: 4px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .stats-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 992px) {
        .charts-row {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .header-title {
            font-size: 22px;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .stat-card {
            padding: 16px 20px;
        }

        .stat-number {
            font-size: 24px;
        }

        .activity-details {
            flex-direction: column;
            gap: 4px;
        }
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
            const statusData = @json($stats['applications_by_status']);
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
            const monthlyData = @json($stats['monthly_applications']);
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
                        legend: {
                            display: false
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
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection