{{-- resources/views/student/profile/show.blade.php --}}
@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <h1 class="header-title">My Profile</h1>
                            <p class="header-subtitle">View your personal information</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('student.profile.edit') }}" class="btn-edit">
                        <i class="fas fa-edit"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-avatar">
                        <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($user->name).'&background=667eea&color=fff&size=150' }}" 
                             alt="{{ $user->name }}" class="avatar-image">
                        <div class="avatar-info">
                            <h3 class="avatar-name">{{ $student->first_name }} {{ $student->last_name }}</h3>
                            <p class="avatar-email">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="profile-details">
                        <!-- Personal Information -->
                        <div class="detail-section">
                            <h5 class="detail-section-title">
                                <i class="fas fa-user text-primary"></i> Personal Information
                            </h5>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <span class="detail-label">First Name</span>
                                    <span class="detail-value">{{ $student->first_name }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Last Name</span>
                                    <span class="detail-value">{{ $student->last_name }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Date of Birth</span>
                                    <span class="detail-value">{{ $student->date_of_birth ? $student->date_of_birth->format('F d, Y') : 'N/A' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Nationality</span>
                                    <span class="detail-value">{{ $student->nationality }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Country of Residence</span>
                                    <span class="detail-value">{{ $student->country_of_residence }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Phone Number</span>
                                    <span class="detail-value">{{ $student->phone_number ?: 'N/A' }}</span>
                                </div>
                                <div class="detail-item full-width">
                                    <span class="detail-label">Address</span>
                                    <span class="detail-value">{{ $student->address ?: 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information -->
                        <div class="detail-section">
                            <h5 class="detail-section-title">
                                <i class="fas fa-graduation-cap text-primary"></i> Academic Information
                            </h5>
                            <div class="detail-grid">
                                <div class="detail-item">
                                    <span class="detail-label">Academic Level</span>
                                    <span class="detail-value">{{ ucfirst($student->academic_level) }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Field of Study</span>
                                    <span class="detail-value">{{ $student->field_of_study ?: 'N/A' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Institution</span>
                                    <span class="detail-value">{{ $student->institution_name ?: 'N/A' }}</span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">GPA</span>
                                    <span class="detail-value">{{ $student->gpa ?: 'N/A' }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Languages -->
                        @if($student->languages_spoken)
                        <div class="detail-section">
                            <h5 class="detail-section-title">
                                <i class="fas fa-language text-primary"></i> Languages
                            </h5>
                            <div class="detail-grid">
                                <div class="detail-item full-width">
                                    <span class="detail-label">Languages Spoken</span>
                                    <span class="detail-value">
                                        @php
                                            $languages = [
                                                'english' => 'English',
                                                'spanish' => 'Spanish',
                                                'french' => 'French',
                                                'arabic' => 'Arabic',
                                                'mandarin' => 'Mandarin',
                                                'japanese' => 'Japanese',
                                                'german' => 'German',
                                                'portuguese' => 'Portuguese',
                                                'russian' => 'Russian',
                                                'hindi' => 'Hindi'
                                            ];
                                        @endphp
                                        @foreach($student->languages_spoken as $lang)
                                            <span class="language-badge">{{ $languages[$lang] ?? $lang }}</span>
                                        @endforeach
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Achievements & Experience -->
                        @if($student->academic_achievements || $student->professional_experience || $student->motivation_letter)
                        <div class="detail-section">
                            <h5 class="detail-section-title">
                                <i class="fas fa-trophy text-primary"></i> Achievements & Experience
                            </h5>
                            <div class="detail-grid">
                                @if($student->academic_achievements)
                                <div class="detail-item full-width">
                                    <span class="detail-label">Academic Achievements</span>
                                    <span class="detail-value">{{ $student->academic_achievements }}</span>
                                </div>
                                @endif
                                @if($student->professional_experience)
                                <div class="detail-item full-width">
                                    <span class="detail-label">Professional Experience</span>
                                    <span class="detail-value">{{ $student->professional_experience }}</span>
                                </div>
                                @endif
                                @if($student->motivation_letter)
                                <div class="detail-item full-width">
                                    <span class="detail-label">Motivation Letter</span>
                                    <span class="detail-value">{{ $student->motivation_letter }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-container {
        background: #f0f2f5;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    .profile-header {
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

    .btn-edit {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 24px;
        background: white;
        color: #667eea;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
        color: #667eea;
        text-decoration: none;
    }

    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .profile-avatar {
        padding: 32px;
        background: #f8faff;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 24px;
    }

    .avatar-image {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        object-fit: cover;
    }

    .avatar-name {
        font-size: 24px;
        font-weight: 700;
        color: #1a1a2e;
        margin: 0;
    }

    .avatar-email {
        color: #6b7280;
        font-size: 15px;
        margin: 0;
    }

    .profile-details {
        padding: 24px;
    }

    .detail-section {
        padding: 20px 0;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }

    .detail-section:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .detail-section-title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px 24px;
    }

    .detail-item {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .detail-item.full-width {
        grid-column: 1 / -1;
    }

    .detail-label {
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .detail-value {
        font-size: 15px;
        color: #1a1a2e;
        font-weight: 500;
    }

    .language-badge {
        display: inline-block;
        padding: 4px 12px;
        background: rgba(102, 126, 234, 0.08);
        color: #667eea;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 500;
        margin: 2px 4px 2px 0;
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .header-title {
            font-size: 22px;
        }

        .profile-avatar {
            flex-direction: column;
            text-align: center;
        }

        .avatar-image {
            width: 80px;
            height: 80px;
        }

        .detail-grid {
            grid-template-columns: 1fr;
        }

        .profile-header {
            padding: 20px 0;
        }
    }
</style>
@endpush
@endsection