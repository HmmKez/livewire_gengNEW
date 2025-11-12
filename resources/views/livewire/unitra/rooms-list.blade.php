@section('title', 'All Available Rooms')

<div class="p-4 sm:p-6">
    <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-6">Available Rooms</h1>

    @if($rooms->isEmpty())
        <div class="text-center py-10 bg-white rounded-lg shadow-md">
            <p class="text-gray-500 text-lg mb-4">No rooms available at the moment.</p>
            <p class="text-gray-400 text-sm">Please check back later for new listings.</p>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rooms as $room)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200 hover:shadow-xl transition duration-300">
                    {{-- Room Image --}}
                    <div class="h-48 bg-gray-100">
                        @if($room->images && count($room->images) > 0)
                            <img class="w-full h-full object-cover" 
                                 src="{{ $room->images[0] }}" 
                                 alt="Room {{ $room->room_number }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-400 to-purple-500">
                                <span class="text-white text-xl font-bold">Room {{ $room->room_number }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h2 class="text-xl font-bold text-gray-900">
                                Room {{ $room->room_number }}
                            </h2>
                            <span class="text-lg font-semibold text-green-600">
                                ₱{{ number_format($room->price, 2) }}/mo
                            </span>
                        </div>

                        {{-- Property Info --}}
                        @if($room->property)
                            <p class="text-sm text-gray-600 mb-2">
                                <strong>Property:</strong> {{ $room->property->property_name }}
                            </p>
                            <p class="text-sm text-gray-600 mb-3">
                                📍 {{ Str::limit($room->property->address, 50) }}
                            </p>
                        @endif

                        {{-- Room Details --}}
                        <div class="flex justify-between text-sm text-gray-600 mb-4">
                            <span>👥 Capacity: {{ $room->capacity }} people</span>
                            <span class="text-green-500 font-semibold">✅ Available</span>
                        </div>

                        {{-- Buttons --}}
                        <div class="flex space-x-2">
                            <a href="{{ route('unitra.room', $room->id) }}" 
                               class="flex-1 text-center bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                                View Details
                            </a>
                            <a href="{{ route('unitra.property.rooms', $room->property_id) }}" 
                               class="bg-gray-600 text-white py-2 px-4 rounded hover:bg-gray-700 transition">
                                View Property
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>