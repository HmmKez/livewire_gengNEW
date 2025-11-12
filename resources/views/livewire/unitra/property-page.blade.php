<div>
    @section('title', 'Property')

    <div class="p-4 sm:p-6">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Available Rentals</h1>
        
        {{-- Grid for properties --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            @foreach ($properties as $property)
                {{-- Property Card --}}
                <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
                    
                    {{-- Image --}}
                    @php
                        // Simple image fallback logic
                        $imageUrl = data_get($property->images, '0', 'https://via.placeholder.com/600x400?text=No+Image');
                    @endphp
                    <div class="h-48 bg-gray-100">
                        <img class="w-full h-full object-cover" 
                             src="{{ $imageUrl }}" 
                             alt="{{ $property->property_name ?? 'Property' }}">
                    </div>

                    <div class="p-4">
                        
                        {{-- Title and Status --}}
                        <div class="flex justify-between items-start mb-2">
                            <h2 class="text-xl font-bold text-gray-900 truncate">
                                {{ $property->property_name ?? 'Untitled Listing' }}
                            </h2>
                            <span class="text-xs font-semibold px-2 py-1 rounded-full ml-3 flex-shrink-0 
                                {{ $property->status == 'active' ? 'bg-green-100 text-green-800' : 
                                   ($property->status == 'maintenance' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ ucfirst($property->status) }}
                            </span>
                        </div>

                        {{-- Address and Details --}}
                        <p class="text-sm text-gray-600 mb-3">
                            <svg class="w-4 h-4 inline mr-1 align-middle text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            {{ $property->address ?? 'Location Unknown' }}
                        </p>

                        {{-- Description --}}
                        @if($property->description)
                            <p class="text-sm text-gray-500 mb-3 line-clamp-2">
                                {{ Str::limit($property->description, 100) }}
                            </p>
                        @endif
                        
                        {{-- Room Count --}}
                        <div class="mb-3">
                            <p class="text-sm text-gray-600">
                                🏠 <strong>{{ $property->rooms->count() }}</strong> room(s) available
                            </p>
                        </div>

                        {{-- Show rooms for this property --}}
                        @if($property->rooms->count() > 0)
                            <div class="mb-4 border-t pt-3">
                                <h4 class="font-semibold text-gray-700 mb-2 text-sm">Available Rooms:</h4>
                                <div class="space-y-2 max-h-32 overflow-y-auto">
                                    @foreach($property->rooms as $room)
                                        <div class="flex justify-between items-center text-sm bg-gray-50 p-2 rounded border">
                                            <div class="flex-1">
                                                <span class="font-medium">Room {{ $room->room_number }}</span>
                                                <span class="text-gray-500 text-xs block">
                                                    👥 {{ $room->capacity }} people • 
                                                    @if($room->renter_id)
                                                        <span class="text-red-500">Occupied</span>
                                                    @else
                                                        <span class="text-green-500">Available</span>
                                                    @endif
                                                </span>
                                            </div>
                                            <div class="text-right">
                                                <span class="font-semibold text-green-600">
                                                    ₱{{ number_format($room->price, 2) }}
                                                </span>
                                                <a href="{{ route('unitra.room', $room->id) }}" 
                                                   class="block text-blue-600 hover:text-blue-800 text-xs mt-1">
                                                    View Room
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="mb-4 border-t pt-3">
                                <p class="text-sm text-gray-500 text-center py-2">
                                    No rooms added yet
                                </p>
                            </div>
                        @endif

                        {{-- Buttons --}}
                        <div class="flex space-x-2 mt-4">
                            <a href="{{ route('unitra.property.rooms', $property->id) }}"
                               class="flex-1 text-center py-2 bg-blue-600 text-white font-medium rounded hover:bg-blue-700 transition text-sm">
                                View Available Rooms
                            </a>
                            @auth
                                @if(Auth::id() === $property->user_id)
                                    <a href="{{ route('unitra.add.room', $property->id) }}" 
                                       class="px-3 py-2 bg-green-600 text-white font-medium rounded hover:bg-green-700 transition text-sm">
                                        Add Room
                                    </a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach

            @if ($properties->isEmpty())
                <div class="col-span-full text-center py-10">
                    <p class="text-gray-500 text-lg mb-4">No properties are listed at this time.</p>
                    @auth
                        <a href="{{ route('unitra.create.property') }}" 
                           class="inline-block bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                            Create Your First Property
                        </a>
                    @else
                        <p class="text-sm text-gray-400">Login to create properties</p>
                    @endauth
                </div>
            @endif
            
        </div>
    </div>

    <style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    </style>
</div>