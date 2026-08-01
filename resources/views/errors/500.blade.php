@extends('layouts.app')

@section('title', 'Server Error')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: #f0f2f5;">
    <div class="text-center px-4" style="max-width: 600px;">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 30px; box-shadow: 0 10px 30px rgba(245, 158, 11, 0.3);">
                <i class="fas fa-exclamation-triangle text-white" style="font-size: 48px;"></i>
            </div>
        </div>
        <h1 class="display-4 fw-bold mb-3" style="color: #1a1a2e;">500</h1>
        <h2 class="h4 fw-semibold mb-3" style="color: #374151;">Internal Server Error</h2>
        <p class="text-muted mb-4" style="font-size: 16px; line-height: 1.6;">
            Sorry, something went wrong on our end. Our team has been notified and we're working on it.
            Please try again in a few moments.
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2 rounded-pill">
                <i class="fas fa-home me-2"></i> Go Home
            </a>
            <button onclick="window.location.reload()" class="btn btn-outline-secondary px-4 py-2 rounded-pill">
                <i class="fas fa-sync me-2"></i> Try Again
            </button>
        </div>
    </div>
</div>
@endsection

