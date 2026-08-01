@extends('layouts.app')

@section('title', 'Manage Applications')

@section('content')
<div class="admin-applications-container">
    <div class="page-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <div class="header-content">
                        <div class="header-icon"><i class="fas fa-file-alt"></i></div>
                        <div>
                            <h1 class="header-title">Applications Management</h1>
                            <p class="header-subtitle">View, filter, and manage all student applications</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('admin.applications.export', request()->query()) }}" class="btn-export">
                        <i class="fas fa-download"></i> Export CSV
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid">
        <!-- Filters -->
        <div class="filters-card">
            <form method="GET" action="{{ route('admin.applications.index') }}">
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="filter-label">Search</label>
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Reference, student, email..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="all">All Status</option>
                            <option value="pending_payment" {{ request('status') == 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                            <option value="reviewed" {{ request('status') == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="filter-label">Payment</label>
                        <select name="payment_status" class="form-select">
                            <option value="all">All Payments</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="verified" {{ request('payment_status') == 'verified' ? 'selected' : '' }}>Verified</option>
                            <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>Failed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="filter-label">From</label>
                        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-2">
                        <label class="filter-label">To</label>
                        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-filter w-100">
                            <i class="fas fa-filter"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Status Summary -->
        <div class="status-summary">
            @foreach(['pending_payment', 'processing', 'reviewed', 'accepted', 'rejected'] as $status)
                <div class="summary-item {{ request('status') == $status ? 'active' : '' }}"
                     onclick="window.location='{{ route('admin.applications.index', array_merge(request()->query(), ['status' => $status])) }}'">
                    <span class="summary-count">{{ $statusCounts[$status] ?? 0 }}</span>
                    <span class="summary-label">{{ ucfirst(str_replace('_', ' ', $status)) }}</span>
                </div>
            @endforeach
        </div>

        <!-- Applications Table -->
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-title">
                    <i class="fas fa-list"></i> All Applications ({{ $applications->total() }})
                </div>
            </div>
            <div class="table-card-body">
                @if($applications->count() > 0)
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Student</th>
                                    <th>University</th>
                                    <th>Status</th>
                                    <th>Payment</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($applications as $application)
                                    <tr>
                                        <td>
                                            <span class="ref-code">{{ $application->application_reference }}</span>
                                            @if($application->is_priority)
                                                <span class="priority-badge">Priority</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="student-info">
                                                <span class="student-name">{{ $application->student->first_name ?? '' }} {{ $application->student->last_name ?? '' }}</span>
                                                <span class="student-email">{{ $application->student->user->email ?? '' }}</span>
                                            </div>
                                        </td>
                                        <td>{{ $application->university->university_name ?? 'N/A' }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $application->status }}">
                                                {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="payment-badge payment-{{ $application->payment_status ?? 'none' }}">
                                                {{ ucfirst($application->payment_status ?? 'None') }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="date-text">{{ $application->created_at->format('M d, Y') }}</span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="{{ route('admin.applications.show', $application) }}" class="btn-action btn-view" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                @if($application->payment_status === 'pending')
                                                    <a href="{{ route('admin.applications.verify-payment', $application) }}" class="btn-action btn-verify" title="Verify Payment">
                                                        <i class="fas fa-check-double"></i>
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
                        {{ $applications->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fas fa-file-alt empty-icon"></i>
                        <h5>No Applications Found</h5>
                        <p>Try adjusting your filters to see more results.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
   
