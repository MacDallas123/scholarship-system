{{-- resources/views/partials/quick-actions.blade.php --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
    <h3 class="font-semibold text-gray-800 mb-4">Quick Actions</h3>
    <div class="space-y-3">
        @if(Auth::user()->isStudent())
            <a href="{{ route('student.applications.create') }}" 
               class="flex items-center p-3 rounded-lg hover:bg-purple-50 transition group">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center group-hover:bg-purple-200 transition">
                    <i class="fas fa-plus text-purple-600"></i>
                </div>
                <div class="ml-3">
                    <p class="font-medium text-gray-800">New Application</p>
                    <p class="text-xs text-gray-500">Start a new scholarship application</p>
                </div>
            </a>
            <a href="{{ route('student.documents') }}" 
               class="flex items-center p-3 rounded-lg hover:bg-blue-50 transition group">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center group-hover:bg-blue-200 transition">
                    <i class="fas fa-upload text-blue-600"></i>
                </div>
                <div class="ml-3">
                    <p class="font-medium text-gray-800">Upload Documents</p>
                    <p class="text-xs text-gray-500">Upload required documents</p>
                </div>
            </a>
        @endif
        <a href="{{ route('profile.edit') }}" 
           class="flex items-center p-3 rounded-lg hover:bg-green-50 transition group">
            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center group-hover:bg-green-200 transition">
                <i class="fas fa-user-edit text-green-600"></i>
            </div>
            <div class="ml-3">
                <p class="font-medium text-gray-800">Edit Profile</p>
                <p class="text-xs text-gray-500">Update your personal information</p>
            </div>
        </a>
    </div>
</div>