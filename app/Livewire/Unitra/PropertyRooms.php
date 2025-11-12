<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;

class PropertyRooms extends Component
{
    public $property;
    public $availableRooms;

    public function mount($property)
    {
        $this->property = Property::with(['rooms' => function($query) {
            $query->whereNull('renter_id'); // Only available rooms
        }])->findOrFail($property);

        $this->availableRooms = $this->property->rooms;
    }

    public function render()
    {
        return view('livewire.unitra.property-rooms');
    }
}