@extends('layouts.app')

@section('title', 'Too Many Requests')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: #f0f2f5;">
    <div class="text-center px-4" style="max-width: 600px;">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-radius: 30px; box-shadow: 0 10px 30px rgba(59, 130, 246, 0.3);">
                <i class="fas fa-hourglass-half text-white" style="font-size: 48px;"></i>
            </div>
        </div>
        <h1 class="display-4 fw-bold mb-3" style="color: #1a1a2e;">429</h1>
        <h2 class="h4 fw-semibold mb-3" style="color: #374151;">Too Many Requests</h2>
        <p class="text-muted mb-4" style="font-size: 16px; line-height: 1.6;">
            You've made too many requests. Please wait a moment before trying again.
            This helps us keep the service fast and reliable for everyone.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2 rounded-pill">
                <i class="fas fa-home me-2"></i> Go Home
            </a>
            <button onclick="window.location.reload()" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                <i class="fas fa-redo me-2"></i> Retry
            </button>
        </div>
    </div>
</div>
@endsection

