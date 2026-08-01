{{-- resources/views/partials/upcoming-deadlines.blade.php --}}
<div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mt-4">
    <h3 class="font-semibold text-gray-800 mb-4">Upcoming Deadlines</h3>
    @php
        $deadlines = [
            ['name' => 'Harvard Scholarship', 'date' => now()->addDays(15), 'type' => 'application'],
            ['name' => 'Stanford Grant', 'date' => now()->addDays(25), 'type' => 'document'],
            ['name' => 'MIT Fellowship', 'date' => now()->addDays(30), 'type' => 'interview'],
        ];
    @endphp
    <div class="space-y-3">
        @foreach($deadlines as $deadline)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-medium text-gray-800 text-sm">{{ $deadline['name'] }}</p>
                    <p class="text-xs text-gray-500">{{ ucfirst($deadline['type']) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-purple-600">
                        {{ $deadline['date']->diffForHumans(['parts' => 2]) }}
                    </p>
                    <p class="text-xs text-gray-400">{{ $deadline['date']->format('M d, Y') }}</p>
                </div>
            </div>
        @endforeach
    </div>
</div>