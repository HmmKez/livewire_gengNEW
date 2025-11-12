@section('title', 'Create Asset')

<div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <h2 class="text-3xl font-extrabold text-gray-900 mb-6 border-b pb-3">🏠 Create New Asset</h2>

    {{-- Success Message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('message') }}</p>
        </div>
    @endif

    <form wire:submit.prevent="save">
        {{-- Property Details Section --}}
        <h3 class="text-xl font-bold mb-4 mt-6 text-indigo-600">Property Details</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Property Name --}}
            <div class="mb-4">
                <label for="property_name" class="block text-sm font-medium text-gray-700">Property Name *</label>
                <input type="text" id="property_name" wire:model="property_name" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('property_name') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>

            {{-- Property Address --}}
            <div class="mb-4">
                <label for="address" class="block text-sm font-medium text-gray-700">Address *</label>
                <input type="text" id="address" wire:model="address" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('address') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>
        </div>

        {{-- Property Description --}}
        <div class="mb-4">
            <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
            <textarea id="description" wire:model="description" rows="3" 
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="Describe the property features, location advantages, etc."></textarea>
            @error('description') 
                <small class="text-red-500 mt-1">{{ $message }}</small> 
            @enderror
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Property Status --}}
            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                <select id="status" wire:model="status" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    <option value="active">Available</option>
                    <option value="inactive">Not Available</option>
                    <option value="maintenance">Under Maintenance</option>
                </select>
                @error('status') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>

            {{-- Image URL (Simple implementation) --}}
            <div class="mb-4">
                <label for="images" class="block text-sm font-medium text-gray-700">Main Image URL</label>
                <input type="url" id="images" wire:model="images" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="https://example.com/image.jpg">
                @error('images') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>
        </div>

        {{-- Room Details Section --}}
        <h3 class="text-xl font-bold mb-4 mt-8 text-indigo-600">Room Details</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            {{-- Room Number --}}
            <div class="mb-4">
                <label for="room_number" class="block text-sm font-medium text-gray-700">Room Number *</label>
                <input type="text" id="room_number" wire:model="room_number" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="e.g., 101, A1">
                @error('room_number') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>

            {{-- Capacity --}}
            <div class="mb-4">
                <label for="capacity" class="block text-sm font-medium text-gray-700">Capacity *</label>
                <input type="number" id="capacity" wire:model="capacity" min="1" max="10"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="Number of people">
                @error('capacity') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>

            {{-- Price --}}
            <div class="mb-4">
                <label for="price" class="block text-sm font-medium text-gray-700">Price per Month *</label>
                <div class="mt-1 relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">₱</span>
                    </div>
                    <input type="number" id="price" wire:model="price" step="0.01" min="0"
                        class="block w-full pl-7 pr-12 border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500"
                        placeholder="0.00">
                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <span class="text-gray-500 sm:text-sm">PHP</span>
                    </div>
                </div>
                @error('price') 
                    <small class="text-red-500 mt-1">{{ $message }}</small> 
                @enderror
            </div>
        </div>

        {{-- Submission Button --}}
        <div class="pt-5 border-t mt-8">
            <button type="submit" wire:loading.attr="disabled"
                class="inline-flex justify-center py-3 px-6 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 disabled:opacity-50 transition duration-200">
                <span wire:loading.remove wire:target="save">
                    🏠 Create Asset
                </span>
                <span wire:loading wire:target="save">
                    ⏳ Creating Asset...
                </span>
            </button>

            {{-- Clear Form Button --}}
            <button type="button" wire:click="$set('images', null)"
                class="ml-3 inline-flex justify-center py-3 px-6 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                Clear Form
            </button>
        </div>
    </form>

    {{-- Form Data Preview (for debugging) --}}
    @if (config('app.debug'))
    <div class="mt-8 p-4 bg-gray-100 rounded-lg">
        <h4 class="font-bold text-gray-700">Debug Info:</h4>
        <pre class="text-xs">Property: {{ json_encode([
            'property_name' => $property_name,
            'address' => $address,
            'description' => $description,
            'status' => $status,
            'images' => $images
        ], JSON_PRETTY_PRINT) }}</pre>
        <pre class="text-xs">Room: {{ json_encode([
            'room_number' => $room_number,
            'capacity' => $capacity,
            'price' => $price
        ], JSON_PRETTY_PRINT) }}</pre>
    </div>
    @endif
</div>