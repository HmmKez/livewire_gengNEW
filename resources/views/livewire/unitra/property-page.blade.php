@section('title', 'Property') 

<div class="p-4 sm:p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">Available Rentals</h1>
    
    {{-- Grid for properties --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach ($properties as $property)
            {{-- Simplified Property Card --}}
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
                    
                    {{-- Title and Price --}}
                    <div class="flex justify-between items-center mb-2">
                        <h2 class="text-xl font-bold text-gray-900 truncate">
                            {{ $property->property_name ?? 'Untitled Listing' }}
                        </h2>
                        <span class="text-lg font-semibold text-gray-700 ml-3 flex-shrink-0">
                            ₱{{ number_format($property->monthly_rate ?? 0, 0) }}/mo
                        </span>
                    </div>

                    {{-- Address and Details --}}
                    <p class="text-sm text-gray-600 mb-3">
                        <svg class="w-4 h-4 inline mr-1 align-middle text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        {{ $property->address ?? 'Location Unknown' }}
                    </p>
                    
                    {{-- Simplified Tags --}}
                    <div class="flex gap-2 mb-4">
                        <span class="px-2 py-0.5 text-xs font-medium bg-blue-100 text-blue-800 rounded">Pet Friendly</span>
                        <span class="px-2 py-0.5 text-xs font-medium bg-gray-100 text-gray-600 rounded">WiFi</span>
                    </div>

                    {{-- Button --}}
                    <a href="{{ route('unitra.room', $property->id ?? '#') }}" 
                       class="block w-full text-center py-2 bg-blue-600 text-white font-medium rounded hover:bg-blue-700 transition">
                        View Details
                    </a>
                </div>
            </div>
            
        @endforeach

        @if ($properties->isEmpty())
            <p class="col-span-full text-center text-gray-500 py-10">No properties are listed at this time.</p>
        @endif
        
    </div>
</div>