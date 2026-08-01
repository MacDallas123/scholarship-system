{{-- resources/views/partials/navbar.blade.php --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="fas fa-graduation-cap"></i> Scholarship Platform
        </a>
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(auth()->user()->isStudent())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('student.applications.index') }}">
                                <i class="fas fa-file-alt"></i> Applications
                            </a>
                        </li>
                    @endif
                    
                    @if(auth()->user()->isUniversity())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('university.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('university.applications.index') }}">
                                <i class="fas fa-file-alt"></i> Applications
                            </a>
                        </li>
                    @endif
                    
                    @if(auth()->user()->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                <i class="fas fa-tachometer-alt"></i> Admin
                            </a>
                        </li>
                    @endif
                @endauth
            </ul>
            
            <ul class="navbar-nav ms-auto">
                <!-- Language Switcher -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="languageDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-globe"></i> {{ strtoupper(app()->getLocale()) }}
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        @foreach(config('app.available_locales') as $locale)
                            <a class="dropdown-item" href="{{ route('locale', $locale) }}">
                                {{ strtoupper($locale) }}
                            </a>
                        @endforeach
                    </div>
                </li>
                
                @auth
                    <!-- Notifications -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-bell"></i>
                            @if($unreadNotifications = auth()->user()->notifications()->unread()->count())
                                <span class="badge bg-danger">{{ $unreadNotifications }}</span>
                            @endif
                        </a>
                        <div class="dropdown-menu dropdown-menu-end" style="width: 350px;">
                            <h6 class="dropdown-header">Notifications</h6>
                            @foreach(auth()->user()->notifications()->latest()->limit(5)->get() as $notification)
                                <a class="dropdown-item {{ $notification->is_read ? '' : 'bg-light' }}" href="#">
                                    <div>
                                        <strong>{{ $notification->title }}</strong>
                                        <p class="mb-0 small text-muted">{{ $notification->message }}</p>
                                        <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                </a>
                                @if(!$loop->last)
                                    <div class="dropdown-divider"></div>
                                @endif
                            @endforeach
                            @if(auth()->user()->notifications()->count() > 5)
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-center" href="#">View all notifications</a>
                            @endif
                        </div>
                    </li>
                    
                    <!-- User Menu -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <img src="{{ auth()->user()->avatar }}" class="rounded-circle" width="30" height="30" alt="Avatar">
                            {{ auth()->user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-end">
                            @if(auth()->user()->isStudent())
                                <a class="dropdown-item" href="{{ route('student.profile.show') }}">
                                    <i class="fas fa-user"></i> Profile
                                </a>
                                <a class="dropdown-item" href="{{ route('student.profile.edit') }}">
                                    <i class="fas fa-cog"></i> Settings
                                </a>
                            @elseif(auth()->user()->isUniversity())
                                <a class="dropdown-item" href="{{ route('university.profile.show') }}">
                                    <i class="fas fa-user"></i> Profile
                                </a>
                            @endif
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>
                @endauth
                
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i> Register
                        </a>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>