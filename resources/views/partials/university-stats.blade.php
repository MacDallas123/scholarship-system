@php
    use App\Models\Application;
    use App\Models\University;
    use Illuminate\Support\Facades\Auth;
    
    $university = Auth::user()->university;
    $today = \Carbon\Carbon::today();
    
    $stats = [
        'total' => Application::where('university_id', $university->id ?? 0)->count(),
        'pending' => Application::where('university_id', $university->id ?? 0)->where('status', 'pending_payment')->count(),
        'processing' => Application::where('university_id', $university->id ?? 0)->where('status', 'processing')->count(),
        'accepted' => Application::where('university_id', $university->id ?? 0)->where('status', 'accepted')->count(),
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Applications</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['total'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-file-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pending</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['pending'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-clock text-yellow-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Processing</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['processing'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-spinner text-purple-600 text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Accepted</p>
                <h3 class="text-2xl font-bold text-gray-800 mt-1">{{ $stats['accepted'] }}</h3>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-check-circle text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
</div>

