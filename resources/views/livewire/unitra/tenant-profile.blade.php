@section('title', 'Tenant Dashboard')

<div class="min-h-screen bg-gray-100">
    <!-- Main Layout Container -->
    <div class="flex">
        <!-- Sidebar (Not Fixed) -->
        <div class="w-64 bg-white min-h-screen shadow-lg">
            <div class="p-6 border-b border-gray-200">
                <!-- User Profile -->
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-black rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-xl">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </span>
                    </div>
                    <div>
                        <h2 class="font-bold text-gray-900 text-lg">{{ $user->name }}</h2>
                        <div class="flex items-center">
                            <span class="text-yellow-400 text-lg">★</span>
                            <span class="text-gray-600 text-sm ml-1">4.8</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-4">
                <a wire:click="showSection('dashboard')" 
                   class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200 {{ $activeSection === 'dashboard' ? 'bg-gray-100 border-r-4 border-blue-500' : '' }}">
                    <span class="text-lg">📊</span>
                    <span class="ml-3 font-medium">Dashboard</span>
                </a>
                <a class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200">
                    <span class="text-lg">📅</span>
                    <span class="ml-3 font-medium">Booking</span>
                </a>
                <a class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200">
                    <span class="text-lg">👥</span>
                    <span class="ml-3 font-medium">Renters</span>
                </a>
                <a class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200">
                    <span class="text-lg">🏠</span>
                    <span class="ml-3 font-medium">Rooms</span>
                </a>
                <a class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200">
                    <span class="text-lg">📊</span>
                    <span class="ml-3 font-medium">Activity Logs</span>
                </a>
                <a wire:click="showSection('create-asset')" 
                   class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200 {{ $activeSection === 'create-asset' ? 'bg-gray-100 border-r-4 border-blue-500' : '' }}">
                    <span class="text-lg">➕</span>
                    <span class="ml-3 font-medium">Add assets</span>
                </a>
                <a wire:click="showSection('my-properties')" 
                   class="block px-6 py-4 text-gray-700 hover:bg-gray-100 cursor-pointer transition duration-200 {{ $activeSection === 'my-properties' ? 'bg-gray-100 border-r-4 border-blue-500' : '' }}">
                    <span class="text-lg">🏠</span>
                    <span class="ml-3 font-medium">Properties</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-8 border-t border-gray-200 pt-4">
                    @csrf
                    <button type="submit" class="block w-full text-left px-6 py-4 text-gray-700 hover:bg-red-50 hover:text-red-700 cursor-pointer transition duration-200">
                        <span class="text-lg">🚪</span>
                        <span class="ml-3 font-medium">Logout</span>
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 p-6">
            <!-- Dashboard Section -->
            @if($activeSection === 'dashboard')
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-8">Dashboard</h1>
                
                <!-- Property Cards Grid (Matches Reference Image) -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($properties as $property)
                    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">{{ $property->property_name }}</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $property->property_name }}</h3>
                            <p class="text-2xl font-bold text-gray-900 mb-2">
                                ₱{{ number_format($property->rooms->first()->price ?? 0, 0) }}
                            </p>
                            <p class="text-gray-600 text-sm">for 2 nights</p>
                        </div>
                    </div>
                    @endforeach
                    
                    <!-- Sample cards like in reference -->
                    @for($i = $properties->count(); $i < 6; $i++)
                    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-green-500 to-blue-600 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">Hotel {{ $i + 1 }}</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">Hotel hotel</h3>
                            <p class="text-2xl font-bold text-gray-900 mb-2">₱5,000</p>
                            <p class="text-gray-600 text-sm">for 2 nights</p>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
            @endif

            <!-- Create Asset Section -->
            @if($activeSection === 'create-asset')
            <div class="max-w-4xl mx-auto">
                <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-6">Add Assets</h1>

                    @if (session()->has('message'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                            <p>{{ session('message') }}</p>
                        </div>
                    @endif

                    <form wire:submit.prevent="createAsset" class="space-y-6">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                            <!-- Property Details -->
                            <div class="space-y-4">
                                <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Property Information</h3>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Name *</label>
                                    <input type="text" wire:model="property_name" 
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('property_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Address *</label>
                                    <input type="text" wire:model="address" 
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('address') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Description *</label>
                                    <textarea wire:model="description" rows="3"
                                              class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                                    @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <!-- Room Details -->
                            <div class="space-y-4">
                                <h3 class="text-xl font-semibold text-gray-800 border-b pb-2">Room Information</h3>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Room Number *</label>
                                    <input type="text" wire:model="room_number" 
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('room_number') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Capacity *</label>
                                    <input type="number" wire:model="capacity" min="1" max="50"
                                           class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    @error('capacity') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Price per Month *</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-3 text-gray-500">₱</span>
                                        <input type="number" wire:model="price" step="0.01" min="0"
                                               class="w-full border border-gray-300 rounded-lg pl-10 pr-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    </div>
                                    @error('price') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                                Create Asset
                            </button>
                            <button type="button" wire:click="showSection('dashboard')"
                                    class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- My Properties Section -->
            @if($activeSection === 'my-properties')
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-8">Properties</h1>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    @foreach($properties as $property)
                    <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                        <div class="h-48 bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center">
                            <span class="text-white text-2xl font-bold">{{ $property->property_name }}</span>
                        </div>
                        <div class="p-4">
                            <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $property->property_name }}</h3>
                            <p class="text-2xl font-bold text-gray-900 mb-2">
                                ₱{{ number_format($property->rooms->first()->price ?? 0, 0) }}
                            </p>
                            <p class="text-gray-600 text-sm">for 2 nights</p>
                        </div>
                    </div>
                    @endforeach
                    
                    @if($properties->isEmpty())
                    <div class="col-span-full text-center py-12">
                        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8">
                            <p class="text-gray-500 text-lg mb-4">No properties found.</p>
                            <button wire:click="showSection('create-asset')" 
                                    class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition font-semibold">
                                Create Your First Property
                            </button>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
</div>