<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class RoomSearch extends Component
{
    public $check_in;
    public $check_out;
    public $guests;

    public function mount(): void
    {
        $this->check_in = request()->query('check_in', today()->toDateString());
        $this->check_out = request()->query('check_out', today()->addDay()->toDateString());
        $this->guests = request()->query('guests', 1);
    }

    public function search()
    {
        $details = $this->validate([
            'check_in' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'check_out' => ['required', 'date_format:Y-m-d', 'after:check_in'],
            'guests' => ['required', 'integer', 'min:1'],
        ]);

        return redirect()->route('search.results', $details);
    }

    public function render()
    {
        return view('livewire.room-search');
    }
}
