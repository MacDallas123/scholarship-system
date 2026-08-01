{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-500 rounded-2xl p-8 mb-8 text-white">
        <div class="flex items-center justify-between flex-wrap">
            <div>
                <h1 class="text-3xl font-bold mb-2">
                    Welcome back, {{ Auth::user()->name }}! 👋
                </h1>
                <p class="text-purple-100">
                    @if(Auth::user()->isStudent())
                        Continue your scholarship journey and find the perfect opportunity.
                    @elseif(Auth::user()->isUniversity())
                        Manage applications and connect with talented students.
                    @else
                        Manage the platform and help students achieve their dreams.
                    @endif
                </p>
            </div>
            <div class="mt-4 md:mt-0">
                @if(Auth::user()->isStudent())
                    <a href="{{ route('student.applications.create') }}" 
                       class="bg-white text-purple-600 px-6 py-3 rounded-lg font-semibold hover:bg-purple-50 transition inline-flex items-center">
                        <i class="fas fa-plus-circle mr-2"></i>New Application
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    @if(Auth::user()->isStudent())
        @include('partials.student-stats')
    @elseif(Auth::user()->isUniversity())
        @include('partials.university-stats')
    @else
        @include('partials.admin-stats')
    @endif

    <!-- Recent Activity & Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-8">
        <div class="lg:col-span-2">
            @if(Auth::user()->isStudent())
                @include('partials.recent-applications')
            @elseif(Auth::user()->isUniversity())
                @include('partials.recent-applications-university')
            @else
                @include('partials.recent-applications-admin')
            @endif
        </div>
        <div class="lg:col-span-1">
            @include('partials.quick-actions')
            @include('partials.upcoming-deadlines')
        </div>
    </div>
</div>
@endsection