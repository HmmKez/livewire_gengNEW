<header>
    <nav class="bg-maroon-700 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Left side - App Name -->
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-white tracking-tight hover:text-gray-200 transition duration-200">
                        UNITRA
                    </a>
                </div>

                <!-- Center - Navigation Links (ALWAYS VISIBLE) -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600 {{ request()->routeIs('home') ? 'bg-maroon-600 text-white' : '' }}">
                        🏠 Home
                    </a>
                    <a href="{{ route('unitra.propertypage') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600 {{ request()->routeIs('unitra.propertypage') ? 'bg-maroon-600 text-white' : '' }}">
                        🏢 Browse Properties
                    </a>
                    <a href="{{ route('unitra.rooms') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600 {{ request()->routeIs('unitra.rooms') ? 'bg-maroon-600 text-white' : '' }}">
                        🛏️ All Rooms
                    </a>
                </div>

                <!-- Right side - Auth/Profile Links -->
                <div class="flex items-center space-x-4">
                    @auth
                    <div class="flex items-center space-x-3">
                        <span class="text-gray-100 text-sm hidden sm:block">Welcome, {{ Auth::user()->name }}</span>
                        <a href="{{ route('unitra.profile') }}" 
                           class="bg-white text-maroon-700 hover:bg-gray-100 px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                            👤 My Profile
                        </a>
                    </div>
                    @else
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('login') }}" 
                           class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600">
                            🔑 Login
                        </a>
                        <a href="{{ route('register') }}" 
                           class="bg-white text-maroon-700 hover:bg-gray-100 px-4 py-2 rounded-md text-sm font-medium transition duration-200">
                            📝 Register
                        </a>
                    </div>
                    @endauth
                </div>
            </div>

            <!-- Mobile menu button (ALWAYS VISIBLE) -->
            <div class="md:hidden flex justify-center pb-4">
                <div class="flex space-x-4">
                    <a href="{{ route('home') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600">
                        🏠
                    </a>
                    <a href="{{ route('unitra.propertypage') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600">
                        🏢
                    </a>
                    <a href="{{ route('unitra.rooms') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600">
                        🛏️
                    </a>
                    @auth
                    <a href="{{ route('unitra.profile') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600">
                        👤
                    </a>
                    @else
                    <a href="{{ route('login') }}" 
                       class="text-gray-100 hover:text-white px-3 py-2 rounded-md text-sm font-medium transition duration-200 hover:bg-maroon-600">
                        🔑
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<style>
.bg-maroon-700 {
    background-color: #800000;
}
.bg-maroon-600 {
    background-color: #990000;
}
.text-maroon-700 {
    color: #800000;
}
</style>