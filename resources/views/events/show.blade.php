<x-app-layout>
    <div class="py-6 px-4 max-w-xl mx-auto">
        <div class="relative bg-white rounded-3xl shadow-lg overflow-hidden border">
            <div class="absolute top-4 right-4 z-10" x-data="{ open: false }">
                <button @click="open = !open" class="bg-black/50 text-white p-2 rounded-full">
                    ⋮
                </button>
                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-40 bg-white border rounded-xl shadow-xl p-2">
                    <form action="{{ route('events.toggle', $event->id) }}" method="POST">
                        @csrf
                        <button class="w-full text-left px-4 py-2 hover:bg-gray-100 rounded-lg">⭐ Favourite</button>
                    </form>
                    <button @click="window.location.hash = '#report-section'" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg">🚩 Report</button>
                </div>
            </div>

            <img src="{{ asset('storage/'.$event->poster) }}" class="w-full h-auto object-cover">

            <div class="p-6">
                <h2 class="text-2xl font-black">{{ $event->title }}</h2>
                <div class="flex gap-4 text-sm text-gray-500 mt-2">
                    <span>📅 {{ $event->event_date }}</span>
                    <span>📍 {{ $event->venue }}</span>
                </div>
                <div class="mt-6 text-gray-700 leading-relaxed">
                    {{ $event->description }}
                </div>
            </div>
        </div>

        <div id="report-section" class="mt-10 bg-white p-6 rounded-3xl border shadow-sm">
            <h3 class="font-bold text-lg mb-4">Report this event</h3>
            <form action="{{ route('events.report', $event->id) }}" method="POST">
                @csrf
                <div class="space-y-3">
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="reason[]" value="Inappropriate" class="rounded text-blue-600">
                        <span>Inappropriate Content</span>
                    </label>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="reason[]" value="Spam" class="rounded text-blue-600">
                        <span>Spam / Scam</span>
                    </label>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" name="reason[]" value="Incorrect" class="rounded text-blue-600">
                        <span>Incorrect Information</span>
                    </label>
                </div>
                
                <textarea name="description" placeholder="Optional: Tell us more..." class="w-full mt-4 rounded-xl border-gray-300 h-24"></textarea>
                
                <button type="submit" class="w-full mt-4 bg-red-600 text-white font-bold py-3 rounded-xl">
                    SUBMIT REPORT
                </button>
            </form>
        </div>
    </div>
</x-app-layout>