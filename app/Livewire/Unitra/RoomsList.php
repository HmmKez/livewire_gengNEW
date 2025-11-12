<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Room;

class RoomsList extends Component
{
    public $rooms;

    public function mount()
    {
        $this->rooms = Room::with(['property', 'renter'])
            ->whereNull('renter_id') // Only show available rooms
            ->get();
    }

    public function render()
    {
        return view('livewire.unitra.rooms-list');
    }
}