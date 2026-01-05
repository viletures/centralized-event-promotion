<x-app-layout>
    <div class="py-6 px-4 max-w-lg mx-auto">
        <h2 class="text-xl font-bold mb-4">Event Calendar</h2>
        
        <div class="bg-white p-4 rounded-2xl shadow-sm border mb-6">
            <div class="grid grid-cols-7 gap-1 text-center text-xs font-bold text-gray-400 mb-2">
                <span>S</span><span>M</span><span>T</span><span>W</span><span>T</span><span>F</span><span>S</span>
            </div>
            <div class="grid grid-cols-7 gap-1">
                @for($i = 1; $i <= 31; $i++)
                    @php $hasEvent = $favs->contains('event_date', '2025-12-' . str_pad($i, 2, '0', STR_PAD_LEFT)); @endphp
                    <div class="h-10 flex flex-col items-center justify-center border rounded-lg {{ $hasEvent ? 'bg-blue-50 border-blue-200' : '' }}">
                        <span class="text-sm">{{ $i }}</span>
                        @if($hasEvent) <div class="w-1 h-1 bg-blue-500 rounded-full"></div> @endif
                    </div>
                @endfor
            </div>
        </div>

        @if($nextEvent)
            <div class="text-center mt-10">
                <p class="text-gray-500">In {{ $daysToNext }} days</p>
                <div class="mt-2 bg-black text-white p-4 rounded-2xl shadow-lg">
                    <h3 class="font-bold text-lg">{{ $nextEvent->title }}</h3>
                    <a href="{{ route('events.show', $nextEvent->id) }}" class="text-xs text-gray-400">View Details →</a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>