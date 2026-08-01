{{-- resources/views/student/applications/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Create Scholarship Application')

@section('content')
<div class="application-container">
    <!-- Header -->
    <div class="application-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7">
                    <div class="header-content">
                        <div class="header-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <div>
                            <h1 class="header-title">Scholarship Application</h1>
                            <p class="header-subtitle">Complete all sections to apply for your dream scholarship</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5 text-lg-end">
                    <a href="{{ route('student.application.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Back to Applications
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <form action="{{ route('student.application.store') }}" method="POST" enctype="multipart/form-data" id="applicationForm" novalidate>
            @csrf

            <!-- Progressive Steps -->
            <div class="progress-steps-wrapper">
                <div class="progress-steps">
                    <div class="step active" data-step="1">
                        <div class="step-number">1</div>
                        <div class="step-label">Personal Info</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="2">
                        <div class="step-number">2</div>
                        <div class="step-label">Academic</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="3">
                        <div class="step-number">3</div>
                        <div class="step-label">Program</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="4">
                        <div class="step-number">4</div>
                        <div class="step-label">Documents</div>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" data-step="5">
                        <div class="step-number">5</div>
                        <div class="step-label">Payment</div>
                    </div>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width: 20%;"></div>
                </div>
            </div>

            <div class="row">
                <!-- Main Form -->
                <div class="col-lg-8">
                    <!-- ========================================= -->
                    <!-- STEP 1: PERSONAL INFORMATION -->
                    <!-- ========================================= -->
                    <div class="form-step" data-step="1">
                        <div class="form-card">
                            <div class="form-card-header">
                                <div class="form-card-icon"><i class="fas fa-user"></i></div>
                                <div>
                                    <h5 class="form-card-title">Personal Information</h5>
                                    <p class="form-card-subtitle">Enter your personal details</p>
                                </div>
                                <span class="step-badge">Step 1 of 5</span>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">First Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('first_name') is-invalid @enderror" 
                                                   name="first_name" value="{{ old('first_name', $previousApplication->student->first_name ?? '') }}" 
                                                   placeholder="Enter first name" required>
                                            @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control @error('last_name') is-invalid @enderror" 
                                                   name="last_name" value="{{ old('last_name', $previousApplication->student->last_name ?? '') }}" 
                                                   placeholder="Enter last name" required>
                                            @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" 
                                                   name="date_of_birth" value="{{ old('date_of_birth', $previousApplication->student->date_of_birth ?? '') }}" required>
                                            @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Nationality <span class="text-danger">*</span></label>
                                            <select class="form-select @error('nationality') is-invalid @enderror" name="nationality" required>
                                                <option value="">Select Nationality</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->code }}" {{ old('nationality', $previousApplication->student->nationality ?? '') == $country->code ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('nationality')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Country of Residence <span class="text-danger">*</span></label>
                                            <select class="form-select @error('country_of_residence') is-invalid @enderror" name="country_of_residence" required>
                                                <option value="">Select Country</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->code }}" {{ old('country_of_residence', $previousApplication->student->country_of_residence ?? '') == $country->code ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('country_of_residence')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                            <input type="tel" class="form-control @error('phone_number') is-invalid @enderror" 
                                                   name="phone_number" value="{{ old('phone_number', $previousApplication->student->phone_number ?? '') }}" 
                                                   placeholder="+237 6XX XXX XXX" required>
                                            @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                                   name="email" value="{{ old('email', Auth::user()->email ?? '') }}" 
                                                   placeholder="your@email.com" required readonly>
                                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            <small class="text-muted">Your registered email address</small>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">Address <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                                      name="address" rows="2" placeholder="Enter full address" required>{{ old('address', $previousApplication->student->address ?? '') }}</textarea>
                                            @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="btn-next-step" data-next="2">
                                        Next Step <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================= -->
                    <!-- STEP 2: ACADEMIC INFORMATION -->
                    <!-- ========================================= -->
                    <div class="form-step" data-step="2" style="display: none;">
                        <div class="form-card">
                            <div class="form-card-header">
                                <div class="form-card-icon"><i class="fas fa-graduation-cap"></i></div>
                                <div>
                                    <h5 class="form-card-title">Academic Information</h5>
                                    <p class="form-card-subtitle">Provide your academic background</p>
                                </div>
                                <span class="step-badge">Step 2 of 5</span>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Academic Level <span class="text-danger">*</span></label>
                                            <select class="form-select @error('academic_level') is-invalid @enderror" name="academic_level" required>
                                                <option value="">Select Level</option>
                                                <option value="bachelor" {{ old('academic_level', $previousApplication->student->academic_level ?? '') == 'bachelor' ? 'selected' : '' }}>Bachelor's Degree</option>
                                                <option value="master" {{ old('academic_level', $previousApplication->student->academic_level ?? '') == 'master' ? 'selected' : '' }}>Master's Degree</option>
                                                <option value="phd" {{ old('academic_level', $previousApplication->student->academic_level ?? '') == 'phd' ? 'selected' : '' }}>PhD</option>
                                                <option value="postdoc" {{ old('academic_level', $previousApplication->student->academic_level ?? '') == 'postdoc' ? 'selected' : '' }}>Postdoctoral</option>
                                            </select>
                                            @error('academic_level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Field of Study <span class="text-danger">*</span></label>
                                            <select class="form-select @error('field_of_study') is-invalid @enderror" name="field_of_study" required>
                                                <option value="">Select Field of Study</option>
                                                <optgroup label="Technology">
                                                    <option value="computer_science" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'computer_science' ? 'selected' : '' }}>Computer Science</option>
                                                    <option value="data_science" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'data_science' ? 'selected' : '' }}>Data Science</option>
                                                    <option value="artificial_intelligence" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'artificial_intelligence' ? 'selected' : '' }}>Artificial Intelligence</option>
                                                    <option value="software_engineering" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'software_engineering' ? 'selected' : '' }}>Software Engineering</option>
                                                </optgroup>
                                                <optgroup label="Business">
                                                    <option value="business_administration" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'business_administration' ? 'selected' : '' }}>Business Administration</option>
                                                    <option value="finance" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'finance' ? 'selected' : '' }}>Finance</option>
                                                    <option value="marketing" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                                </optgroup>
                                                <optgroup label="Healthcare">
                                                    <option value="medicine" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'medicine' ? 'selected' : '' }}>Medicine</option>
                                                    <option value="nursing" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'nursing' ? 'selected' : '' }}>Nursing</option>
                                                    <option value="public_health" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'public_health' ? 'selected' : '' }}>Public Health</option>
                                                </optgroup>
                                                <optgroup label="Engineering">
                                                    <option value="mechanical_engineering" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'mechanical_engineering' ? 'selected' : '' }}>Mechanical Engineering</option>
                                                    <option value="electrical_engineering" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'electrical_engineering' ? 'selected' : '' }}>Electrical Engineering</option>
                                                    <option value="civil_engineering" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'civil_engineering' ? 'selected' : '' }}>Civil Engineering</option>
                                                </optgroup>
                                                <optgroup label="Social Sciences">
                                                    <option value="psychology" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'psychology' ? 'selected' : '' }}>Psychology</option>
                                                    <option value="sociology" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'sociology' ? 'selected' : '' }}>Sociology</option>
                                                    <option value="economics" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'economics' ? 'selected' : '' }}>Economics</option>
                                                </optgroup>
                                                <optgroup label="Law">
                                                    <option value="law" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'law' ? 'selected' : '' }}>Law</option>
                                                    <option value="international_law" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'international_law' ? 'selected' : '' }}>International Law</option>
                                                </optgroup>
                                                <optgroup label="Education">
                                                    <option value="education" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'education' ? 'selected' : '' }}>Education</option>
                                                    <option value="teaching" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'teaching' ? 'selected' : '' }}>Teaching</option>
                                                </optgroup>
                                                <optgroup label="Sciences">
                                                    <option value="biology" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'biology' ? 'selected' : '' }}>Biology</option>
                                                    <option value="chemistry" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'chemistry' ? 'selected' : '' }}>Chemistry</option>
                                                    <option value="physics" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'physics' ? 'selected' : '' }}>Physics</option>
                                                    <option value="mathematics" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'mathematics' ? 'selected' : '' }}>Mathematics</option>
                                                </optgroup>
                                                <optgroup label="Arts">
                                                    <option value="fine_arts" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'fine_arts' ? 'selected' : '' }}>Fine Arts</option>
                                                    <option value="music" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'music' ? 'selected' : '' }}>Music</option>
                                                    <option value="theatre" {{ old('field_of_study', $previousApplication->student->field_of_study ?? '') == 'theatre' ? 'selected' : '' }}>Theatre</option>
                                                </optgroup>
                                            </select>
                                            @error('field_of_study')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Current Institution <span class="text-danger">*</span></label>
                                            <select class="form-select @error('institution_name') is-invalid @enderror" name="institution_name" required>
                                                <option value="">Select Institution</option>
                                                <optgroup label="Cameroon Universities">
                                                    <option value="university_of_yaounde_i" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_yaounde_i' ? 'selected' : '' }}>University of Yaoundé I</option>
                                                    <option value="university_of_douala" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_douala' ? 'selected' : '' }}>University of Douala</option>
                                                    <option value="university_of_buea" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_buea' ? 'selected' : '' }}>University of Buea</option>
                                                    <option value="university_of_ngaoundere" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_ngaoundere' ? 'selected' : '' }}>University of Ngaoundéré</option>
                                                    <option value="university_of_dschang" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_dschang' ? 'selected' : '' }}>University of Dschang</option>
                                                    <option value="university_of_maroua" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_maroua' ? 'selected' : '' }}>University of Maroua</option>
                                                </optgroup>
                                                <optgroup label="African Universities">
                                                    <option value="university_of_cape_town" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_cape_town' ? 'selected' : '' }}>University of Cape Town</option>
                                                    <option value="university_of_ghana" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_ghana' ? 'selected' : '' }}>University of Ghana</option>
                                                    <option value="university_of_ibadan" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_ibadan' ? 'selected' : '' }}>University of Ibadan</option>
                                                    <option value="university_of_nairobi" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_nairobi' ? 'selected' : '' }}>University of Nairobi</option>
                                                </optgroup>
                                                <optgroup label="International Universities">
                                                    <option value="harvard_university" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'harvard_university' ? 'selected' : '' }}>Harvard University</option>
                                                    <option value="stanford_university" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'stanford_university' ? 'selected' : '' }}>Stanford University</option>
                                                    <option value="university_of_cambridge" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_cambridge' ? 'selected' : '' }}>University of Cambridge</option>
                                                    <option value="university_of_oxford" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_oxford' ? 'selected' : '' }}>University of Oxford</option>
                                                    <option value="mit" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'mit' ? 'selected' : '' }}>MIT</option>
                                                    <option value="university_of_toronto" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_toronto' ? 'selected' : '' }}>University of Toronto</option>
                                                    <option value="university_of_melbourne" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'university_of_melbourne' ? 'selected' : '' }}>University of Melbourne</option>
                                                    <option value="eth_zurich" {{ old('institution_name', $previousApplication->student->institution_name ?? '') == 'eth_zurich' ? 'selected' : '' }}>ETH Zurich</option>
                                                </optgroup>
                                            </select>
                                            @error('institution_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">GPA (4.0 scale)</label>
                                            <input type="number" class="form-control @error('gpa') is-invalid @enderror" 
                                                   name="gpa" value="{{ old('gpa', $previousApplication->student->gpa ?? '') }}" 
                                                   step="0.01" min="0" max="4" placeholder="3.50">
                                            @error('gpa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">Academic Achievements</label>
                                            <textarea class="form-control @error('academic_achievements') is-invalid @enderror" 
                                                      name="academic_achievements" rows="3" 
                                                      placeholder="List your academic achievements, awards, and honors">{{ old('academic_achievements', $previousApplication->student->academic_achievements ?? '') }}</textarea>
                                            @error('academic_achievements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">Professional Experience</label>
                                            <textarea class="form-control @error('professional_experience') is-invalid @enderror" 
                                                      name="professional_experience" rows="3" 
                                                      placeholder="Describe your professional experience, internships, and projects">{{ old('professional_experience', $previousApplication->student->professional_experience ?? '') }}</textarea>
                                            @error('professional_experience')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="form-label">Motivation Letter</label>
                                            <textarea class="form-control @error('motivation_letter') is-invalid @enderror" 
                                                      name="motivation_letter" rows="5" 
                                                      placeholder="Write your motivation letter explaining why you deserve this scholarship">{{ old('motivation_letter', $previousApplication->student->motivation_letter ?? '') }}</textarea>
                                            @error('motivation_letter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="btn-prev-step" data-prev="1">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="button" class="btn-next-step" data-next="3">
                                        Next Step <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================= -->
                    <!-- STEP 3: PROGRAM SELECTION -->
                    <!-- ========================================= -->
                    <div class="form-step" data-step="3" style="display: none;">
                        <div class="form-card">
                            <div class="form-card-header">
                                <div class="form-card-icon"><i class="fas fa-university"></i></div>
                                <div>
                                    <h5 class="form-card-title">Program & University Selection</h5>
                                    <p class="form-card-subtitle">Choose your preferred program and university</p>
                                </div>
                                <span class="step-badge">Step 3 of 5</span>
                            </div>
                            <div class="form-card-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">University</label>
                                            <select class="form-select @error('university_id') is-invalid @enderror" id="university_id" name="university_id">
                                                <option value="">Select University</option>
                                                @foreach($universities as $university)
                                                    <option value="{{ $university->id }}" {{ old('university_id', $previousApplication->university_id ?? '') == $university->id ? 'selected' : '' }}>
                                                        {{ $university->university_name }} ({{ $university->country }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('university_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Select Courses</label>
                                            <select class="form-select @error('selected_courses') is-invalid @enderror" 
                                                    id="selected_courses" name="selected_courses">
                                                <option value="">Select a course</option>
                                                @foreach($courses as $course)
                                                    <option value="{{ $course->id }}" {{ old('selected_courses', $previousApplication->selected_courses ?? '') == $course->id ? 'selected' : '' }}>
                                                        {{ $course->name }} ({{ $course->field_of_study }})
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('selected_courses')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Preferred Countries</label>
                                            <select class="form-select @error('preferred_countries') is-invalid @enderror" 
                                                    name="preferred_countries">
                                                <option value="">Select a country</option>
                                                @foreach($countries as $country)
                                                    <option value="{{ $country->code }}" {{ old('preferred_countries', $previousApplication->preferred_countries ?? '') == $country->code ? 'selected' : '' }}>
                                                        {{ $country->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('preferred_countries')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Languages Spoken</label>
                                            <select class="form-select @error('languages_spoken') is-invalid @enderror" 
                                                    name="languages_spoken">
                                                <option value="">Select a language</option>
                                                <option value="english" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'english' ? 'selected' : '' }}>English</option>
                                                <option value="french" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'french' ? 'selected' : '' }}>French</option>
                                                <option value="spanish" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'spanish' ? 'selected' : '' }}>Spanish</option>
                                                <option value="arabic" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'arabic' ? 'selected' : '' }}>Arabic</option>
                                                <option value="mandarin" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'mandarin' ? 'selected' : '' }}>Mandarin</option>
                                                <option value="japanese" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'japanese' ? 'selected' : '' }}>Japanese</option>
                                                <option value="german" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'german' ? 'selected' : '' }}>German</option>
                                                <option value="portuguese" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'portuguese' ? 'selected' : '' }}>Portuguese</option>
                                                <option value="russian" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'russian' ? 'selected' : '' }}>Russian</option>
                                                <option value="hindi" {{ old('languages_spoken', $previousApplication->student->languages_spoken ?? '') == 'hindi' ? 'selected' : '' }}>Hindi</option>
                                            </select>
                                            @error('languages_spoken')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="btn-prev-step" data-prev="2">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="button" class="btn-next-step" data-next="4">
                                        Next Step <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================= -->
                    <!-- STEP 4: DOCUMENTS -->
                    <!-- ========================================= -->
                    <div class="form-step" data-step="4" style="display: none;">
                        <div class="form-card">
                            <div class="form-card-header">
                                <div class="form-card-icon"><i class="fas fa-upload"></i></div>
                                <div>
                                    <h5 class="form-card-title">Required Documents</h5>
                                    <p class="form-card-subtitle">Upload your supporting documents</p>
                                </div>
                                <span class="step-badge">Step 4 of 5</span>
                            </div>
                            <div class="form-card-body">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i>
                                    Upload PDF, DOC, DOCX, JPG, or PNG (Max 5MB each)
                                </div>
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Transcript <span class="text-danger">*</span></label>
                                            <div class="file-upload-wrapper">
                                                <input type="file" class="file-upload-input @error('documents.transcript') is-invalid @enderror" 
                                                       name="documents[transcript]" accept=".pdf,.doc,.docx,.jpg,.png" required
                                                       onchange="handleFileUpload(this, 'transcript-label')">
                                                <label for="documents_transcript" class="file-upload-label">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <span id="transcript-label">Choose file or drag & drop</span>
                                                </label>
                                            </div>
                                            @error('documents.transcript')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">CV/Resume <span class="text-danger">*</span></label>
                                            <div class="file-upload-wrapper">
                                                <input type="file" class="file-upload-input @error('documents.cv') is-invalid @enderror" 
                                                       name="documents[cv]" accept=".pdf,.doc,.docx" required
                                                       onchange="handleFileUpload(this, 'cv-label')">
                                                <label for="documents_cv" class="file-upload-label">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <span id="cv-label">Choose file or drag & drop</span>
                                                </label>
                                            </div>
                                            @error('documents.cv')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Recommendation Letters</label>
                                            <div class="file-upload-wrapper">
                                                <input type="file" class="file-upload-input @error('documents.recommendations') is-invalid @enderror" 
                                                       name="documents[recommendations]" accept=".pdf,.doc,.docx" 
                                                       onchange="handleFileUpload(this, 'recommendations-label')">
                                                <label for="documents_recommendations" class="file-upload-label">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <span id="recommendations-label">Choose file or drag & drop</span>
                                                </label>
                                            </div>
                                            @error('documents.recommendations')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="form-label">Passport Copy <span class="text-danger">*</span></label>
                                            <div class="file-upload-wrapper">
                                                <input type="file" class="file-upload-input @error('documents.passport') is-invalid @enderror" 
                                                       name="documents[passport]" accept=".jpg,.png,.pdf" required
                                                       onchange="handleFileUpload(this, 'passport-label')">
                                                <label for="documents_passport" class="file-upload-label">
                                                    <i class="fas fa-cloud-upload-alt"></i>
                                                    <span id="passport-label">Choose file or drag & drop</span>
                                                </label>
                                            </div>
                                            @error('documents.passport')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                        </div>
                                    </div>
                                </div>
                                <div class="step-actions">
                                    <button type="button" class="btn-prev-step" data-prev="3">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="button" class="btn-next-step" data-next="5">
                                        Next Step <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================= -->
                    <!-- STEP 5: PAYMENT (ENHANCED VERSION) -->
                    <!-- ========================================= -->
                    <div class="form-step" data-step="5" style="display: none;">
                        <div class="form-card">
                            <div class="form-card-header">
                                <div class="form-card-icon"><i class="fas fa-credit-card"></i></div>
                                <div>
                                    <h5 class="form-card-title">Payment</h5>
                                    <p class="form-card-subtitle">Select your payment method and complete the transaction</p>
                                </div>
                                <span class="step-badge">Step 5 of 5</span>
                            </div>
                            <div class="form-card-body">
                                <!-- Fee Display -->
                                <div class="fee-display">
                                    <div class="fee-amount">
                                        <div>
                                            <span class="fee-label">Application Fee</span>
                                            <div class="fee-price">
                                                <span class="price-usd">${{ number_format($fee, 2) }} USD</span>
                                                <span class="price-local">≈ {{ number_format($fee * 600, 0) }} FCFA</span>
                                            </div>
                                        </div>
                                        <div class="fee-badge">
                                            <i class="fas fa-check-circle"></i> Secure Payment
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Method Selection -->
                                <div class="payment-methods-section">
                                    <h6 class="payment-methods-title">Select Payment Method</h6>
                                    <div class="payment-methods-grid">
                                        <!-- Card Payment -->
                                        <div class="payment-method active" data-method="card">
                                            <div class="payment-method-icon">
                                                <i class="fas fa-credit-card"></i>
                                            </div>
                                            <div class="payment-method-name">Card Payment</div>
                                            <div class="payment-method-desc">Visa, Mastercard, Amex</div>
                                            <div class="payment-method-check">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </div>

                                        <!-- Orange Money -->
                                        <div class="payment-method" data-method="orange_money">
                                            <div class="payment-method-icon" style="color: #ff6600;">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            <div class="payment-method-name">Orange Money</div>
                                            <div class="payment-method-desc">Pay with Orange Money</div>
                                            <div class="payment-method-check">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </div>

                                        <!-- MTN Mobile Money -->
                                        <div class="payment-method" data-method="mtn_money">
                                            <div class="payment-method-icon" style="color: #ffcc00;">
                                                <i class="fas fa-mobile-alt"></i>
                                            </div>
                                            <div class="payment-method-name">MTN Mobile Money</div>
                                            <div class="payment-method-desc">Pay with MTN MoMo</div>
                                            <div class="payment-method-check">
                                                <i class="fas fa-check-circle"></i>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Payment Form -->
                                <div class="payment-form" id="cardPaymentForm">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        You will be redirected to Stripe to complete your payment securely.
                                    </div>
                                    
                                    <div class="card-preview">
                                        <div class="card-type-icons">
                                            <i class="fab fa-cc-visa"></i>
                                            <i class="fab fa-cc-mastercard"></i>
                                            <i class="fab fa-cc-amex"></i>
                                        </div>
                                        <p class="card-preview-text">Secure payment powered by Stripe</p>
                                    </div>

                                    <!-- Stripe Elements will be mounted here -->
                                    <div id="card-element" class="card-element mt-3" style="display: none;">
                                        <!-- Stripe Elements will be mounted here -->
                                    </div>
                                    <div id="card-errors" class="card-errors" role="alert"></div>
                                </div>

                                <!-- Mobile Money Payment Form -->
                                <div class="payment-form" id="mobileMoneyForm" style="display: none;">
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        You will receive a payment request on your phone. Please confirm the payment to complete your application.
                                    </div>
                                    
                                    <div class="mobile-money-details">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Mobile Money Provider</label>
                                                    <select class="form-select" id="mobile_provider" name="payment_method">
                                                        <option value="orange_money">Orange Money</option>
                                                        <option value="mtn_money">MTN Mobile Money</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label class="form-label">Phone Number <span class="text-danger">*</span></label>
                                                    <input type="tel" class="form-control" id="mobile_number" name="mobile_number" 
                                                           placeholder="+237 6XX XXX XXX" required>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="mobile-money-number">
                                                    <div class="number-display">
                                                        <span class="number-label">Send Money To:</span>
                                                        <span class="number-value" id="mobileNumber">+237 678 901 234</span>
                                                    </div>
                                                    <small class="text-muted">Use this number to send payment via mobile money</small>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <div class="amount-display">
                                                    <span class="amount-label">Amount to Pay:</span>
                                                    <span class="amount-value" id="mobileAmount">{{ number_format(50 * 600, 0) }} FCFA</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Additional Options -->
                                <div class="additional-options mt-4">
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="form-check custom-checkbox">
                                                <input type="checkbox" class="form-check-input" id="is_priority" name="is_priority" value="1" 
                                                       {{ old('is_priority', $previousApplication->is_priority ?? false) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_priority">
                                                    <i class="fas fa-rocket text-warning"></i>
                                                    Priority Processing (Additional $10 USD ≈ {{ number_format(10 * 600, 0) }} FCFA)
                                                </label>
                                            </div>
                                            <div class="form-check custom-checkbox">
                                                <input type="checkbox" class="form-check-input" id="is_anonymous" name="is_anonymous" value="1" 
                                                       {{ old('is_anonymous', $previousApplication->is_anonymous ?? false) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="is_anonymous">
                                                    <i class="fas fa-user-secret text-info"></i>
                                                    Submit application anonymously
                                                </label>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="form-label">Additional Notes</label>
                                                <textarea class="form-control @error('additional_notes') is-invalid @enderror" 
                                                          name="additional_notes" rows="3" 
                                                          placeholder="Any additional information you'd like to share">{{ old('additional_notes', $previousApplication->additional_notes ?? '') }}</textarea>
                                                @error('additional_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <div class="form-group">
                                                <label class="form-label">Special Requirements</label>
                                                <textarea class="form-control @error('additional_requirements') is-invalid @enderror" 
                                                          name="additional_requirements" rows="2" 
                                                          placeholder="Any special requirements or accommodations needed">{{ old('additional_requirements', $previousApplication->additional_requirements ?? '') }}</textarea>
                                                @error('additional_requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Payment Processing Status -->
                                <div class="payment-status" id="paymentStatus" style="display: none;">
                                    <div class="payment-spinner">
                                        <div class="spinner-border text-primary" role="status">
                                            <span class="visually-hidden">Processing...</span>
                                        </div>
                                        <p>Processing your payment...</p>
                                    </div>
                                </div>

                                <div class="step-actions">
                                    <button type="button" class="btn-prev-step" data-prev="4">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button type="submit" class="btn-submit" id="submitBtn">
                                        <i class="fas fa-paper-plane"></i> Submit Application
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sidebar-card">
                        <div class="sidebar-card-header">
                            <h5 class="sidebar-card-title">
                                <i class="fas fa-file-invoice"></i> Application Summary
                            </h5>
                        </div>
                        <div class="sidebar-card-body">
                            <!-- Fee Summary -->
                            <div class="summary-section">
                                <div class="summary-label">Application Fee</div>
                                <div class="summary-value" id="summaryFee">${{ number_format(50, 2) }}</div>
                                <div class="summary-sub" id="summaryFeeLocal">≈ {{ number_format(50 * 600, 0) }} FCFA</div>
                            </div>

                            <hr class="summary-divider">

                            <!-- Documents -->
                            <div class="summary-section">
                                <div class="summary-label">Required Documents</div>
                                <ul class="summary-list">
                                    <li><i class="fas fa-check-circle text-success"></i> Transcript</li>
                                    <li><i class="fas fa-check-circle text-success"></i> CV/Resume</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Passport Copy</li>
                                    <li><i class="fas fa-check-circle text-success"></i> Recommendation Letters</li>
                                </ul>
                            </div>

                            <hr class="summary-divider">

                            <!-- Payment Methods -->
                            <div class="summary-section">
                                <div class="summary-label">Accepted Payment Methods</div>
                                <div class="payment-icons">
                                    <i class="fas fa-credit-card" title="Card Payment"></i>
                                    <i class="fas fa-mobile-alt" title="Orange Money" style="color: #ff6600;"></i>
                                    <i class="fas fa-mobile-alt" title="MTN Mobile Money" style="color: #ffcc00;"></i>
                                </div>
                            </div>

                            <hr class="summary-divider">

                            <div class="alert-summary">
                                <i class="fas fa-info-circle"></i>
                                All fields marked with <span class="text-danger">*</span> are required.
                                <br><br>
                                <strong>Important:</strong> Your application will be processed after payment confirmation.
                            </div>

                            <div class="summary-footer">
                                <i class="fas fa-lock"></i> Secure payment processing
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    /* ==============================================
       MAIN CONTAINER
    ============================================== */
    .application-container {
        background: #f0f2f5;
        min-height: 100vh;
        padding-bottom: 40px;
    }

    /* ==============================================
       HEADER
    ============================================== */
    .application-header {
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

    /* ==============================================
       PROGRESS STEPS
    ============================================== */
    .progress-steps-wrapper {
        background: white;
        border-radius: 16px;
        padding: 24px 30px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
    }

    .progress-steps {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .step {
        display: flex;
        align-items: center;
        gap: 10px;
        opacity: 0.4;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .step.active {
        opacity: 1;
    }

    .step.completed {
        opacity: 0.8;
    }

    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e5e7eb;
        color: #6b7280;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 14px;
        transition: all 0.3s ease;
        flex-shrink: 0;
    }

    .step.active .step-number {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .step.completed .step-number {
        background: #10b981;
        color: white;
    }

    .step-label {
        font-size: 14px;
        font-weight: 500;
        color: #6b7280;
        white-space: nowrap;
    }

    .step.active .step-label {
        color: #1a1a2e;
    }

    .step-line {
        flex: 1;
        height: 2px;
        background: #e5e7eb;
        margin: 0 8px;
    }

    .step-line.active {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
    }

    .progress-bar {
        width: 100%;
        height: 4px;
        background: #e5e7eb;
        border-radius: 4px;
        margin-top: 16px;
        overflow: hidden;
    }

    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 4px;
        transition: width 0.5s ease;
    }

    /* ==============================================
       FORM CARDS
    ============================================== */
    .form-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        margin-bottom: 24px;
        overflow: hidden;
        border: 1px solid rgba(0,0,0,0.04);
        animation: fadeIn 0.4s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .form-card-header {
        padding: 20px 24px;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        display: flex;
        align-items: center;
        gap: 14px;
        background: #f8faff;
    }

    .form-card-icon {
        width: 40px;
        height: 40px;
        background: rgba(102, 126, 234, 0.08);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #667eea;
        font-size: 18px;
    }

    .form-card-title {
        font-size: 16px;
        font-weight: 600;
        color: #1a1a2e;
        margin: 0;
    }

    .form-card-subtitle {
        font-size: 13px;
        color: #6b7280;
        margin: 0;
    }

    .step-badge {
        margin-left: auto;
        font-size: 12px;
        font-weight: 600;
        color: #667eea;
        background: rgba(102, 126, 234, 0.08);
        padding: 4px 12px;
        border-radius: 12px;
    }

    .form-card-body {
        padding: 24px;
    }

    /* ==============================================
       FORM GROUPS
    ============================================== */
    .form-group {
        margin-bottom: 0;
        width: 100%;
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
        width: 100%;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8faff;
        display: block;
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

    .form-control.is-invalid:focus,
    .form-select.is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08);
    }

    .invalid-feedback {
        font-size: 13px;
        margin-top: 4px;
        color: #ef4444;
        display: block;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 60px;
    }

    /* ==============================================
       STEP ACTIONS
    ============================================== */
    .step-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid rgba(0,0,0,0.04);
        justify-content: flex-end;
    }

    .btn-next-step {
        padding: 10px 28px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-next-step:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
    }

    .btn-prev-step {
        padding: 10px 28px;
        background: #f8faff;
        color: #374151;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-prev-step:hover {
        background: #f1f4ff;
        border-color: #667eea;
    }

    /* ==============================================
       FILE UPLOAD
    ============================================== */
    .file-upload-wrapper {
        position: relative;
        width: 100%;
    }

    .file-upload-input {
        position: absolute;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
        z-index: 2;
    }

    .file-upload-label {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 20px;
        border: 2px dashed #d1d5db;
        border-radius: 10px;
        background: #f8faff;
        transition: all 0.3s ease;
        cursor: pointer;
        min-height: 80px;
        color: #6b7280;
        text-align: center;
        width: 100%;
    }

    .file-upload-label i {
        font-size: 28px;
        color: #667eea;
        margin-bottom: 6px;
    }

    .file-upload-label:hover {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.02);
    }

    /* ==============================================
       PAYMENT SECTION
    ============================================== */
    .fee-display {
        background: linear-gradient(135deg, #f8faff 0%, #f1f4ff 100%);
        border-radius: 12px;
        padding: 20px 24px;
        border: 1px solid rgba(102, 126, 234, 0.08);
        margin-bottom: 20px;
        width: 100%;
    }

    .fee-amount {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        width: 100%;
    }

    .fee-label {
        font-size: 15px;
        color: #4a5568;
        font-weight: 500;
        display: block;
    }

    .price-usd {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        display: block;
    }

    .price-local {
        font-size: 14px;
        color: #6b7280;
    }

    .fee-badge {
        padding: 6px 16px;
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* ==============================================
       PAYMENT METHODS
    ============================================== */
    .payment-methods-section {
        margin-bottom: 20px;
    }

    .payment-methods-title {
        font-size: 15px;
        font-weight: 600;
        color: #1a1a2e;
        margin-bottom: 12px;
    }

    .payment-methods-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .payment-method {
        padding: 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: white;
        position: relative;
    }

    .payment-method:hover {
        border-color: #667eea;
        transform: translateY(-2px);
    }

    .payment-method.active {
        border-color: #667eea;
        background: rgba(102, 126, 234, 0.04);
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.08);
    }

    .payment-method-icon {
        font-size: 32px;
        margin-bottom: 6px;
    }

    .payment-method-name {
        font-size: 14px;
        font-weight: 600;
        color: #1a1a2e;
    }

    .payment-method-desc {
        font-size: 11px;
        color: #6b7280;
    }

    .payment-method-check {
        position: absolute;
        top: 8px;
        right: 8px;
        color: #10b981;
        font-size: 16px;
        opacity: 0;
        transition: all 0.3s ease;
    }

    .payment-method.active .payment-method-check {
        opacity: 1;
    }

    /* ==============================================
       PAYMENT FORMS
    ============================================== */
    .payment-form {
        margin-top: 16px;
        padding: 16px;
        background: #f8faff;
        border-radius: 12px;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .card-preview {
        text-align: center;
        padding: 20px;
    }

    .card-type-icons {
        font-size: 36px;
        color: #6b7280;
        margin-bottom: 8px;
    }

    .card-type-icons i {
        margin: 0 6px;
    }

    .card-preview-text {
        color: #6b7280;
        font-size: 14px;
    }

    .card-element {
        padding: 16px;
        border: 2px solid #e5e7eb;
        border-radius: 10px;
        background: white;
        min-height: 60px;
        transition: all 0.3s ease;
    }

    .card-element:focus-within {
        border-color: #667eea;
        box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.08);
    }

    .card-errors {
        color: #ef4444;
        font-size: 14px;
        margin-top: 8px;
        min-height: 20px;
    }

    /* ==============================================
       MOBILE MONEY
    ============================================== */
    .mobile-money-details {
        padding: 16px;
        background: white;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .mobile-money-number {
        background: #f8faff;
        border-radius: 8px;
        padding: 12px 16px;
        border: 1px solid #e5e7eb;
        text-align: center;
        margin-bottom: 12px;
    }

    .number-display {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .number-label {
        font-size: 14px;
        color: #6b7280;
        font-weight: 500;
    }

    .number-value {
        font-size: 20px;
        font-weight: 700;
        color: #667eea;
        letter-spacing: 1px;
    }

    .amount-display {
        background: #f8faff;
        padding: 12px 16px;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .amount-label {
        color: #6b7280;
        font-size: 14px;
    }

    .amount-value {
        font-size: 18px;
        font-weight: 700;
        color: #1a1a2e;
    }

    /* ==============================================
       CHECKBOXES
    ============================================== */
    .custom-checkbox {
        padding: 10px 16px;
        background: #f8faff;
        border-radius: 10px;
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        margin-bottom: 8px;
    }

    .custom-checkbox:hover {
        background: #f1f4ff;
        border-color: rgba(102, 126, 234, 0.1);
    }

    .custom-checkbox .form-check-input {
        width: 18px;
        height: 18px;
        margin-top: 2px;
        accent-color: #667eea;
        cursor: pointer;
    }

    .custom-checkbox .form-check-label {
        font-size: 14px;
        color: #374151;
        cursor: pointer;
        margin-left: 8px;
    }

    /* ==============================================
       PAYMENT STATUS
    ============================================== */
    .payment-status {
        text-align: center;
        padding: 20px;
    }

    .payment-spinner {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
    }

    .payment-spinner .spinner-border {
        width: 48px;
        height: 48px;
    }

    /* ==============================================
       SIDEBAR
    ============================================== */
    .sidebar-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.04);
        border: 1px solid rgba(0,0,0,0.04);
        overflow: hidden;
        position: sticky;
        top: 80px;
    }

    .sidebar-card-header {
        padding: 20px 24px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .sidebar-card-title {
        color: white;
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .sidebar-card-body {
        padding: 24px;
    }

    .summary-section {
        margin-bottom: 16px;
    }

    .summary-label {
        font-size: 13px;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .summary-value {
        font-size: 28px;
        font-weight: 700;
        color: #1a1a2e;
        margin-top: 2px;
    }

    .summary-sub {
        font-size: 13px;
        color: #6b7280;
    }

    .summary-divider {
        border-color: rgba(0,0,0,0.04);
        margin: 16px 0;
    }

    .summary-list {
        list-style: none;
        padding: 0;
        margin: 8px 0 0;
    }

    .summary-list li {
        padding: 4px 0;
        font-size: 14px;
        color: #374151;
    }

    .summary-list li i {
        margin-right: 8px;
    }

    .payment-icons {
        display: flex;
        gap: 12px;
        margin-top: 6px;
    }

    .payment-icons i {
        font-size: 24px;
        color: #667eea;
    }

    .alert-summary {
        background: #f8faff;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13px;
        color: #4a5568;
        margin-bottom: 16px;
        border-left: 3px solid #667eea;
    }

    .alert-summary i {
        color: #667eea;
        margin-right: 8px;
    }

    .btn-submit {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 30px rgba(102, 126, 234, 0.4);
    }

    .btn-submit:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
    }

    .summary-footer {
        text-align: center;
        margin-top: 12px;
        font-size: 13px;
        color: #6b7280;
    }

    .summary-footer i {
        margin-right: 4px;
    }

    /* ==============================================
       ALERTS
    ============================================== */
    .alert {
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .alert-info {
        background: #d1ecf1;
        color: #0c5460;
        border: 1px solid #bee5eb;
    }

    .alert-info i {
        color: #17a2b8;
    }

    /* ==============================================
       RESPONSIVE
    ============================================== */
    @media (max-width: 992px) {
        .header-title { font-size: 22px; }
        .sidebar-card { margin-top: 24px; position: relative; top: 0; }
        .payment-methods-grid { grid-template-columns: repeat(3, 1fr); }
    }

    @media (max-width: 768px) {
        .header-content { flex-direction: column; text-align: center; }
        .header-title { font-size: 20px; }
        .progress-steps { flex-wrap: wrap; gap: 8px; justify-content: center; }
        .step-label { font-size: 12px; }
        .step-number { width: 30px; height: 30px; font-size: 12px; }
        .form-card-body { padding: 16px; }
        .step-actions { flex-direction: column; }
        .step-actions button { width: 100%; justify-content: center; }
        .payment-methods-grid { grid-template-columns: 1fr; }
        .fee-amount { flex-direction: column; text-align: center; }
        .fee-badge { align-self: center; }
        .number-display { flex-direction: column; gap: 4px; }
    }

    @media (max-width: 576px) {
        .application-header { padding: 16px 0; }
        .progress-steps-wrapper { padding: 16px; }
        .step-label { display: none; }
        .price-usd { font-size: 24px; }
    }
</style>
@endpush

@push('scripts')
<script>
    // =============================================
    // STEP NAVIGATION
    // =============================================
    let currentStep = 1;
    const totalSteps = 5;

    function updateSteps(step) {
        document.querySelectorAll('.form-step').forEach(el => el.style.display = 'none');
        document.querySelector(`.form-step[data-step="${step}"]`).style.display = 'block';
        
        document.querySelectorAll('.step').forEach(el => {
            const num = parseInt(el.dataset.step);
            el.classList.remove('active', 'completed');
            if (num === step) el.classList.add('active');
            else if (num < step) el.classList.add('completed');
        });
        
        const progress = ((step - 1) / (totalSteps - 1)) * 100;
        document.querySelector('.progress-fill').style.width = progress + '%';
        
        document.querySelectorAll('.step-line').forEach((el, index) => {
            if (index < step - 1) el.classList.add('active');
            else el.classList.remove('active');
        });
        
        currentStep = step;
    }

    document.querySelectorAll('.btn-next-step').forEach(btn => {
        btn.addEventListener('click', function() {
            const next = parseInt(this.dataset.next);
            updateSteps(next);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    document.querySelectorAll('.btn-prev-step').forEach(btn => {
        btn.addEventListener('click', function() {
            const prev = parseInt(this.dataset.prev);
            updateSteps(prev);
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    });

    // =============================================
    // PAYMENT METHOD SELECTION
    // =============================================
    const paymentMethods = document.querySelectorAll('.payment-method');
    const cardForm = document.getElementById('cardPaymentForm');
    const mobileForm = document.getElementById('mobileMoneyForm');

    paymentMethods.forEach(method => {
        method.addEventListener('click', function() {
            paymentMethods.forEach(m => m.classList.remove('active'));
            this.classList.add('active');
            
            const methodType = this.dataset.method;
            
            // Update hidden input for payment method
            const paymentMethodInput = document.querySelector('input[name="payment_method"]');
            if (paymentMethodInput) {
                paymentMethodInput.value = methodType;
            }
            
            if (methodType === 'card') {
                cardForm.style.display = 'block';
                mobileForm.style.display = 'none';
            } else {
                cardForm.style.display = 'none';
                mobileForm.style.display = 'block';
                
                // Update mobile number based on provider
                const mobileNumber = document.getElementById('mobileNumber');
                if (methodType === 'orange_money') {
                    mobileNumber.textContent = '+237 678 901 234';
                } else if (methodType === 'mtn_money') {
                    mobileNumber.textContent = '+237 690 123 456';
                }
            }
        });
    });

    // =============================================
    // FILE UPLOAD HANDLER
    // =============================================
    function handleFileUpload(input, labelId) {
        const label = document.getElementById(labelId);
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            label.textContent = fileName;
            label.style.color = '#667eea';
        } else {
            label.textContent = 'Choose file or drag & drop';
            label.style.color = '#6b7280';
        }
    }

    // =============================================
    // DYNAMIC COURSE LOADING
    // =============================================
    document.getElementById('university_id').addEventListener('change', function() {
        const universityId = this.value;
        const courseSelect = document.getElementById('selected_courses');
        
        if (universityId) {
            fetch(`/api/universities/${universityId}/courses`)
                .then(response => response.json())
                .then(courses => {
                    courseSelect.innerHTML = '<option value="">Select a course</option>';
                    courses.forEach(course => {
                        const option = document.createElement('option');
                        option.value = course.id;
                        option.textContent = `${course.name} (${course.field_of_study})`;
                        courseSelect.appendChild(option);
                    });
                })
                .catch(() => {});
        }
    });

    // =============================================
    // FORM VALIDATION & SUBMISSION
    // =============================================
    document.getElementById('applicationForm').addEventListener('submit', function(e) {
        const btn = document.getElementById('submitBtn');
        
        // Check if all required fields are filled
        const requiredFields = this.querySelectorAll('[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!field.value || field.value.trim() === '') {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        
        // Check file uploads
        const fileInputs = this.querySelectorAll('.file-upload-input[required]');
        fileInputs.forEach(input => {
            if (!input.files || input.files.length === 0) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        
        // Check mobile number for mobile money
        const activeMethod = document.querySelector('.payment-method.active');
        if (activeMethod && activeMethod.dataset.method !== 'card') {
            const mobileNumber = document.getElementById('mobile_number');
            if (!mobileNumber || !mobileNumber.value || mobileNumber.value.trim() === '') {
                mobileNumber.classList.add('is-invalid');
                isValid = false;
            } else {
                mobileNumber.classList.remove('is-invalid');
            }
        }
        
        if (!isValid) {
            e.preventDefault();
            showToast('Please fill in all required fields and upload required documents.', 'error');
            
            const firstInvalid = this.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
            return;
        }
        
        // Show payment processing status
        const paymentStatus = document.getElementById('paymentStatus');
        if (paymentStatus) {
            paymentStatus.style.display = 'block';
        }
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';
    });

    // =============================================
    // TOAST NOTIFICATION
    // =============================================
    function showToast(message, type = 'info') {
        let container = document.getElementById('toastContainer');
        if (!container) {
            container = document.createElement('div');
            container.id = 'toastContainer';
            container.style.cssText = 'position: fixed; top: 80px; right: 20px; z-index: 9999; display: flex; flex-direction: column; gap: 10px; max-width: 400px; width: 100%;';
            document.body.appendChild(container);
        }
        
        const toast = document.createElement('div');
        const colors = {
            success: '#10b981',
            error: '#ef4444',
            warning: '#f59e0b',
            info: '#3b82f6'
        };
        
        toast.style.cssText = `
            padding: 14px 20px;
            border-radius: 12px;
            color: white;
            font-size: 14px;
            background: ${colors[type] || colors.info};
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            animation: slideInRight 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 12px;
        `;
        
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        
        toast.innerHTML = `
            <i class="fas ${icons[type] || icons.info}" style="font-size: 18px;"></i>
            <span>${message}</span>
            <button onclick="this.parentElement.remove()" style="background: none; border: none; color: rgba(255,255,255,0.7); cursor: pointer; font-size: 18px; margin-left: auto;">×</button>
        `;
        
        container.appendChild(toast);
        
        setTimeout(() => {
            if (toast.parentElement) {
                toast.style.animation = 'slideInRight 0.3s ease-out reverse';
                setTimeout(() => toast.remove(), 300);
            }
        }, 5000);
    }

    // =============================================
    // UPDATE SUMMARY FEE
    // =============================================
    document.getElementById('is_priority')?.addEventListener('change', function() {
        const baseFee = {{ $fee }};
        const priorityFee = 10;
        const rate = 600;
        const total = this.checked ? baseFee + priorityFee : baseFee;
        
        document.getElementById('summaryFee').textContent = '$' + total + '.00';
        document.getElementById('summaryFeeLocal').textContent = '≈ ' + (total * rate).toLocaleString() + ' FCFA';
        document.getElementById('mobileAmount').textContent = (total * rate).toLocaleString() + ' FCFA';
    });
</script>
@endpush
@endsection