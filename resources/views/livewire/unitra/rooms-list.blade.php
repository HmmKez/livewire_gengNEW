@section('title', 'All Rooms')

<div class="p-4 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Available Rooms</h1>

    @if($rooms->isEmpty())
        <div class="text-center py-10">
            <p class="text-gray-500 text-lg">No rooms available at the moment.</p>
            <a href="{{ route('unitra.createasset') }}" class="mt-4 inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700">
                Create Your First Room
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($rooms as $room)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                    {{-- Room Image --}}
                    <div class="h-48 bg-gray-100">
                        @if($room->images && count($room->images) > 0)
                            <img class="w-full h-full object-cover" 
                                 src="{{ $room->images[0] }}" 
                                 alt="Room {{ $room->room_number }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        {{-- Room Number and Property --}}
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
                            <span>
                                @if($room->renter_id)
                                    <span class="text-red-500">Occupied</span>
                                @else
                                    <span class="text-green-500">Available</span>
                                @endif
                            </span>
                        </div>

                        {{-- Buttons --}}
                        <div class="flex space-x-2">
                            <a href="{{ route('unitra.room', $room->id) }}" 
                               class="flex-1 text-center bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                                View Details
                            </a>
                            @if(!$room->renter_id)
                                <button class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                                    Book Now
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>