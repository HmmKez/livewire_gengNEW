@section('title', 'My Properties')

<div class="p-4 sm:p-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">My Properties</h1>
        <a href="{{ route('unitra.create.property') }}" 
           class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition">
            + Add New Property
        </a>
    </div>

    @if($properties->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
            @foreach($properties as $property)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                    <div class="h-48 bg-gray-100">
                        @if($property->images && count($property->images) > 0)
                            <img class="w-full h-full object-cover" 
                                 src="{{ $property->images[0] }}" 
                                 alt="{{ $property->property_name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                <span class="text-gray-400">No Image</span>
                            </div>
                        @endif
                    </div>

                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h2 class="text-xl font-bold text-gray-900">{{ $property->property_name }}</h2>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full 
                                {{ $property->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-600 mb-3">📍 {{ $property->address }}</p>
                        
                        {{-- Room Management --}}
                        <div class="border-t pt-3">
                            <div class="flex justify-between items-center mb-3">
                                <h3 class="font-semibold text-gray-700">Rooms ({{ $property->rooms->count() }})</h3>
                                <a href="{{ route('unitra.add.room', $property->id) }}" 
                                   class="text-sm bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700 transition">
                                    + Add Room
                                </a>
                            </div>

                            @if($property->rooms->count() > 0)
                                <div class="space-y-2 max-h-40 overflow-y-auto">
                                    @foreach($property->rooms as $room)
                                        <div class="flex justify-between items-center text-sm bg-gray-50 p-2 rounded border">
                                            <div>
                                                <span class="font-medium">Room {{ $room->room_number }}</span>
                                                <span class="text-gray-500 text-xs block">
                                                    ₱{{ number_format($room->price, 2) }} • 
                                                    {{ $room->capacity }} people •
                                                    @if($room->renter_id)
                                                        <span class="text-red-500">Occupied</span>
                                                    @else
                                                        <span class="text-green-500">Available</span>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="space-x-1">
                                                <button class="text-blue-600 hover:text-blue-800 text-xs">Edit</button>
                                                <button class="text-red-600 hover:text-red-800 text-xs">Delete</button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-sm text-gray-500 text-center py-2">No rooms yet</p>
                            @endif
                        </div>

                        {{-- Property Actions --}}
                        <div class="flex space-x-2 mt-4 pt-3 border-t">
                            <a href="{{ route('unitra.property.rooms', $property->id) }}" 
                               class="flex-1 text-center bg-gray-600 text-white py-2 px-3 rounded hover:bg-gray-700 transition text-sm">
                                View Public Page
                            </a>
                            <button class="bg-yellow-500 text-white px-3 py-2 rounded hover:bg-yellow-600 transition text-sm">
                                Edit
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-10 bg-white rounded-lg shadow-md">
            <p class="text-gray-500 text-lg mb-4">You haven't created any properties yet.</p>
            <a href="{{ route('unitra.create.property') }}" 
               class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                Create Your First Property
            </a>
        </div>
    @endif
</div>