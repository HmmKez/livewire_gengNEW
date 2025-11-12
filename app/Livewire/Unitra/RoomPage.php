<?php

namespace App\Livewire\Unitra;

use Livewire\Component;
use App\Models\Room;

class RoomPage extends Component
{
    public Room $room;

   
    public function mount(Room $room): void
    {
        
        $this->room = $room;
    }


    public function render()
    {

        return view('livewire.unitra.room-page');
    }
}
