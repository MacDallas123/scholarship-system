@extends('layouts.app')

@section('title', 'Under Maintenance')

@section('content')
<div class="min-vh-100 d-flex align-items-center justify-content-center" style="background: #f0f2f5;">
    <div class="text-center px-4" style="max-width: 600px;">
        <div class="mb-4">
            <div class="d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px; background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); border-radius: 30px; box-shadow: 0 10px 30px rgba(139, 92, 246, 0.3);">
                <i class="fas fa-tools text-white" style="font-size: 48px;"></i>
            </div>
        </div>
        <h1 class="display-4 fw-bold mb-3" style="color: #1a1a2e;">503</h1>
        <h2 class="h4 fw-semibold mb-3" style="color: #374151;">Under Maintenance</h2>
        <p class="text-muted mb-4" style="font-size: 16px; line-height: 1.6;">
            We're currently performing scheduled maintenance to improve your experience.
            We'll be back online shortly. Thank you for your patience!
        </p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="{{ route('home') }}" class="btn btn-primary px-4 py-2 rounded-pill">
                <i class="fas fa-home me-2"></i> Try Again
            </a>
        </div>
    </div>
</div>
@endsection

