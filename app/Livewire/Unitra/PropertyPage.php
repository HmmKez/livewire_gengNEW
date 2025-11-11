<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;
use Illuminate\Database\Eloquent\Collection; // Import Collection for proper type-hinting (optional but recommended)

class PropertyPage extends Component
{
    // 1. Declare the public property to hold the collection of properties
    // We initialize it as an empty Collection to avoid potential null errors.
    public Collection $propertyList; 

    // Constructor/Initialization hook: runs once when the component is initialized
    public function mount()
    {
        // 2. Load the data and assign it to the public property
        // The data is now available in $this->propertyList for other methods
        $this->propertyList = Property::all();
    }

    // Render method: runs when the component needs to be re-rendered
    public function render()
    {
        // 3. Pass the public property to the view
        return view('livewire.unitra.property-page', [
            // We'll pass it as 'properties' to match the loop in your view
            'properties' => $this->propertyList,
        ]);
    }

    // Future Purpose Example: You can now use $this->propertyList here
    // public function filterProperties($criteria)
    // {
    //     // Example usage for filtering
    //     $this->propertyList = Property::where('status', $criteria)->get();
    // }
}