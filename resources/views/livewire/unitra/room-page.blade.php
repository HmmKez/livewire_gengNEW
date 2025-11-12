{{-- resources/views/livewire/unitra/welcome.blade.php --}}

@section('title', 'Rooms') 

{{-- This content will be injected into the {{ $slot }} of components/layouts/app.blade.php --}}
<section class="text-center py-5 bg-primary text-white">
<div>
        <a href="{{ route('unitra.propertypage') }}" 
               class="block w-full text-center py-2 bg-blue-600 text-white font-medium rounded hover:bg-blue-700 transition">
                Go Back
        </a>
    </div>
<div>
    <h1>Room Details</h1>
    <hr>

    <h3>Basic Information</h3>
    <p><strong>Room Number:</strong> {{ $room->room_number }}</p>
    <p><strong>Room ID:</strong> {{ $room->id }}</p>

    <h3>Room Attributes</h3>
    <p><strong>Capacity:</strong> {{ $room->capacity }} People</p>
    <p><strong>Price:</strong> ${{ number_format($room->price, 2) }} / Mo</p>
    <p><strong>Current Renter ID:</strong> {{ $room->renter_id ?? 'Vacant' }}</p>
    <p><strong>Image Count:</strong> {{ count($room->images ?? []) }} Images</p>
    
    <hr>

    <h3>Property Reference (Foreign Key)</h3>
    <p><strong>PROPERTY ID:</strong> {{ $room->property_id }}</p>

    @if ($room->property)
        <p><strong>Associated Property Name:</strong> {{ $room->property->name ?? 'N/A (Add "name" attribute to Property model)' }}</p>
    @else
        <p style="color: red;">Note: The associated Property model relationship is not eager loaded or does not exist for this ID.</p>
    @endif

    
</div>
</section>