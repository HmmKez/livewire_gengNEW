
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Default Title')</title> {{-- Title is still handled by @yield --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles {{-- Livewire styles go here --}}
</head>
<body>

    @include('partials.navbar') {{-- YOUR PARTIALS STAY HERE --}}

    {{-- The main content area now uses the Livewire slot variable --}}
    <div class="container mt-4">
        {{ $slot }} {{-- <--- THIS IS WHERE YOUR COMPONENT'S CONTENT WILL BE INJECTED --}}
    </div>
    
    @include('partials.footer') {{-- YOUR PARTIALS STAY HERE --}}

    @livewireScripts {{-- Livewire scripts go at the end of the body --}}
</body>
</html>