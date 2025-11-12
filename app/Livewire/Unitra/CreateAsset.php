<?php

namespace App\Livewire\Unitra;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\Property;
use App\Models\Room;

class CreateAsset extends Component
{
    // Property Data
    public $property_name;
    public $address;
    public $description;
    public $status = 'active';
    public $images;

    // Room Data
    public $room_number;
    public $capacity;
    public $price;

    protected $rules = [
        // Property rules
        'property_name' => 'required|string|max:255',
        'address' => 'required|string',
        'description' => 'required|string',
        'status' => 'required|string|in:active,inactive,maintenance',
        
        // Room rules - Added max validation for price
        'room_number' => 'required|string|max:10',
        'capacity' => 'required|integer|min:1|max:50',
        'price' => 'required|numeric|min:0|max:99999999.99', // Max 99,999,999.99
    ];

    protected $messages = [
        'price.max' => 'The price cannot exceed ₱99,999,999.99',
        'capacity.max' => 'Room capacity cannot exceed 50 people',
    ];

    public function save()
    {
        $this->validate();

        // Create the Property record
        $property = Auth::user()->properties()->create([
            'property_name' => $this->property_name,
            'address' => $this->address,
            'description' => $this->description,
            'status' => $this->status,
            'images' => $this->images ? json_encode([$this->images]) : null,
        ]);

        // Create the related Room record
        $property->rooms()->create([
            'room_number' => $this->room_number,
            'capacity' => $this->capacity,
            'price' => $this->price,
            'property_id' => $property->id,
        ]);

        session()->flash('message', 'Asset created successfully!');
        
        // Reset form fields
        $this->reset([
            'property_name', 'address', 'description', 'status', 'images',
            'room_number', 'capacity', 'price'
        ]);
    }

    public function render()
    {
        return view('livewire.unitra.create-asset');
    }
}