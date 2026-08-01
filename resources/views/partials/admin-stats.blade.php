@php
    use App\Models\User;
    use App\Models\Application;
    use App\Models\Payment;
    
    $stats = [
        'users' => User::count(),
        'students' => User::where('role', 'student')->count(),
        'universities' => User::where('role', 'university')->count(),
        'applications' => Application::count(),
        'revenue' => Payment::where('status', 'completed')->sum('amount'),
        'pending_applications' => Application::where('status', 'pending_payment')->count(),
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Total Users</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['users'] }}</h3>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Students</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['students'] }}</h3>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Universities</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['universities'] }}</h3>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Applications</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['applications'] }}</h3>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Pending</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['pending_applications'] }}</h3>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border border-gray-100">
        <p class="text-gray-500 text-xs uppercase tracking-wide">Revenue</p>
        <h3 class="text-2xl font-bold text-gray-800 mt-1">${{ number_format($stats['revenue'], 2) }}</h3>
    </div>
</div>

