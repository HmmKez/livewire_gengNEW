@section('title', 'Add Room - ' . $property->property_name)

<div class="max-w-2xl mx-auto p-6 bg-white shadow-lg rounded-lg">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-gray-900">Add New Room</h2>
        <a href="{{ route('unitra.my.properties') }}" class="text-blue-600 hover:text-blue-800">
            ← Back to My Properties
        </a>
    </div>

    <div class="bg-blue-50 p-4 rounded-lg mb-6">
        <h3 class="font-semibold text-blue-900">{{ $property->property_name }}</h3>
        <p class="text-blue-700 text-sm">{{ $property->address }}</p>
    </div>

    @if (session()->has('message'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p>{{ session('message') }}</p>
        </div>
    @endif

    <form wire:submit.prevent="saveRoom">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Room Number --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Room Number *</label>
                <input type="text" wire:model="room_number" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('room_number') <small class="text-red-500 mt-1">{{ $message }}</small> @enderror
            </div>

            {{-- Capacity --}}
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Capacity *</label>
                <input type="number" wire:model="capacity" min="1" max="50"
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                @error('capacity') <small class="text-red-500 mt-1">{{ $message }}</small> @enderror
            </div>
        </div>

        {{-- Price --}}
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700">Price per Month *</label>
            <div class="mt-1 relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <span class="text-gray-500">₱</span>
                </div>
                <input type="number" wire:model="price" step="0.01" min="0"
                    class="block w-full pl-7 border-gray-300 rounded-md focus:border-indigo-500 focus:ring-indigo-500">
            </div>
            @error('price') <small class="text-red-500 mt-1">{{ $message }}</small> @enderror
        </div>

        {{-- Image URL --}}
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700">Room Image URL</label>
            <input type="url" wire:model="images" 
                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="https://example.com/room-image.jpg">
        </div>

        {{-- Submit Button --}}
        <div class="pt-4 border-t">
            <button type="submit" 
                class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition">
                Add Room
            </button>
            <a href="{{ route('unitra.my.properties') }}" 
                class="ml-3 bg-gray-300 text-gray-700 px-6 py-2 rounded-md hover:bg-gray-400 transition">
                Cancel
            </a>
        </div>
    </form>
</div>