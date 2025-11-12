<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;
use App\Models\Room;
use Illuminate\Support\Facades\Auth;

class TenantProfile extends Component
{
    public $user;
    public $properties;
    public $activeSection = 'dashboard'; // dashboard, create-asset, my-properties, etc.
    
    // Create Asset Form Fields
    public $property_name;
    public $address;
    public $description;
    public $status = 'active';
    public $images;
    public $room_number;
    public $capacity;
    public $price;

    public function mount()
    {
        $this->user = Auth::user();
        $this->properties = $this->user->properties()->with('rooms')->get();
    }

    protected $rules = [
        'property_name' => 'required|string|max:255',
        'address' => 'required|string',
        'description' => 'required|string',
        'status' => 'required|string|in:active,inactive,maintenance',
        'room_number' => 'required|string|max:10',
        'capacity' => 'required|integer|min:1|max:50',
        'price' => 'required|numeric|min:0|max:99999999.99',
    ];

    public function showSection($section)
    {
        $this->activeSection = $section;
    }

    public function createAsset()
    {
        $this->validate();

        // Create the Property record
        $property = $this->user->properties()->create([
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
        $this->reset(['property_name', 'address', 'description', 'status', 'images', 'room_number', 'capacity', 'price']);
        $this->properties = $this->user->properties()->with('rooms')->get(); // Refresh properties
    }

    public function render()
    {
        return view('livewire.unitra.tenant-profile');
    }
}