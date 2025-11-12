@section('title', $property->property_name . ' - Rooms')

<div class="p-4 sm:p-6">
    {{-- Back Button --}}
    <a href="{{ route('unitra.propertypage') }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
        ← Back to Properties
    </a>

    {{-- Property Header --}}
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $property->property_name }}</h1>
        <p class="text-gray-600 mb-4">
            📍 {{ $property->address }}
        </p>
        <p class="text-gray-700">{{ $property->description }}</p>
    </div>

    {{-- Available Rooms --}}
    <h2 class="text-2xl font-bold text-gray-800 mb-4">Available Rooms</h2>
    
    @if($availableRooms->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($availableRooms as $room)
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
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="text-xl font-bold text-gray-900">Room {{ $room->room_number }}</h3>
                            <span class="text-lg font-semibold text-green-600">
                                ₱{{ number_format($room->price, 2) }}/mo
                            </span>
                        </div>

                        <div class="space-y-2 text-sm text-gray-600 mb-4">
                            <p>👥 Capacity: {{ $room->capacity }} people</p>
                            <p class="text-green-500 font-semibold">✅ Available</p>
                        </div>

                        <div class="flex space-x-2">
                            <a href="{{ route('unitra.room', $room->id) }}" 
                               class="flex-1 text-center bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition">
                                View Details
                            </a>
                            <button class="bg-green-600 text-white py-2 px-4 rounded hover:bg-green-700 transition">
                                Contact Owner
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 bg-white rounded-lg shadow-md">
            <p class="text-gray-500 text-lg">No available rooms in this property at the moment.</p>
            <p class="text-gray-400 mt-2">Please check back later or contact the property owner.</p>
        </div>
    @endif
</div>