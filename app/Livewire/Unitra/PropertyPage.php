<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Property;

class PropertyPage extends Component
{
    public $properties;

    public function mount()
    {
        $this->properties = Property::with(['rooms', 'user'])->get();
    }

    public function render()
    {
        return view('livewire.unitra.property-page', [
            'properties' => $this->properties,
        ]);
    }
}