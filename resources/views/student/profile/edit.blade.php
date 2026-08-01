{{-- resources/views/student/profile/edit.blade.php --}}
@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="profile-container">
    <div class="profile-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <div>
                            <h1 class="header-title">Edit Profile</h1>
                            <p class="header-subtitle">Update your personal information</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('student.profile.show') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Profile
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="profile-card">
                    <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Personal Information -->
                        <div class="form-section">
                            <h5 class="form-section-title">
                                <i class="fas fa-user text-primary"></i> Personal Information
                            </h5>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                               id="first_name" name="first_name" value="{{ old('first_name', $student->first_name) }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                               id="last_name" name="last_name" value="{{ old('last_name', $student->last_name) }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="date_of_birth" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                               id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}" required>
                                        @error('date_of_birth')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="nationality" class="form-label">Nationality <span class="text-danger">*</span></label>
                                        <select class="form-select @error('nationality') is-invalid @enderror" 
                                                id="nationality" name="nationality" required>
                                            <option value="">Select Nationality</option>
                                            @foreach($countries ?? [] as $country)
                                                <option value="{{ $country->code }}" {{ old('nationality', $student->nationality) == $country->code ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('nationality')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="country_of_residence" class="form-label">Country of Residence <span class="text-danger">*</span></label>
                                        <select class="form-select @error('country_of_residence') is-invalid @enderror" 
                                                id="country_of_residence" name="country_of_residence" required>
                                            <option value="">Select Country</option>
                                            @foreach($countries ?? [] as $country)
                                                <option value="{{ $country->code }}" {{ old('country_of_residence', $student->country_of_residence) == $country->code ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country_of_residence')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="phone_number" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                               id="phone_number" name="phone_number" value="{{ old('phone_number', $student->phone_number) }}" 
                                               placeholder="+1 234 567 8900" required>
                                        @error('phone_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                                  id="address" name="address" rows="2" required>{{ old('address', $student->address) }}</textarea>
                                        @error('address')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Academic Information -->
                        <div class="form-section">
                            <h5 class="form-section-title">
                                <i class="fas fa-graduation-cap text-primary"></i> Academic Information
                            </h5>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="academic_level" class="form-label">Academic Level <span class="text-danger">*</span></label>
                                        <select class="form-select @error('academic_level') is-invalid @enderror" 
                                                id="academic_level" name="academic_level" required>
                                            <option value="">Select Level</option>
                                            <option value="bachelor" {{ old('academic_level', $student->academic_level) == 'bachelor' ? 'selected' : '' }}>Bachelor's Degree</option>
                                            <option value="master" {{ old('academic_level', $student->academic_level) == 'master' ? 'selected' : '' }}>Master's Degree</option>
                                            <option value="phd" {{ old('academic_level', $student->academic_level) == 'phd' ? 'selected' : '' }}>PhD</option>
                                            <option value="postdoc" {{ old('academic_level', $student->academic_level) == 'postdoc' ? 'selected' : '' }}>Postdoctoral</option>
                                        </select>
                                        @error('academic_level')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="field_of_study" class="form-label">Field of Study <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('field_of_study') is-invalid @enderror" 
                                               id="field_of_study" name="field_of_study" value="{{ old('field_of_study', $student->field_of_study) }}" 
                                               placeholder="e.g., Computer Science" required>
                                        @error('field_of_study')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="institution_name" class="form-label">Current Institution <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('institution_name') is-invalid @enderror" 
                                               id="institution_name" name="institution_name" value="{{ old('institution_name', $student->institution_name) }}" 
                                               placeholder="Enter your institution name" required>
                                        @error('institution_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="gpa" class="form-label">GPA (4.0 scale)</label>
                                        <input type="number" class="form-control @error('gpa') is-invalid @enderror" 
                                               id="gpa" name="gpa" value="{{ old('gpa', $student->gpa) }}" 
                                               step="0.01" min="0" max="4" placeholder="3.50">
                                        @error('gpa')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="academic_achievements" class="form-label">Academic Achievements</label>
                                        <textarea class="form-control @error('academic_achievements') is-invalid @enderror" 
                                                  id="academic_achievements" name="academic_achievements" rows="3" 
                                                  placeholder="List your academic achievements, awards, and honors">{{ old('academic_achievements', $student->academic_achievements) }}</textarea>
                                        @error('academic_achievements')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="professional_experience" class="form-label">Professional Experience</label>
                                        <textarea class="form-control @error('professional_experience') is-invalid @enderror" 
                                                  id="professional_experience" name="professional_experience" rows="3" 
                                                  placeholder="Describe your professional experience, internships, and projects">{{ old('professional_experience', $student->professional_experience) }}</textarea>
                                        @error('professional_experience')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="motivation_letter" class="form-label">Motivation Letter</label>
                                        <textarea class="form-control @error('motivation_letter') is-invalid @enderror" 
                                                  id="motivation_letter" name="motivation_letter" rows="5" 
                                                  placeholder="Write your motivation letter">{{ old('motivation_letter', $student->motivation_letter) }}</textarea>
                                        @error('motivation_letter')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Languages -->
                        <div class="form-section">
                            <h5 class="form-section-title">
                                <i class="fas fa-language text-primary"></i> Languages
                            </h5>
                            <div class="row g-4">
                                <div class="col-12">
                                    <div class="form-group">
                                        <label for="languages_spoken" class="form-label">Languages Spoken</label>
                                        <select class="form-select @error('languages_spoken') is-invalid @enderror" 
                                                id="languages_spoken" name="languages_spoken[]" multiple size="4">
                                            <option value="english" {{ in_array('english', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>English</option>
                                            <option value="spanish" {{ in_array('spanish', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Spanish</option>
                                            <option value="french" {{ in_array('french', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>French</option>
                                            <option value="arabic" {{ in_array('arabic', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Arabic</option>
                                            <option value="mandarin" {{ in_array('mandarin', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Mandarin</option>
                                            <option value="japanese" {{ in_array('japanese', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Japanese</option>
                                            <option value="german" {{ in_array('german', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>German</option>
                                            <option value="portuguese" {{ in_array('portuguese', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Portuguese</option>
                                            <option value="russian" {{ in_array('russian', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Russian</option>
                                            <option value="hindi" {{ in_array('hindi', old('languages_spoken', $student->languages_spoken ?? [])) ? 'selected' : '' }}>Hindi</option>
                                        </select>
                                        @error('languages_spoken')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <small class="text-muted">Hold Ctrl/Cmd to select multiple languages</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="form-actions">
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save"></i> Save Changes
                            </button>
                            <a href="{{ route('student.profile.show') }}" class="btn-cancel">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Change Password Section -->
                <div class="profile-card mt-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-key text-primary"></i> Change Password
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('student.profile.password') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="current_password" class="form-label">Current Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                               id="current_password" name="current_password" required>
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="password" class="form-label">New Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password" required>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="password_confirmation" class="form-label">Confirm Password <span class="text-danger">*</span></label>
                                        <input type="password" class="form-control" 
                                               id="password_confirmation" name="password_confirmation" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button type="submit" class="btn-password">
                                    <i class="fas fa-key"></i> Update Password
                                </button>
                            </div>
                        </form>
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

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: rgba(255,255,255,0.15);
        color: white;
        border-radius: 10px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        backdrop-filter: blur(10px);
    }

    .btn-back:hover {
        background: rgba(255,255,255,0.25);
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
    }

    .profile-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
    }

    .profile-card .card-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        background: #f8faff;
    }

    .profile-card .card-body {
        padding: 24px;
    }

    .form-section {
        padding: 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }

    .form-section:last-child {
        border-bottom: none;
    }

    .form-section-title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group {
        margin-bottom: 0;
    }

    .form-group .form-label {
        font-weight: 500;
        color: #374151;
        font-size: 14px;
        margin-bottom: 6px;
        display: block;
    }

    .form-control,
    .form-select {
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        transition: all 0.3s ease;
        width: 100%;
        background: #f8faff;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
        background: white;
    }

    .form-control.is-invalid,
    .form-select.is-invalid {
        border-color: #ef4444;
    }

    .invalid-feedback {
        font-size: 13px;
        margin-top: 4px;
        color: #ef4444;
    }

    .form-actions {
        padding: 20px 24px;
        background: #f8faff;
        border-top: 1px solid rgba(0,0,0,0.04);
        display: flex;
        gap: 12px;
    }

    .btn-save {
        padding: 12px 32px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
    }

    .btn-cancel {
        padding: 12px 32px;
        background: #f8faff;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-weight: 600;
        font-size: 15px;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-cancel:hover {
        background: #f1f4ff;
        border-color: #667eea;
        color: #667eea;
        text-decoration: none;
    }

    .btn-password {
        padding: 10px 24px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-password:hover {
        background: #5a67d8;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    @media (max-width: 768px) {
        .header-content {
            flex-direction: column;
            text-align: center;
        }

        .header-title {
            font-size: 22px;
        }

        .form-actions {
            flex-direction: column;
        }

        .form-actions button,
        .form-actions a {
            width: 100%;
            justify-content: center;
        }

        .profile-header {
            padding: 20px 0;
        }
    }
</style>
@endpush
@endsection