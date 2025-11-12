@section('title', 'Tenant Dashboard')

<div class="min-h-screen bg-gray-100">
    {{-- Top Navbar --}}
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-gray-800">UNITRA</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, {{ $user->name }}</span>
                    <div class="w-10 h-10 bg-purple-600 rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        <div class="flex flex-col md:flex-row gap-6">
            {{-- Sidebar --}}
            <div class="w-full md:w-64 bg-white rounded-lg shadow-lg p-6">
                {{-- User Profile Card --}}
                <div class="text-center mb-8">
                    <div class="w-20 h-20 bg-purple-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                    <div class="flex items-center justify-center mt-1">
                        <span class="text-yellow-500">★★★★★</span>
                        <span class="text-gray-600 text-sm ml-1">4.8</span>
                    </div>
                </div>

                {{-- Navigation --}}
                <nav class="space-y-2">
                    <button wire:click="showSection('dashboard')" 
                            class="w-full text-left px-4 py-3 rounded-lg transition {{ $activeSection === 'dashboard' ? 'bg-purple-100 text-purple-700 border-l-4 border-purple-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        📊 Dashboard
                    </button>
                    <button wire:click="showSection('create-asset')" 
                            class="w-full text-left px-4 py-3 rounded-lg transition {{ $activeSection === 'create-asset' ? 'bg-purple-100 text-purple-700 border-l-4 border-purple-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        ➕ Add Assets
                    </button>
                    <button wire:click="showSection('my-properties')" 
                            class="w-full text-left px-4 py-3 rounded-lg transition {{ $activeSection === 'my-properties' ? 'bg-purple-100 text-purple-700 border-l-4 border-purple-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        🏠 My Properties
                    </button>
                    <button class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                        📅 Booking
                    </button>
                    <button class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                        👥 Renters
                    </button>
                    <button class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                        🏠 Rooms
                    </button>
                    <button class="w-full text-left px-4 py-3 rounded-lg text-gray-700 hover:bg-gray-100 transition">
                        📊 Activity Logs
                    </button>
                    <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                            🚪 Logout
                        </button>
                    </form>
                </nav>
            </div>

            {{-- Main Content --}}
            <div class="flex-1">
                {{-- Dashboard Section --}}
                @if($activeSection === 'dashboard')
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard Overview</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-blue-800">Total Properties</h3>
                            <p class="text-3xl font-bold text-blue-600">{{ $properties->count() }}</p>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-green-800">Total Rooms</h3>
                            <p class="text-3xl font-bold text-green-600">
                                {{ $properties->sum(function($property) { return $property->rooms->count(); }) }}
                            </p>
                        </div>
                        <div class="bg-purple-50 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-purple-800">Occupied Rooms</h3>
                            <p class="text-3xl font-bold text-purple-600">
                                {{ $properties->sum(function($property) { 
                                    return $property->rooms->whereNotNull('renter_id')->count(); 
                                }) }}
                            </p>
                        </div>
                    </div>

                    {{-- Recent Properties --}}
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Recent Properties</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($properties->take(6) as $property)
                            <div class="border rounded-lg p-4 bg-white shadow-sm">
                                <h4 class="font-semibold text-gray-800">{{ $property->property_name }}</h4>
                                <p class="text-sm text-gray-600">{{ $property->address }}</p>
                                <p class="text-sm text-green-600 font-semibold mt-2">
                                    {{ $property->rooms->count() }} rooms
                                </p>
                            </div>
                        @endforeach
                        @if($properties->isEmpty())
                            <div class="col-span-3 text-center py-8 text-gray-500">
                                No properties yet. Create your first property!
                            </div>
                        @endif
                    </div>
                </div>
                @endif

                {{-- Create Asset Section --}}
                @if($activeSection === 'create-asset')
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">Create New Asset</h2>

                    @if (session()->has('message'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
                            <p>{{ session('message') }}</p>
                        </div>
                    @endif

                    <form wire:submit.prevent="createAsset">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Property Details --}}
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Property Details</h3>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Property Name *</label>
                                    <input type="text" wire:model="property_name" 
                                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    @error('property_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                                    <input type="text" wire:model="address" 
                                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Description *</label>
                                    <textarea wire:model="description" rows="3"
                                              class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"></textarea>
                                    @error('description') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status *</label>
                                    <select wire:model="status" 
                                            class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                    @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            {{-- Room Details --}}
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">Room Details</h3>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Room Number *</label>
                                    <input type="text" wire:model="room_number" 
                                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    @error('room_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Capacity *</label>
                                    <input type="number" wire:model="capacity" min="1" max="50"
                                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    @error('capacity') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Price per Month *</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-2 text-gray-500">₱</span>
                                        <input type="number" wire:model="price" step="0.01" min="0"
                                               class="w-full border border-gray-300 rounded-md pl-8 pr-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    </div>
                                    @error('price') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Image URL</label>
                                    <input type="url" wire:model="images" 
                                           class="w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-purple-500"
                                           placeholder="https://example.com/image.jpg">
                                </div>
                            </div>
                        </div>

                        {{-- Submit Button --}}
                        <div class="mt-8 pt-6 border-t">
                            <button type="submit" 
                                    class="bg-purple-600 text-white px-6 py-3 rounded-md hover:bg-purple-700 transition font-semibold">
                                Create Asset
                            </button>
                            <button type="button" wire:click="showSection('dashboard')"
                                    class="ml-3 bg-gray-300 text-gray-700 px-6 py-3 rounded-md hover:bg-gray-400 transition">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
                @endif

                {{-- My Properties Section --}}
                @if($activeSection === 'my-properties')
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6">My Properties</h2>
                    
                    @if($properties->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-6">
                            @foreach($properties as $property)
                                <div class="border rounded-lg overflow-hidden shadow-sm">
                                    <div class="h-48 bg-gray-200">
                                        @if($property->images && count($property->images) > 0)
                                            <img src="{{ $property->images[0] }}" alt="{{ $property->property_name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                No Image
                                            </div>
                                        @endif
                                    </div>
                                    <div class="p-4">
                                        <h3 class="font-bold text-lg text-gray-800">{{ $property->property_name }}</h3>
                                        <p class="text-gray-600 text-sm mb-2">{{ $property->address }}</p>
                                        <div class="flex justify-between items-center text-sm">
                                            <span class="text-green-600 font-semibold">{{ $property->rooms->count() }} rooms</span>
                                            <span class="px-2 py-1 rounded-full text-xs 
                                                {{ $property->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ ucfirst($property->status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <p class="text-gray-500 text-lg mb-4">You haven't created any properties yet.</p>
                            <button wire:click="showSection('create-asset')" 
                                    class="bg-purple-600 text-white px-6 py-2 rounded-md hover:bg-purple-700 transition">
                                Create Your First Property
                            </button>
                        </div>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</div>