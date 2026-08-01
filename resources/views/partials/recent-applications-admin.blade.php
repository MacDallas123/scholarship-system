@php
    use App\Models\Application;
    
    $recentApps = Application::with(['student', 'student.user', 'university'])
        ->latest()
        ->limit(5)
        ->get();
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h5 class="font-semibold text-gray-800"><i class="fas fa-file-alt text-indigo-500 mr-2"></i>Recent Applications</h5>
        <a href="{{ route('admin.applications.index') }}" class="text-sm text-indigo-500 hover:text-indigo-700">View All <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
    <div class="p-4">
        @if($recentApps->count() > 0)
            <div class="space-y-3">
                @foreach($recentApps as $app)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="min-w-0 flex-1">
                            <p class="font-medium text-gray-800 text-sm truncate">
                                {{ $app->student->first_name ?? 'N/A' }} {{ $app->student->last_name ?? '' }}
                                <span class="text-gray-400 font-normal">→</span>
                                {{ $app->university->university_name ?? 'N/A' }}
                            </p>
                            <p class="text-xs text-gray-500">{{ $app->application_reference }} • {{ $app->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="ml-3 px-3 py-1 text-xs rounded-full font-medium whitespace-nowrap
                            @if($app->status == 'accepted') bg-green-100 text-green-700
                            @elseif($app->status == 'rejected') bg-red-100 text-red-700
                            @elseif($app->status == 'processing') bg-yellow-100 text-yellow-700
                            @else bg-gray-100 text-gray-700 @endif">
                            {{ ucfirst(str_replace('_', ' ', $app->status)) }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                <p class="text-gray-500">No applications yet</p>
            </div>
        @endif
    </div>
</div>

