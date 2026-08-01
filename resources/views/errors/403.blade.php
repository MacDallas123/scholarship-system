@extends('layouts.app')

@section('title', 'Forbidden')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: #f0f2f5;">
    <div class="text-center px-4" style="max-width: 600px;">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 30px; box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);">
                <i class="fas fa-lock text-white" style="font-size: 48px;"></i>
            </div>
        </div>
        <h1 class="display-4 fw-bold mb-3" style="color: #1a1a2e;">403</h1>
        <h2 class="h4 fw-semibold mb-3" style="color: #374151;">Access Forbidden</h2>
        <p class="text-muted mb-4" style="font-size: 16px; line-height: 1.6;">
            You don't have permission to access this resource. Please contact your administrator if you believe this is a mistake.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2 rounded-pill">
                <i class="fas fa-home me-2"></i> Go Home
            </a>
            @if(auth()->check())
                <a href="{{ auth()->user()->isStudent() ? route('student.dashboard') : (auth()->user()->isUniversity() ? route('university.dashboard') : route('admin.dashboard')) }}" 
                   class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </a>
            @endif
        </div>
    </div>
</div>
@endsection

