<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;
use App\Models\Room;

class AddRoom extends Component
{
    public $property;
    public $room_number;
    public $capacity;
    public $price;
    public $images;

    public function mount($property)
    {
        $this->property = Property::findOrFail($property);
        
        // Check if user owns this property
        if (auth()->id() !== $this->property->user_id) {
            abort(403, 'Unauthorized action.');
        }
    }

    protected $rules = [
        'room_number' => 'required|string|max:10',
        'capacity' => 'required|integer|min:1|max:50',
        'price' => 'required|numeric|min:0|max:99999999.99',
    ];

    public function saveRoom()
    {
        $this->validate();

        // Create the room
        $this->property->rooms()->create([
            'room_number' => $this->room_number,
            'capacity' => $this->capacity,
            'price' => $this->price,
            'images' => $this->images ? json_encode([$this->images]) : null,
        ]);

        session()->flash('message', 'Room added successfully!');
        $this->reset(['room_number', 'capacity', 'price', 'images']);
    }

    public function render()
    {
        return view('livewire.unitra.add-room');
    }
}