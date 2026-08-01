@extends('layouts.app')

@section('title', 'Page Not Found')

@section('content')
<div class="content-center text-center" style="min-height: 60vh;">
    <div class="container">
        <div style="font-size: 120px; font-weight: 800; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            404
        </div>
        <h1 class="display-4 font-bold text-gray-800 mb-4">Page Not Found</h1>
        <p class="text-gray-600 mb-8" style="font-size: 18px;">
            The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.
        </p>
        <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
            <a href="{{ route('home') }}" class="btn-primary">
                <i class="fas fa-home"></i> Go Home
            </a>
            @if(auth()->check())
                <a href="{{ auth()->user()->isStudent() ? route('student.dashboard') : (auth()->user()->isUniversity() ? route('university.dashboard') : route('admin.dashboard')) }}" 
                   class="btn-secondary">
                    <i class="fas fa-tachometer-alt"></i> Go to Dashboard
                </a>
            @endif
        </div>
    </div>
</div>
@endsection