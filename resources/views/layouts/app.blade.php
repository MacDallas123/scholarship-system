{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Scholarship Platform'))</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: #f3f4f6;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        
        .app-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 20px;
            max-width: 1440px;
            margin: 0 auto;
            width: 100%;
        }
        
        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        /* Navbar Styles */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            padding: 12px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-weight: 700;
            font-size: 20px;
            color: #1a1a2e;
        }
        
        .navbar-brand .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
        
        .navbar-brand span {
            color: #667eea;
        }
        
        .navbar-nav {
            display: flex;
            align-items: center;
            gap: 20px;
            list-style: none;
        }
        
        .navbar-nav a {
            color: #6b7280;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            font-size: 14px;
        }
        
        .navbar-nav a:hover {
            color: #667eea;
        }
        
        .navbar-nav .nav-link.active {
            color: #667eea;
        }
        
        .nav-btn {
            padding: 8px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .nav-btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .nav-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
            color: white;
        }
        
        .nav-btn-outline {
            background: transparent;
            color: #667eea;
            border: 2px solid #667eea;
        }
        
        .nav-btn-outline:hover {
            background: #667eea;
            color: white;
        }
        
        .user-menu {
            position: relative;
            cursor: pointer;
        }
        
        .user-menu .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e5e7eb;
        }
        
        .user-menu .dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 8px);
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            min-width: 200px;
            padding: 8px 0;
            display: none;
            border: 1px solid #f3f4f6;
        }
        
        .user-menu:hover .dropdown-menu {
            display: block;
        }
        
        .dropdown-menu a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 20px;
            color: #374151;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.2s ease;
        }
        
        .dropdown-menu a:hover {
            background: #f9fafb;
        }
        
        .dropdown-menu .dropdown-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 4px 0;
        }
        
        /* Footer */
        .footer {
            background: white;
            border-top: 1px solid #e5e7eb;
            padding: 24px 0;
            margin-top: auto;
        }
        
        .footer .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        
        .footer p {
            color: #6b7280;
            font-size: 14px;
        }
        
        .footer-links {
            display: flex;
            gap: 20px;
        }
        
        .footer-links a {
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: #667eea;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            color: #374151;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .menu-toggle {
                display: block;
            }
            
            .navbar-nav {
                display: none;
                flex-direction: column;
                width: 100%;
                padding: 16px 0;
                gap: 12px;
            }
            
            .navbar-nav.open {
                display: flex;
            }
            
            .navbar .container {
                flex-wrap: wrap;
            }
            
            .footer .container {
                flex-direction: column;
                text-align: center;
            }
        }
        
        /* Toast Messages */
        .toast-container {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 400px;
            width: 100%;
        }
        
        .toast {
            padding: 14px 20px;
            border-radius: 12px;
            color: white;
            font-size: 14px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            animation: slideInRight 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .toast-success { background: #10b981; }
        .toast-error { background: #ef4444; }
        .toast-warning { background: #f59e0b; }
        .toast-info { background: #3b82f6; }
        
        .toast i { font-size: 18px; }
        
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .toast-close {
            background: none;
            border: none;
            color: rgba(255,255,255,0.7);
            cursor: pointer;
            font-size: 18px;
            margin-left: auto;
        }
        
        .toast-close:hover {
            color: white;
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Navigation -->
        <nav class="navbar">
            <div class="container">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <span class="brand-icon"><i class="fas fa-graduation-cap"></i></span>
                    Scholarship<span>Hub</span>
                </a>
                
                <button class="menu-toggle" onclick="toggleMenu()">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="navbar-nav" id="navbarNav">
                    @auth
                        @if(auth()->user()->isStudent())
                            <li><a href="{{ route('student.dashboard') }}" class="nav-link {{ request()->routeIs('student.*') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a></li>
                            <li><a href="{{ route('student.applications.index') }}" class="nav-link {{ request()->routeIs('student.applications.*') ? 'active' : '' }}">
                                <i class="fas fa-file-alt"></i> Applications
                            </a></li>
                        @elseif(auth()->user()->isUniversity())
                            <li><a href="{{ route('university.dashboard') }}" class="nav-link {{ request()->routeIs('university.*') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt"></i> Dashboard
                            </a></li>
                            <li><a href="{{ route('university.applications.index') }}" class="nav-link {{ request()->routeIs('university.applications.*') ? 'active' : '' }}">
                                <i class="fas fa-file-alt"></i> Applications
                            </a></li>
                        @elseif(auth()->user()->isAdmin())
                            <li><a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                                <i class="fas fa-tachometer-alt"></i> Admin
                            </a></li>
                        @endif
                        
                        <!-- User Menu -->
                        <li class="user-menu">
                            <div style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                                <img src="{{ auth()->user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=667eea&color=fff' }}" 
                                     alt="Avatar" class="avatar">
                                <span style="font-size: 14px; font-weight: 500; color: #374151;">
                                    {{ auth()->user()->name }}
                                </span>
                                <i class="fas fa-chevron-down" style="font-size: 12px; color: #9ca3af;"></i>
                            </div>
                            <div class="dropdown-menu">
                                @if(auth()->user()->isStudent())
                                    <a href="{{ route('student.profile.show') }}">
                                        <i class="fas fa-user"></i> My Profile
                                    </a>
                                @elseif(auth()->user()->isUniversity())
                                    <a href="{{ route('university.profile.show') }}">
                                        <i class="fas fa-user"></i> My Profile
                                    </a>
                                @else
                                    <a href="{{ route('admin.settings.index') }}">
                                        <i class="fas fa-cog"></i> Settings
                                    </a>
                                @endif
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" style="width: 100%; text-align: left; background: none; border: none; padding: 10px 20px; font-size: 14px; cursor: pointer; display: flex; align-items: center; gap: 10px; color: #ef4444;">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="nav-btn nav-btn-outline">
                            <i class="fas fa-sign-in-alt"></i> Login
                        </a></li>
                        <li><a href="{{ route('register') }}" class="nav-btn nav-btn-primary">
                            <i class="fas fa-user-plus"></i> Get Started
                        </a></li>
                    @endauth
                </ul>
            </div>
        </nav>
        
        <!-- Main Content -->
        <main class="main-content">
            @yield('content')
        </main>
        
        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; {{ date('Y') }} ScholarshipHub. All rights reserved.</p>
                <div class="footer-links">
                    <a href="#"><i class="fas fa-envelope"></i> support@scholarshiphub.com</a>
                    <a href="#"><i class="fas fa-phone"></i> +1 (555) 123-4567</a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
        </footer>
    </div>
    
    <!-- Toast Container -->
    <div class="toast-container" id="toastContainer"></div>
    
    <script>
        // Mobile menu toggle
        function toggleMenu() {
            const nav = document.getElementById('navbarNav');
            nav.classList.toggle('open');
        }
        
        // Toast notifications
        function showToast(message, type = 'info') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast toast-${type}`;
            
            const icons = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle',
                info: 'fa-info-circle'
            };
            
            toast.innerHTML = `
                <i class="fas ${icons[type] || icons.info}"></i>
                <span>${message}</span>
                <button class="toast-close" onclick="this.parentElement.remove()">×</button>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentElement) {
                    toast.style.animation = 'slideInRight 0.3s ease-out reverse';
                    setTimeout(() => toast.remove(), 300);
                }
            }, 5000);
        }
        
        // Show session messages as toasts
        @if(session('success'))
            showToast('{{ session('success') }}', 'success');
        @endif
        
        @if(session('error'))
            showToast('{{ session('error') }}', 'error');
        @endif
        
        @if(session('warning'))
            showToast('{{ session('warning') }}', 'warning');
        @endif
        
        @if(session('info'))
            showToast('{{ session('info') }}', 'info');
        @endif
    </script>
    
    @stack('scripts')
</body>
</html>