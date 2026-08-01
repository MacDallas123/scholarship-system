{{-- resources/views/partials/recent-applications.blade.php --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
        <h3 class="font-semibold text-gray-800">Recent Applications</h3>
        <a href="{{ route('student.applications.index') }}" class="text-sm text-purple-600 hover:text-purple-700">
            View All <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    <div class="divide-y divide-gray-100">
        @forelse($recentApplications ?? [] as $application)
            <div class="px-6 py-4 hover:bg-gray-50 transition">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-800">{{ $application->application_reference }}</p>
                        <p class="text-sm text-gray-500">{{ $application->university->university_name ?? 'N/A' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            @if($application->status == 'accepted') bg-green-100 text-green-800
                            @elseif($application->status == 'rejected') bg-red-100 text-red-800
                            @elseif($application->status == 'processing') bg-yellow-100 text-yellow-800
                            @elseif($application->status == 'reviewed') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst(str_replace('_', ' ', $application->status)) }}
                        </span>
                        <p class="text-xs text-gray-400 mt-1">{{ $application->created_at->diffForHumans() }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="px-6 py-8 text-center text-gray-500">
                <i class="fas fa-inbox text-3xl mb-3 block text-gray-300"></i>
                <p>No applications yet. Start your first application!</p>
            </div>
        @endforelse
    </div>
</div>