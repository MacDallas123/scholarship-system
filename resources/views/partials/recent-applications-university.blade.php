@php
    use App\Models\Application;
    use Illuminate\Support\Facades\Auth;
    
    $university = Auth::user()->university;
    $recentApps = Application::where('university_id', $university->id ?? 0)
        ->with(['student', 'student.user'])
        ->latest()
        ->limit(5)
        ->get();
@endphp

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h5 class="font-semibold text-gray-800"><i class="fas fa-file-alt text-indigo-500 mr-2"></i>Recent Applications</h5>
        <a href="{{ route('university.application.index') }}" class="text-sm text-indigo-500 hover:text-indigo-700">View All <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
    <div class="p-4">
        @if($recentApps->count() > 0)
            <div class="space-y-3">
                @foreach($recentApps as $app)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-indigo-100 flex items-center justify-center">
                                <span class="text-indigo-600 font-semibold text-sm">{{ substr($app->student->first_name ?? '?', 0, 1) }}{{ substr($app->student->last_name ?? '?', 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">{{ $app->student->first_name ?? 'N/A' }} {{ $app->student->last_name ?? '' }}</p>
                                <p class="text-xs text-gray-500">{{ $app->application_reference }} • {{ $app->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="px-3 py-1 text-xs rounded-full font-medium 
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
                <p class="text-gray-500">No applications received yet</p>
            </div>
        @endif
    </div>
</div>

